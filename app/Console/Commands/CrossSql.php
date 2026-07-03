<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class CrossSql extends Command
{
    protected $signature = 'cross:sql {query : Consulta SELECT/WITH a ejecutar}';

    protected $description = 'Ejecuta una consulta de solo lectura en la BD CROSS (exploración)';

    public function handle(): int
    {
        $query = trim($this->argument('query'));

        if (! preg_match('/^(select|with)\s/i', $query)) {
            $this->error('Solo se permiten consultas SELECT / WITH.');

            return self::FAILURE;
        }

        try {
            $rows = DB::connection('cross')->select($query);

            if (empty($rows)) {
                $this->warn('Sin resultados.');

                return self::SUCCESS;
            }

            $rows = array_map(fn ($r) => (array) $r, $rows);
            $this->table(array_keys($rows[0]), $rows);
            $this->info(count($rows).' fila(s).');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
