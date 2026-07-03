<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class CrossTestConnection extends Command
{
    protected $signature = 'cross:test';

    protected $description = 'Prueba la conexión al servidor CROSS (PostgreSQL remoto)';

    public function handle(): int
    {
        $config = config('database.connections.cross');

        $this->info('Probando conexión a CROSS...');
        $this->line('  Driver:  ' . ($config['driver'] ?? 'n/d'));
        $this->line('  Host:    ' . ($config['host'] ?? 'n/d') . ':' . ($config['port'] ?? 'n/d'));
        $this->line('  Base:    ' . ($config['database'] ?? 'n/d'));
        $this->line('  Usuario: ' . ($config['username'] ?? 'n/d'));
        $this->newLine();

        try {
            DB::connection('cross')->getPdo();
            $version = DB::connection('cross')->selectOne('select version() as version');

            $this->info('OK - Conexion exitosa.');
            $this->line('  Servidor: ' . ($version->version ?? 'desconocido'));

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('ERROR - No se pudo conectar.');
            $this->line('  ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
