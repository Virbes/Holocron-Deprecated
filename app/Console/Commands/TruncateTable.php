<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TruncateTable extends Command
{

    protected $signature = 'db:truncate {table : The name of the table to truncate}';
    protected $description = 'Trunca una tabla específica desactivando temporalmente las restricciones de clave foránea.';


    public function handle()
    {
        $table = $this->argument('table');

        if (! Schema::hasTable($table)) {
            $this->error("La tabla '{$table}' no existe.");
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            DB::table($table)->truncate();
            $this->info("✅ Tabla '{$table}' truncada correctamente.");
        } catch (\Throwable $e) {
            $this->error("❌ Error truncando la tabla '{$table}': " . $e->getMessage());
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
