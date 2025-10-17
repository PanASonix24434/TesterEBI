@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        .corporate-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .corporate-card-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-bottom: none;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .search-container {
            display: flex;
            align-items: center;
        }

        .corporate-table {
            margin: 0;
        }

        .corporate-table thead th {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: #475569;
            font-weight: 700;
            font-size: 0.875rem;
            padding: 1.25rem 1.5rem;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
        }

        .corporate-table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #059669, #047857);
        }

        .corporate-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f1f5f9;
            background: rgba(255, 255, 255, 0.8);
        }

        .corporate-table tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .corporate-table tbody td {
            padding: 1rem 1.5rem;
            border: none;
            vertical-align: middle;
        }

        .corporate-table tbody td:first-child {
            font-weight: 600;
            color: #64748b;
            width: 60px;
            text-align: center;
        }

        .module-link {
            color: #1e293b;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            display: inline-block;
        }

        .module-link::before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #10b981, #059669);
            transition: width 0.3s ease;
        }

        .module-link:hover {
            color: #059669;
            text-decoration: none;
        }

        .module-link:hover::before {
            width: 100%;
        }

        .search-box {
            background: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            width: 250px;
        }

        .search-box:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.8);
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.2);
        }

        .search-box::placeholder {
            color: rgba(0, 0, 0, 0.6);
        }

        @media (max-width: 768px) {
            .corporate-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .search-container {
                width: 100%;
            }

            .search-box {
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="corporate-card">
                            <div class="corporate-card-header">
                                <h2 class="card-title">Senarai Tindakan Modul Nelayan Darat - Permohonan Ganti Kulit</h2>
                                <div class="search-container">
                                    <input type="search" class="search-box" placeholder="Cari modul..." id="searchInput">
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="corporate-table w-100" id="table-data">
                                        <thead>
                                            <tr>
                                                <th>Bil</th>
                                                <th>Nama Modul</th>
                                                <th>Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>1</td>
                                                <td>Permohonan Ganti Kulit</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.permohonan-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Semakan Dokumen & Ulasan</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.semakanDokumen-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Sah/Pinda Tarikh Pemeriksaan LPI</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.pindaLpi-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>Laporan LPI</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.laporanLpi-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>Keputusan</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.keputusan-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>Resit Bayaran</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.resitBayaran-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td>Semakan & Pengesahan Bayaran</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.semakanBayaran-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>8</td>
                                                <td>Cetak Lesen</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.cetakLesen-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>9</td>
                                                <td>Semakan Dokumen & Ulasan Lupus</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.semakanDokumenLupus-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>10</td>
                                                <td>Laporan LPI Lupus</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.laporanLpiLupus-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>11</td>
                                                <td>Semakan & Pengesahan Lupus</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.semakanLupus-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>11</td>
                                                <td>Semakan & Pengesahan Lupus</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.semakanLupus-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>12</td>
                                                <td>Sokongan & Ulasan Rayuan</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.sokonganUlasanR-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>13</td>
                                                <td>Semakan & Ulasan Rayuan</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.semakanUlasanR-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>14</td>
                                                <td>Keputusan Rayuan</td>
                                                <td>
							                        <a href="{{ route('gantiKulit.keputusanR-06.index') }}" target="_blank" title="Kemaskini" class="btn btn-default btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const tableRows = document.querySelectorAll('#table-data tbody tr');
        });

        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase();

            tableRows.forEach(row => {
                const moduleName = row.querySelector('.module-link').textContent.toLowerCase();

                if (moduleName.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        searchInput.addEventListener('keyup', performSearch);
        searchInput.addEventListener('input', performSearch);
        searchInput.addEventListener('search', performSearch);
    </script>
@endpush
