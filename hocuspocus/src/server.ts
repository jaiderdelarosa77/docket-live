import 'dotenv/config';
import { Server } from '@hocuspocus/server';
import { TiptapTransformer } from '@hocuspocus/transformer';
import { generateHTML, generateJSON } from '@tiptap/html';
import jwt from 'jsonwebtoken';
import { extensions } from './extensions.js';

interface ContextoColaboracion {
    usuarioId: number;
    puntoId: number;
}

interface TokenColaboracion {
    usuario_id: number;
    punto_id: number;
    exp: number;
}

const JWT_SECRET = requerirEnv('HOCUSPOCUS_JWT_SECRET');
const INTERNAL_SECRET = requerirEnv('HOCUSPOCUS_INTERNAL_SECRET');
const LARAVEL_INTERNAL_URL = process.env.LARAVEL_INTERNAL_URL ?? 'http://localhost:8000';
const PORT = Number(process.env.PORT ?? 1234);

function requerirEnv(nombre: string): string {
    const valor = process.env[nombre];
    if (!valor) {
        throw new Error(`Falta la variable de entorno ${nombre}.`);
    }
    return valor;
}

/**
 * documentName siempre viene como "punto.{id}" (ver PuntoController::tokenColaboracion
 * en el backend y CollaborativeEditor.tsx en el frontend, que deben usar el
 * mismo formato).
 */
function idPuntoDesdeDocumento(documentName: string): number {
    return Number(documentName.split('.')[1]);
}

async function leerContenidoActual(puntoId: number): Promise<string | null> {
    const respuesta = await fetch(`${LARAVEL_INTERNAL_URL}/api/internal/puntos/${puntoId}`, {
        headers: { 'X-Hocuspocus-Secret': INTERNAL_SECRET },
    });

    if (!respuesta.ok) {
        return null;
    }

    const datos = (await respuesta.json()) as { contenido_html: string | null };
    return datos.contenido_html;
}

async function guardarContenido(puntoId: number, contenidoHtml: string, usuarioIds: number[], usuarioId?: number): Promise<void> {
    const respuesta = await fetch(`${LARAVEL_INTERNAL_URL}/api/internal/puntos/${puntoId}/contenido`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-Hocuspocus-Secret': INTERNAL_SECRET,
        },
        body: JSON.stringify({ contenido_html: contenidoHtml, usuario_id: usuarioId, usuario_ids: usuarioIds }),
    });

    if (!respuesta.ok) {
        throw new Error(`No se pudo guardar el punto ${puntoId}: HTTP ${respuesta.status}`);
    }
}

const autoresPendientes = new Map<string, Map<number, number>>();
let secuenciaCambio = 0;

const server = new Server({
    port: PORT,

    async onAuthenticate({ token, documentName }): Promise<ContextoColaboracion> {
        let payload: TokenColaboracion;

        try {
            payload = jwt.verify(token, JWT_SECRET, { algorithms: ['HS256'] }) as unknown as TokenColaboracion;
        } catch {
            throw new Error('Token de colaboración inválido o expirado.');
        }

        if (documentName !== `punto.${payload.punto_id}`) {
            throw new Error('El token no corresponde a este documento.');
        }

        return { usuarioId: payload.usuario_id, puntoId: payload.punto_id };
    },

    // Sin esto, un punto que ya tiene contenido_html en la base de datos se
    // abriría vacío la primera vez que Hocuspocus lo sirve (o tras reiniciar
    // el proceso, que pierde el estado en memoria).
    async onLoadDocument({ documentName, document }) {
        if (!document.isEmpty('default')) {
            return;
        }

        const puntoId = idPuntoDesdeDocumento(documentName);
        const contenidoHtml = await leerContenidoActual(puntoId);

        if (!contenidoHtml) {
            return;
        }

        const json = generateJSON(contenidoHtml, extensions);
        const documentoCargado = TiptapTransformer.toYdoc(json, 'default', extensions);
        document.merge(documentoCargado);
    },

    async onChange({ documentName, context }) {
        const usuarioId = (context as ContextoColaboracion | undefined)?.usuarioId;
        if (!usuarioId) return;

        const autores = autoresPendientes.get(documentName) ?? new Map<number, number>();
        autores.set(usuarioId, ++secuenciaCambio);
        autoresPendientes.set(documentName, autores);
    },

    // Persiste de vuelta a puntos.contenido_html — generar_word.py lee ese
    // campo para el export a Word, así que tiene que quedar al día.
    async onStoreDocument({ documentName, document, lastContext }) {
        const puntoId = idPuntoDesdeDocumento(documentName);
        const json = TiptapTransformer.fromYdoc(document, 'default');
        const html = generateHTML(json, extensions);
        const pendientes = autoresPendientes.get(documentName);
        const capturados = new Map(pendientes);
        const ultimoUsuario = (lastContext as ContextoColaboracion | undefined)?.usuarioId;
        const usuarioIds = [...capturados.keys()];
        if (ultimoUsuario) {
            const indice = usuarioIds.indexOf(ultimoUsuario);
            if (indice !== -1) usuarioIds.splice(indice, 1);
            usuarioIds.push(ultimoUsuario);
        }

        await guardarContenido(puntoId, html, usuarioIds, ultimoUsuario);

        for (const [usuarioId, secuencia] of capturados) {
            if (pendientes?.get(usuarioId) === secuencia) pendientes.delete(usuarioId);
        }
        if (pendientes?.size === 0) autoresPendientes.delete(documentName);
    },
});

server.listen();
