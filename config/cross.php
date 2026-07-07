<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Túnel SSH automático hacia CROSS
    |--------------------------------------------------------------------------
    |
    | Cuando 'auto' está activo, la app levanta el túnel SSH por sí misma antes
    | de consultar (usando una llave SSH, sin contraseña). Útil en local o en
    | servidores con acceso de sistema. En hosting sin ejecución de procesos
    | (cPanel compartido) debe ir en false y usar conexión directa a la BD.
    |
    */

    'tunnel' => [
        'auto' => env('CROSS_TUNNEL_AUTO', false),
        'ssh_host' => env('CROSS_SSH_HOST', '172.30.100.105'),
        'ssh_user' => env('CROSS_SSH_USER', 'root'),
        'ssh_key' => env('CROSS_SSH_KEY'),
        'remote_port' => env('CROSS_SSH_REMOTE_PORT', 5432),
    ],

];
