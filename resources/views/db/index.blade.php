@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">
                                {{ $moduleName->name ?? 'Pangkalan Data Elesen 2.0' }}
                            </h3>
                            <small class="text-muted">
                                {{ $driver }} • {{ $dbName }}@{{ $dbHost }} • {{ count($tables) }} tables • Export: CSV / JSON / SQL
                            </small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">

                                <div class="card-header"><strong>DataBase (Download)</strong></div>

                                <div class="card-body">
                                    <div class="row g-4">

                                        {{-- Left: Section 1 — Table List --}}
                                        <div class="col-lg-7">
                                            <h5 class="mb-3">Table List <span class="badge bg-secondary">{{ strtoupper($driver ?? '') }}</span></h5>

                                            @if (empty($tables))
                                                <p class="text-muted mb-0">No tables found.</p>
                                            @else
                                                <div class="row mb-3">
                                                    <div class="col-sm-7">
                                                        <input id="tbl-filter" class="form-control" placeholder="Filter table names…">
                                                    </div>
                                                    <div class="col-sm-5 text-sm-end mt-sm-0 mt-2">
                                                        <span class="badge bg-secondary">Total: {{ count($tables) }}</span>
                                                    </div>
                                                </div>

                                                <ul id="tbl-list" class="list-group" style="max-height: 400px; overflow:auto;">
                                                    @foreach ($tables as $t)
                                                        <li class="list-group-item">{{ $t }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>

                                        {{-- Right: Section 2 — Downloads --}}
                                        <div class="col-lg-5">
                                            <h5 class="mb-3">Downloads</h5>

                                            {{-- 2A. Download specific table --}}
                                            <div class="mb-3 rounded border p-3">
                                                <h6 class="mb-3">Download Specific Table</h6>
                                                <form method="POST" action="{{ route('DB.export') }}" class="row g-3">
                                                    @csrf
                                                    <div class="col-12">
                                                        <label class="form-label">Table</label>
                                                        <select name="table" class="form-select" required>
                                                            <option value="" disabled {{ old('table') ? '' : 'selected' }}>— Select table —</option>
                                                            @foreach ($tables ?? [] as $t)
                                                                <option value="{{ $t }}" {{ old('table') === $t ? 'selected' : '' }}>
                                                                    {{ $t }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Format</label>
                                                        <select name="format" id="fmt" class="form-select">
                                                            @php $fmtOld = old('format', 'csv'); @endphp
                                                            <option value="csv" {{ $fmtOld === 'csv' ? 'selected' : '' }}>CSV</option>
                                                            <option value="json" {{ $fmtOld === 'json' ? 'selected' : '' }}>JSON</option>
                                                            <option value="sql" {{ $fmtOld === 'sql' ? 'selected' : '' }}>SQL (INSERT statements)
                                                            </option>
                                                        </select>

                                                        {{-- SQL-only: include schema --}}
                                                        <div id="schema-wrap" class="form-check mt-2" style="display:none;">
                                                            @php $include = old('include_schema', '1'); @endphp
                                                            <input class="form-check-input" type="checkbox" name="include_schema" id="include_schema"
                                                                value="1" {{ $include ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="include_schema">
                                                                Include schema (DROP + CREATE TABLE)
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 d-flex align-items-end">
                                                        <button class="btn btn-primary w-100">Download</button>
                                                    </div>
                                                </form>

                                                @error('table')
                                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- 2B. Download whole DB --}}
                                            <div class="rounded border p-3">
                                                <h6 class="mb-3">Download Whole DB (.sql)</h6>
                                                <form method="POST" action="{{ route('DB.export.db') }}">
                                                    @csrf
                                                    <button class="btn btn-danger w-100">Download Full Database (.sql)</button>
                                                </form>
                                                <small class="text-muted d-block mt-2">
                                                    CSV/JSON = data only. SQL = data as INSERTs (plus CREATE TABLE if selected). Full DB uses
                                                    spatie/db-dumper.
                                                </small>
                                            </div>
                                        </div>

                                        {{-- Tiny JS to toggle the schema checkbox only when SQL is selected --}}
                                        <script>
                                            (function() {
                                                const fmt = document.getElementById('fmt');
                                                const wrap = document.getElementById('schema-wrap');
                                                if (!fmt || !wrap) return;

                                                const toggle = () => {
                                                    wrap.style.display = fmt.value === 'sql' ? '' : 'none';
                                                };
                                                fmt.addEventListener('change', toggle);
                                                toggle(); // set initial state
                                            })();
                                        </script>

                                    </div>

                                    <div class="row"></div>

                                </div>

                            </div>
                            <div class="card-footer"></div>

                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><strong>SQL Console (read-only)</strong></div>
                            <div class="card-body">
                                <form id="sql-form" class="row g-3" onsubmit="return runSql(event)">
                                    @csrf
                                    <div class="col-12">
                                        <label class="form-label">SQL</label>
                                        <textarea name="sql" id="sql" rows="4" class="form-control" style="text-transform:none" autocapitalize="off" autocorrect="off"
                                            spellcheck="false" placeholder="SELECT * FROM users LIMIT 100"></textarea>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Row limit (for SELECT)</label>
                                        <input type="number" name="limit" id="limit" class="form-control" min="1" max="50000"
                                            value="1000">
                                    </div>

                                    <div class="col-md-9">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="allow_write" name="allow_write" value="1">
                                            <label class="form-check-label text-danger fw-semibold" for="allow_write">
                                                Allow write/DDL (danger)
                                            </label>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-sm-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="wrap_tx" name="wrap_tx" value="1"
                                                        checked>
                                                    <label class="form-check-label" for="wrap_tx">Wrap in transaction</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="dry_run" name="dry_run" value="1">
                                                    <label class="form-check-label" for="dry_run">Dry run (rollback)</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end">
                                        <button class="btn btn-outline-primary" id="run-btn">Run</button>
                                    </div>
                                </form>

                                <div id="sql-status" class="mt-3"></div>
                                <div class="table-responsive mt-2" style="max-height:420px;overflow:auto;display:none" id="sql-table-wrap">
                                    <table class="table-sm table-striped table align-middle">
                                        <thead id="sql-thead"></thead>
                                        <tbody id="sql-tbody"></tbody>
                                    </table>
                                </div>

                                <script>
                                    async function runSql(e) {
                                        e.preventDefault();
                                        const btn = document.getElementById('run-btn');
                                        const status = document.getElementById('sql-status');
                                        const wrap = document.getElementById('sql-table-wrap');
                                        const thead = document.getElementById('sql-thead');
                                        const tbody = document.getElementById('sql-tbody');

                                        btn.disabled = true;
                                        status.innerHTML = 'Running…';
                                        wrap.style.display = 'none';
                                        thead.innerHTML = '';
                                        tbody.innerHTML = '';

                                        const fd = new FormData(document.getElementById('sql-form'));
                                        const res = await fetch("{{ route('DB.sql.run') }}", {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json'
                                            },
                                            body: fd
                                        });

                                        let json;
                                        try {
                                            json = await res.json();
                                        } catch {
                                            json = {
                                                ok: false,
                                                error: 'Invalid server response'
                                            };
                                        }

                                        if (!json.ok) {
                                            status.innerHTML = `<div class="alert alert-danger py-2"><strong>Error:</strong> ${json.error || 'Unknown error'}</div>`;
                                            btn.disabled = false;
                                            return false;
                                        }

                                        if (json.mode === 'read') {
                                            status.innerHTML = `<div class="alert alert-success py-2"><strong>OK:</strong> ${json.rows} row(s) · ${json.ms} ms</div>`;
                                            if (json.columns.length) {
                                                thead.innerHTML = `<tr>${json.columns.map(c=>`<th style="text-transform:none">${c}</th>`).join('')}</tr>`;
                                                tbody.innerHTML = json.data.map(r => `<tr>${
        json.columns.map(c=>{
          let v = r[c]; if (v === null || v === undefined) v = '';
          if (typeof v === 'object') v = JSON.stringify(v);
          return `<td>${v}</td>`;
        }).join('')
      }</tr>`).join('');
                                                wrap.style.display = '';
                                            }
                                        } else {
                                            // write/DDL feedback
                                            status.innerHTML = `<div class="alert alert-warning py-2">
        <strong>Executed:</strong> ${json.ms} ms · affected: ${json.affected ?? 'n/a'}
        ${json.dry_run ? ' · <em>dry run (rolled back)</em>' : ''}
        <div class="small text-muted">${json.note ?? ''}</div>
      </div>`;
                                        }

                                        btn.disabled = false;
                                        return false;
                                    }
                                </script>

                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header"><strong>Terminal (safe mode)</strong></div>
                            <div class="card-body">
                                <form id="term-form" class="row g-2" onsubmit="return runTerm(event)">
                                    @csrf
                                    <div class="col-12">
                                        <label class="form-label">Command</label>
                                        <input type="text" name="cmd" id="cmd" class="form-control"
                                            placeholder="artisan migrate:status  |  git status  |  composer -V">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Working dir (relative)</label>
                                        <input type="text" name="cwd" class="form-control" placeholder="">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Timeout (s)</label>
                                        <input type="number" name="to" class="form-control" min="1" max="60" value="15">
                                    </div>
                                    <div class="col d-flex align-items-end justify-content-end gap-2">
                                        <button class="btn btn-outline-primary" type="submit" id="term-run">Run</button>
                                        <button class="btn btn-light" type="button" onclick="clearTerm()">Clear</button>
                                    </div>
                                </form>

                                <div id="term-status" class="mt-3"></div>

                                <label class="fw-semibold mt-2">STDOUT</label>
                                <pre id="term-out" class="bg-light rounded border p-2" style="max-height:300px;overflow:auto;"></pre>

                                <label class="fw-semibold mt-2">STDERR</label>
                                <pre id="term-err" class="bg-light rounded border p-2" style="max-height:200px;overflow:auto;"></pre>
                            </div>
                        </div>

                        <script>
                            async function runTerm(e) {
                                e.preventDefault();
                                const btn = document.getElementById('term-run');
                                const status = document.getElementById('term-status');
                                const out = document.getElementById('term-out');
                                const err = document.getElementById('term-err');

                                btn.disabled = true;
                                status.innerHTML = 'Running…';
                                out.textContent = '';
                                err.textContent = '';

                                const fd = new FormData(document.getElementById('term-form'));
                                const res = await fetch("{{ route('DB.terminal.run') }}", {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: fd
                                });

                                let json;
                                try {
                                    json = await res.json();
                                } catch {
                                    json = {
                                        ok: false,
                                        error: 'Invalid response'
                                    };
                                }

                                if (!json.ok) {
                                    status.innerHTML = `<div class="alert alert-danger py-2"><strong>Error:</strong> ${json.error || ('Exit '+json.exit)}</div>`;
                                } else {
                                    status.innerHTML = `<div class="alert alert-success py-2">
      <strong>OK:</strong> exit ${json.exit} · ${json.ms} ms · cwd: <code>${json.cwd}</code>
    </div>`;
                                }
                                if (json.stdout !== undefined) out.textContent = json.stdout;
                                if (json.stderr !== undefined) err.textContent = json.stderr;

                                btn.disabled = false;
                                return false;
                            }

                            function clearTerm() {
                                document.getElementById('cmd').value = '';
                                document.getElementById('term-status').innerHTML = '';
                                document.getElementById('term-out').textContent = '';
                                document.getElementById('term-err').textContent = '';
                            }
                        </script>

                    </div>
                </div>
            </div>
        @endsection

        @push('scripts')
            {{-- <script type="text/javascript">
        $(document).ready(function() {

            $("input[type=text], textarea").each(function() {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });
        });
    </script> --}}

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    var msgSuccess = @json(Session::get('success'));
                    if (msgSuccess) {
                        alert(msgSuccess);
                    }

                    var msgError = @json(Session::get('error'));
                    if (msgError) {
                        alert(msgError);
                    }
                });
            </script>

            {{-- Tiny client-side filter for table list --}}
            <script>
                (function() {
                    const input = document.getElementById('tbl-filter');
                    const list = document.getElementById('tbl-list');
                    if (!input || !list) return;
                    input.addEventListener('input', () => {
                        const q = input.value.toLowerCase();
                        for (const li of list.children) {
                            li.style.display = li.textContent.toLowerCase().includes(q) ? '' : 'none';
                        }
                    });
                })();
            </script>
        @endpush
