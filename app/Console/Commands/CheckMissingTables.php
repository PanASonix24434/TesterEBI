<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class CheckMissingTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-missing-tables
                            {--paths=* : Paths to scan (defaults to app/Models, app/Http/Controllers, routes, resources/views)}
                            {--create : Create migration stubs for missing tables}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan code for referenced DB tables and report which are missing in the database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Scanning code for referenced table names...');

        $paths = $this->option('paths');
        if (empty($paths)) {
            $paths = [
                base_path('app/Models'),
                base_path('app/Http/Controllers'),
                base_path('routes'),
                base_path('resources/views'),
            ];
        }

        $fs = new Filesystem();
        $tables = [];

        foreach ($paths as $path) {
            if (!$fs->exists($path)) {
                continue;
            }

            $files = $fs->allFiles($path);
            foreach ($files as $file) {
                // only scan PHP and Blade files
                $ext = $file->getExtension();
                if (!in_array($ext, ['php', 'blade.php', 'blade'])) {
                    continue;
                }

                $content = $fs->get($file->getRealPath());

                // protected $table = 'name'
                if (preg_match_all('/protected\\s+\\$table\\s*=\\s*[\\\'\\"]([^\\\'\\"]+)[\\\'\\"]/', $content, $m)) {
                    foreach ($m[1] as $t) {
                        $tables[] = $t;
                    }
                }

                // DB::table('name')
                if (preg_match_all('/DB::table\\(\\s*[\\\'\\"]([^\\\'\\"]+)[\\\'\\"]\\s*\\)/', $content, $m)) {
                    foreach ($m[1] as $t) {
                        $tables[] = $t;
                    }
                }

                // Schema::create('name', ...)
                if (preg_match_all('/Schema::create\\(\\s*[\\\'\\"]([^\\\'\\"]+)[\\\'\\"]\\s*,/', $content, $m)) {
                    foreach ($m[1] as $t) {
                        $tables[] = $t;
                    }
                }

                // ->table('name') usage
                if (preg_match_all('/->table\\(\\s*[\\\'\\"]([^\\\'\\"]+)[\\\'\\"]\\s*\\)/', $content, $m)) {
                    foreach ($m[1] as $t) {
                        $tables[] = $t;
                    }
                }

                // If it's a model file under app/Models and no $table is defined, infer table name
                if (Str::contains($file->getRealPath(), DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'Models'.DIRECTORY_SEPARATOR)) {
                    if (preg_match('/class\\s+([A-Za-z0-9_]+)\\s+/', $content, $mm)) {
                        $class = $mm[1];
                        if (!preg_match('/protected\\s+\\$table\\s*=/', $content)) {
                            $inferred = Str::snake(Str::pluralStudly($class));
                            $tables[] = $inferred;
                        }
                    }
                }
            }
        }

        $tables = array_unique(array_filter(array_map('trim', $tables)));

        if (empty($tables)) {
            $this->info('No table names found during scan.');
            return 0;
        }

        $this->info('Found '.count($tables).' referenced tables. Checking existence...');

        $missing = [];
        foreach ($tables as $table) {
            try {
                if (!Schema::hasTable($table)) {
                    $missing[] = $table;
                }
            } catch (\Exception $e) {
                $this->error("Error checking table {$table}: ".$e->getMessage());
            }
        }

        if (empty($missing)) {
            $this->info('All referenced tables exist in the database.');
            return 0;
        }

        $this->warn('Missing tables:');
        foreach ($missing as $t) {
            $this->line('- '.$t);
        }

        if ($this->option('create')) {
            foreach ($missing as $t) {
                $name = "create_{$t}_table";
                $this->info("Creating migration for {$t} ...");
                Artisan::call('make:migration', ['name' => $name]);
                $this->info(trim(Artisan::output()));
            }
            $this->info('Migration stubs created. Edit them to add columns and run migrations.');
        }

        return 0;
    }
}
