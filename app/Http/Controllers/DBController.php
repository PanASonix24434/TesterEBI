<?php
// app/Http/Controllers/DB/DBController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

use Symfony\Component\Process\Process;

class DBController extends Controller
{
    /** Combined page: table list + download forms */
    public function index()
    {
        // inside DBController@index()
        [$driver, $tables] = $this->driverAndTables();
        $conn              = config('database.default');
        $cfg               = config("database.connections.$conn");
        return view('db.index', [
            'driver' => strtoupper($driver),
            'tables' => $tables,
            'dbName' => $cfg['database'] ?? '—',
            'dbHost' => $cfg['host'] ?? 'local',
        ]);
    }

    /** POST /DB/export — download specific table as CSV/JSON/SQL */

    public function exportTable(Request $request): StreamedResponse
    {
        [, $tables] = $this->driverAndTables();

        $request->validate([
            'table'          => ['required', 'string', function ($a, $v, $fail) use ($tables) {
                if (! in_array($v, $tables, true)) {
                    $fail('Invalid table selected.');
                }

            }],
            'format'         => ['nullable', 'in:csv,json,sql'],
            'include_schema' => ['nullable', 'boolean'], // only applies to SQL
        ]);

        $table         = (string) $request->input('table');
        $format        = (string) ($request->input('format') ?: 'csv');
        $includeSchema = (bool) $request->boolean('include_schema', true); // default true for SQL

        $columns = Schema::getColumnListing($table);
        abort_if(empty($columns), 400, 'No columns for table.');

        $app   = str_replace(' ', '_', strtolower(config('app.name', 'laravel')));
        $stamp = now()->format('Ymd_His');
        $fname = "{$app}_{$table}_{$stamp}.{$format}";

        return response()->streamDownload(function () use ($table, $columns, $format, $includeSchema) {
            @set_time_limit(0);

            $driver = config('database.connections.' . config('database.default') . '.driver');
            $iq     = $driver === 'mysql' ? '`' : '"';
            $qid    = fn($id) => $iq . str_replace($iq, $iq . $iq, $id) . $iq;

            $pdo = DB::getPdo();
            $qv  = function ($v) use ($pdo) {
                if ($v === null) {
                    return 'NULL';
                }

                if ($v instanceof \DateTimeInterface) {
                    return $pdo->quote($v->format('Y-m-d H:i:s'));
                }

                if (is_bool($v)) {
                    return $v ? '1' : '0';
                }

                if (is_int($v) || is_float($v)) {
                    return (string) $v;
                }

                if (is_array($v) || is_object($v)) {
                    return $pdo->quote(json_encode($v, JSON_UNESCAPED_UNICODE));
                }

                return $pdo->quote((string) $v);
            };

            if ($format === 'csv') {
                $out = fopen('php://output', 'w');
                fputcsv($out, $columns);
                foreach (DB::table($table)->select($columns)->cursor() as $row) {
                    $line = [];
                    foreach ($columns as $c) {
                        $v = $row->{$c} ?? null;
                        if (is_bool($v)) {
                            $v = $v ? 1 : 0;
                        }

                        if (is_object($v) || is_array($v)) {
                            $v = json_encode($v, JSON_UNESCAPED_UNICODE);
                        }

                        $line[] = $v;
                    }
                    fputcsv($out, $line);
                }
                fclose($out);
                return;
            }

            if ($format === 'json') {
                echo '[';
                $first = true;
                foreach (DB::table($table)->select($columns)->cursor() as $row) {
                    $obj = [];
                    foreach ($columns as $c) {
                        $v = $row->{$c} ?? null;
                        if ($v instanceof \DateTimeInterface) {
                            $v = $v->format('c');
                        }

                        $obj[$c] = $v;
                    }
                    if (! $first) {
                        echo ',';
                    }

                    echo json_encode($obj, JSON_UNESCAPED_UNICODE);
                    $first = false;
                }
                echo ']';
                return;
            }

            // ---------- SQL (data as INSERTs) ----------
            echo "-- Dump of table {$table}\n-- Generated at " . now()->toDateTimeString() . "\n\n";

            if ($includeSchema) {
                if ($driver === 'mysql') {
                    $schemaRow = DB::selectOne("SHOW CREATE TABLE {$qid($table)}");
                    if ($schemaRow && isset($schemaRow->{'Create Table'})) {
                        echo "DROP TABLE IF EXISTS {$qid($table)};\n";
                        echo $schemaRow->{'Create Table'} . ";\n\n";
                    } else {
                        echo "-- (Schema not available via SHOW CREATE TABLE)\n\n";
                    }
                } elseif ($driver === 'pgsql') {
                    echo "-- NOTE: For PostgreSQL schema, run: pg_dump -s -t {$table} <dbname>\n\n";
                } elseif ($driver === 'sqlite') {
                    echo "-- NOTE: For SQLite schema, run: .schema {$table} in sqlite3\n\n";
                }
            } else {
                echo "-- (Schema omitted; data INSERTs only)\n\n";
            }

            $colList = implode(', ', array_map($qid, $columns));
            $prefix  = "INSERT INTO {$qid($table)} ({$colList}) VALUES ";

            $batch  = 0;
            $opened = false;

            foreach (DB::table($table)->select($columns)->cursor() as $row) {
                if (! $opened) {echo $prefix; $opened = true;} else {echo ",\n";}

                $vals = [];
                foreach ($columns as $c) {
                    $vals[] = $qv($row->{$c} ?? null);
                }

                echo '(' . implode(', ', $vals) . ')';

                if (++$batch >= 500) {
                    echo ";\n"; // close batch
                    $batch  = 0;
                    $opened = false; // next row reopens with prefix
                }
            }

            if ($opened) {
                echo ";\n";
            }
            // close last INSERT
            else {
                echo "-- no rows\n";
            }
            // empty table
        }, $fname, [
            'Content-Type' => $format === 'csv'
                ? 'text/csv; charset=UTF-8'
                : ($format === 'json'
                    ? 'application/json; charset=UTF-8'
                    : 'application/sql; charset=UTF-8'),
        ]);
    }

    public function exportDb(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        [$driver, $tables] = $this->driverAndTables();
        abort_unless($driver === 'mysql', 501, 'Binary-less full dump is implemented for MySQL only.');

        $app   = str_replace(' ', '_', strtolower(config('app.name', 'laravel')));
        $stamp = now()->format('Ymd_His');
        $fname = "{$app}_full_{$stamp}.sql";

        return response()->streamDownload(function () use ($tables) {
            @set_time_limit(0);
            $pdo = DB::getPdo();
            $qid = fn($id) => '`' . str_replace('`', '``', $id) . '`';
            $qv  = function ($v) use ($pdo) {
                if ($v === null) {
                    return 'NULL';
                }

                if ($v instanceof \DateTimeInterface) {
                    return $pdo->quote($v->format('Y-m-d H:i:s'));
                }

                if (is_bool($v)) {
                    return $v ? '1' : '0';
                }

                if (is_int($v) || is_float($v)) {
                    return (string) $v;
                }

                if (is_array($v) || is_object($v)) {
                    return $pdo->quote(json_encode($v, JSON_UNESCAPED_UNICODE));
                }

                return $pdo->quote((string) $v);
            };

            echo "-- Full dump generated at " . now()->toDateTimeString() . "\n";
            echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

            foreach ($tables as $table) {
                echo "-- ------------------------------\n-- Table: {$table}\n-- ------------------------------\n";
                $row    = DB::selectOne("SHOW CREATE TABLE {$qid($table)}");
                $create = $row?->{'Create Table'} ?? null;
                if ($create) {
                    echo "DROP TABLE IF EXISTS {$qid($table)};\n{$create};\n\n";
                } else {
                    echo "-- (SHOW CREATE TABLE unavailable)\n\n";
                }

                $cols = Schema::getColumnListing($table);
                if (empty($cols)) {echo "-- (no columns)\n\n";continue;}

                $colList = implode(', ', array_map($qid, $cols));
                $prefix  = "INSERT INTO {$qid($table)} ({$colList}) VALUES ";

                $n      = 0;
                $opened = false;
                foreach (DB::table($table)->select($cols)->cursor() as $rowObj) {
                    if (! $opened) {echo $prefix; $opened = true;}
                    if ($n > 0) {
                        echo ",\n";
                    }

                    $vals = [];
                    foreach ($cols as $c) {
                        $vals[] = $qv($rowObj->{$c} ?? null);
                    }

                    echo '(' . implode(', ', $vals) . ')';
                    if (++$n >= 500) {echo ";\n"; $n = 0; $opened = false;}
                }
                if ($opened) {
                    echo ";\n";
                }

                echo "\n";
            }

            echo "SET FOREIGN_KEY_CHECKS=1;\n";
        }, $fname, ['Content-Type' => 'application/sql; charset=UTF-8']);
    }

    /** Helper: returns [driver, tables[]] */
    private function driverAndTables(): array
    {
        $conn   = config('database.default');
        $driver = config("database.connections.$conn.driver");

        if ($driver === 'mysql') {
            $rows = DB::select("SELECT TABLE_NAME AS name FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");
        } elseif ($driver === 'pgsql') {
            $rows = DB::select("SELECT tablename AS name FROM pg_catalog.pg_tables WHERE schemaname NOT IN ('pg_catalog','information_schema') ORDER BY tablename");
        } else { // sqlite
            $rows = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
        }

        return [$driver, collect($rows)->pluck('name')->values()->all()];
    }

    public function runSql(Request $request)
    {
        $data = $request->validate([
            'sql'         => ['required', 'string', 'max:200000'],
            'limit'       => ['nullable', 'integer', 'min:1', 'max:50000'],
            'allow_write' => ['nullable', 'boolean'], // checkbox to allow non-read ops
            'dry_run'     => ['nullable', 'boolean'], // checkbox to rollback
            'wrap_tx'     => ['nullable', 'boolean'], // checkbox to wrap in transaction
        ]);

        // Normalize SQL: strip comments, allow one trailing semicolon
        $sql = trim($data['sql']);
        $sql = preg_replace('/--.*$/m', '', $sql);     // -- inline comments
        $sql = preg_replace('#/\*.*?\*/#s', '', $sql); // /* block comments */
        $sql = trim($sql);

        $semiCount = substr_count($sql, ';');
        if ($semiCount > 1 || ($semiCount === 1 && ! Str::endsWith($sql, ';'))) {
            return response()->json(['ok' => false, 'error' => 'Only a single statement is allowed.'], 422);
        }
        $sql = rtrim($sql, ";\r\n\t ");

        $first = strtolower(Str::of($sql)->ltrim(" \t\n\r(")->before(' '));

        $isReadOnly = in_array($first, ['select', 'show', 'describe', 'desc', 'explain', 'pragma'], true);

        // If write/DDL requested, require env flag + user confirmation
        $dangerEnabled = (bool) env('DANGER_SQL_CONSOLE', false);
        $allowWrite    = (bool) ($data['allow_write'] ?? false);

        if (! $isReadOnly && (! $dangerEnabled || ! $allowWrite)) {
            return response()->json([
                'ok'    => false,
                'error' => 'Write/DDL disabled. Enable DANGER_SQL_CONSOLE and tick "Allow write/DDL".',
            ], 403);
        }

        // Auto LIMIT for SELECT if missing
        $limit = (int) ($data['limit'] ?? 1000);
        if ($first === 'select' && ! preg_match('/\blimit\b/i', $sql)) {
            $sql .= " LIMIT {$limit}";
        }

        @set_time_limit(15);
        $started = microtime(true);

        try {
            if ($isReadOnly) {
                                             // Data-returning statements
                $rowsObj = DB::select($sql); // IMPORTANT: pass plain string
                $ms      = (int) round((microtime(true) - $started) * 1000);
                $rows    = array_map(fn($r) => (array) $r, $rowsObj);
                $cols    = ! empty($rows) ? array_keys($rows[0]) : [];
                return response()->json([
                    'ok'      => true, 'mode'  => 'read',
                    'sql'     => $sql, 'ms'    => $ms, 'rows' => count($rows),
                    'columns' => $cols, 'data' => $rows,
                ]);
            }

            // Mutating/DDL path (single statement)
            $wrapTx   = (bool) ($data['wrap_tx'] ?? true);
            $dryRun   = (bool) ($data['dry_run'] ?? false);
            $affected = null;

            if ($wrapTx) {
                DB::beginTransaction();
                try {
                    // affectingStatement returns affected rows for UPDATE/DELETE; DDL may return 0/true
                    $affected = DB::affectingStatement($sql);
                    if ($dryRun) {
                        DB::rollBack(); // NOTE: many DDLs auto-commit (MySQL), rollback may not undo them
                    } else {
                        DB::commit();
                    }
                } catch (\Throwable $e) {
                    DB::rollBack();
                    throw $e;
                }
            } else {
                // No transaction
                $affected = DB::affectingStatement($sql);
            }

            $ms = (int) round((microtime(true) - $started) * 1000);
            return response()->json([
                'ok'       => true, 'mode'       => 'write',
                'sql'      => $sql, 'ms'         => $ms,
                'affected' => $affected,
                'wrapped'  => $wrapTx, 'dry_run' => $dryRun,
                'note'     => 'DDL may not be transactional on your DB; dry-run cannot guarantee rollback for DDL.',
            ]);

        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function runTerminal(Request $request)
    {
        if (! (bool) env('TERMINAL_ENABLED', false)) {
            return response()->json(['ok' => false, 'error' => 'Terminal disabled by server config'], 403);
        }

        $data = $request->validate([
            'cmd' => ['required', 'string', 'max:2000'],         // e.g. "artisan migrate:status" or "git status"
            'cwd' => ['nullable', 'string', 'max:500'],          // optional working dir (relative)
            'to'  => ['nullable', 'integer', 'min:1', 'max:60'], // timeout seconds
        ]);

        // Basic disallow of shell metacharacters (we don’t spawn a shell, but block anyway)
        $bad = ['|', '&', ';', '>', '<', '`', '$', '\n'];
        foreach ($bad as $b) {
            if (str_contains($data['cmd'], $b)) {
                return response()->json(['ok' => false, 'error' => 'Pipes/redirection are not allowed'], 422);
            }
        }

        // Parse command into tokens (handles quoted args): e.g. php "script with spaces.php" --flag
        $tokens = str_getcsv(trim($data['cmd']), ' ');
        if (empty($tokens)) {
            return response()->json(['ok' => false, 'error' => 'Empty command'], 422);
        }

        // Allow-list check (first token or alias)
        $allow = collect(explode(',', (string) env('TERMINAL_ALLOW', '')))->map(fn($s) => trim($s))->filter()->values()->all();
        $alias = strtolower($tokens[0]); // e.g. 'artisan', 'php', 'git', 'composer', 'mysqldump'
        if (! in_array($alias, $allow, true)) {
            return response()->json(['ok' => false, 'error' => "Command not allowed: {$alias}"], 403);
        }

        // Build final command array (NO shell)
        $cmd = [];
        if ($alias === 'artisan') {
            // Run "php artisan <args...>" (Windows: use PHP_BIN_PATH or PHP_BINARY)
            $php = env('PHP_BIN_PATH') ?: (PHP_BINARY ?: 'php');
            $cmd = array_merge([$php, base_path('artisan')], array_slice($tokens, 1));
        } elseif ($alias === 'php') {
            // Use explicit PHP if provided
            $php = env('PHP_BIN_PATH') ?: (PHP_BINARY ?: 'php');
            $cmd = array_merge([$php], array_slice($tokens, 1));
        } else {
            // Other binaries (git, composer, mysqldump) – assumes in PATH
            $cmd = $tokens;
        }

        // Working directory (restrict to project tree)
        $cwd = base_path();
        if (! empty($data['cwd'])) {
            $candidate = realpath(base_path($data['cwd']));
            if ($candidate && Str::startsWith($candidate, base_path())) {
                $cwd = $candidate;
            }
        }

        $timeout = (int) ($data['to'] ?? 15);

        try {
            $start   = microtime(true);
            $process = new Process($cmd, $cwd, null, null, $timeout);
            $process->run(); // synchronous
            $ms = (int) round((microtime(true) - $start) * 1000);

            return response()->json([
                'ok'     => $process->isSuccessful(),
                'exit'   => $process->getExitCode(),
                'ms'     => $ms,
                'cmd'    => $cmd,
                'cwd'    => $cwd,
                'stdout' => $process->getOutput(),
                'stderr' => $process->getErrorOutput(),
            ], $process->isSuccessful() ? 200 : 400);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'    => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
