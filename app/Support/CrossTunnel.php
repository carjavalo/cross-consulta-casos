<?php

namespace App\Support;

class CrossTunnel
{
    /**
     * Se asegura de que el túnel SSH hacia CROSS esté activo antes de consultar.
     *
     * Si el túnel automático está desactivado, o la conexión no apunta al
     * extremo local del túnel (conexión directa), no hace nada.
     */
    public static function ensure(): void
    {
        if (! config('cross.tunnel.auto')) {
            return;
        }

        $host = (string) config('database.connections.cross.host', '127.0.0.1');
        $port = (int) config('database.connections.cross.port', 5433);

        // Solo tiene sentido cuando la app apunta al extremo local del túnel.
        if (! in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            return;
        }

        if (self::puertoAbierto($host, $port)) {
            return;
        }

        self::abrir($port);

        // Espera hasta ~10 s a que el túnel quede disponible.
        for ($i = 0; $i < 20; $i++) {
            if (self::puertoAbierto($host, $port)) {
                return;
            }
            usleep(500000);
        }
    }

    /** Indica si un puerto TCP local ya acepta conexiones. */
    private static function puertoAbierto(string $host, int $port): bool
    {
        $conn = @fsockopen($host, $port, $errno, $errstr, 1.0);
        if ($conn) {
            fclose($conn);

            return true;
        }

        return false;
    }

    /** Lanza el túnel SSH en segundo plano con la llave (sin contraseña). */
    private static function abrir(int $localPort): void
    {
        $key = (string) config('cross.tunnel.ssh_key');
        $user = (string) config('cross.tunnel.ssh_user');
        $server = (string) config('cross.tunnel.ssh_host');
        $remotePort = (int) config('cross.tunnel.remote_port', 5432);

        if ($user === '' || $server === '') {
            return;
        }

        $cmd = 'ssh -f -N -o BatchMode=yes -o StrictHostKeyChecking=accept-new'
            .' -o ExitOnForwardFailure=yes -o ServerAliveInterval=60';

        if ($key !== '') {
            $cmd .= ' -i '.escapeshellarg($key);
        }

        $cmd .= ' -L '.escapeshellarg("{$localPort}:localhost:{$remotePort}");
        $cmd .= ' '.escapeshellarg("{$user}@{$server}");

        // Lanzar en segundo plano sin bloquear la petición.
        if (stripos(PHP_OS, 'WIN') === 0) {
            pclose(popen('start /B '.$cmd, 'r'));
        } else {
            exec($cmd.' > /dev/null 2>&1');
        }
    }
}
