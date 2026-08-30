<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'python' => [
        // Binario de Python usado para generar el Word de sala
        // (scripts/generar_word.py). En el servidor de despliegue puede
        // necesitar ser una ruta absoluta (ej. C:\Python312\python.exe en
        // Windows, o la ruta a un venv).
        'bin' => env('PYTHON_BIN', 'python3'),
    ],

    'ollama' => [
        // Servidor local de Ollama (http://localhost:11434 por defecto) — el
        // asistente de preguntas nunca sale a internet, todo corre en el
        // propio servidor. Sin API key: no es un servicio de terceros.
        'url' => env('OLLAMA_URL', 'http://localhost:11434'),
        'modelo_chat' => env('OLLAMA_MODELO_CHAT', 'qwen3:1.7b'),
        'modelo_embeddings' => env('OLLAMA_MODELO_EMBEDDINGS', 'nomic-embed-text'),
        // Generoso a propósito: este servidor corre el modelo sobre CPU, sin
        // GPU, y procesa una consulta a la vez — si dos personas preguntan
        // casi al mismo tiempo, la segunda espera a que termine la primera
        // antes de empezar. 180s da margen para esa cola sin fallar de más.
        'timeout' => env('OLLAMA_TIMEOUT', 180),
    ],

    'hocuspocus' => [
        // Firma el token corto que valida onAuthenticate en el servicio Node de
        // Hocuspocus (ver hocuspocus/src/server.ts) — no es Sanctum, es un JWT
        // de secreto compartido entre los dos servicios.
        'jwt_secret' => env('HOCUSPOCUS_JWT_SECRET'),
        'jwt_ttl' => env('HOCUSPOCUS_JWT_TTL', 60),
        // Header X-Hocuspocus-Secret que valida AsegurarSecretoInterno en las
        // rutas api/internal/* que Hocuspocus llama para leer/guardar el
        // contenido de un punto — servicio a servicio, no pasa por Sanctum.
        'internal_secret' => env('HOCUSPOCUS_INTERNAL_SECRET'),
    ],

];
