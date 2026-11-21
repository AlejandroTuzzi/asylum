<?php

/*
| Rutas públicas por idioma. La clave es el nombre interno de la ruta;
| el valor, el segmento de URL en cada idioma (ES sin prefijo, PT bajo /pt).
*/

return [
    'routes' => [
        'home' => ['es' => '', 'pt' => ''],
        'works' => ['es' => 'obras', 'pt' => 'obras'],
        'gallery' => ['es' => 'galeria', 'pt' => 'galeria'],
        'brands' => ['es' => 'murales-para-marcas', 'pt' => 'murais-para-marcas'],
        'process' => ['es' => 'como-trabajamos', 'pt' => 'como-trabalhamos'],
        'about' => ['es' => 'sobre-asylum', 'pt' => 'sobre-a-asylum'],
        'faq' => ['es' => 'preguntas-frecuentes', 'pt' => 'perguntas-frequentes'],
        'news' => ['es' => 'novedades', 'pt' => 'novidades'],
        'meeting' => ['es' => 'reunion-estrategica', 'pt' => 'reuniao-estrategica'],
        'privacy' => ['es' => 'privacidad', 'pt' => 'privacidade'],
    ],

    // Correo que recibe los avisos de nuevas consultas (además del de Ajustes).
    'leads_notify' => env('LEADS_NOTIFY_EMAIL'),
];
