"use client";

import { ImageIcon } from "lucide-react";
import React, { useRef } from "react";

import { Button } from "@/components/ui/button";
import {
	Tooltip,
	TooltipContent,
	TooltipTrigger,
} from "@/components/ui/tooltip";
import { cn } from "@/lib/utils";
import { useToolbar } from "@/components/toolbars/toolbar-provider";
import { apiFetch } from "@/lib/api";

async function subirImagen(archivo: File): Promise<string> {
	const formData = new FormData();
	formData.append("imagen", archivo);

	const respuesta = await apiFetch("/api/puntos/imagenes", {
		method: "POST",
		body: formData,
	});

	if (!respuesta.ok) {
		const datos = await respuesta.json().catch(() => ({}));
		throw new Error(datos.message ?? "No se pudo subir la imagen.");
	}

	const datos = await respuesta.json();
	return datos.url as string;
}

/**
 * No hay botón de imagen en el registry de shadcn-tiptap — este se escribe a
 * mano siguiendo el mismo patrón (useToolbar + Button + Tooltip), conectado
 * al mismo endpoint que ya usaba editor-punto.js (POST /api/puntos/imagenes).
 */
const ImageToolbar = React.forwardRef<HTMLButtonElement, React.ComponentProps<typeof Button>>(
	({ className, onClick, children, ...props }, ref) => {
		const { editor } = useToolbar();
		const inputRef = useRef<HTMLInputElement>(null);

		async function manejarArchivo(evento: React.ChangeEvent<HTMLInputElement>) {
			const archivo = evento.target.files?.[0];
			evento.target.value = "";
			if (!archivo) return;

			try {
				const url = await subirImagen(archivo);
				editor?.chain().focus().setImage({ src: url }).run();
			} catch (error) {
				console.error(error);
			}
		}

		return (
			<Tooltip>
				<TooltipTrigger asChild>
					<Button
						variant="ghost"
						size="icon"
						aria-label="Imagen"
						className={cn("h-8 w-8", className)}
						onClick={(e) => {
							inputRef.current?.click();
							onClick?.(e);
						}}
						ref={ref}
						{...props}
					>
						{children || <ImageIcon className="h-4 w-4" />}
						<input
							ref={inputRef}
							type="file"
							accept="image/jpeg,image/png,image/gif,image/webp"
							className="hidden"
							onChange={manejarArchivo}
						/>
					</Button>
				</TooltipTrigger>
				<TooltipContent>
					<span>Imagen</span>
				</TooltipContent>
			</Tooltip>
		);
	},
);

ImageToolbar.displayName = "ImageToolbar";

export { ImageToolbar };
