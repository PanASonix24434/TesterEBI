@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    /* Custom Pagination Style */
    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination .page-item {
        margin: 0 5px;
    }

    .pagination .page-link {
        background-color: #ffffff;
        color: black;
        border: none;
    }

    .pagination .page-link:hover {
        background-color: #f0f0f0;
    }

    .pagination .page-item.active .page-link {
        background-color: #f0f0f0;
        color: black;
        border: none;
    }

</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Senarai Permohonan Pendaftaran Vesel Dan Peralatan Penangkapan Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Permohonan</h4>
                    <a href="{{ route('special-vessel-application-new.permohonan.register') }}" class="btn btn-custom ms-auto">Mohon</a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                        <script>try{ alert(@json(session('success'))); }catch(e){}</script>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                        <script>try{ alert(@json(session('error'))); }catch(e){}</script>
                    @endif
                    @php
                        $pinSequences = [121, 122, 123, 124, 125, 126, 141];
                        $applicationsCollection = $applications instanceof \Illuminate\Pagination\AbstractPaginator
                            ? $applications->getCollection()
                            : collect($applications);
                        $showPinHeader = $applicationsCollection->contains(function ($application) use ($pinSequences) {
                            return in_array($application->sequence_no, $pinSequences);
                        });
                    @endphp
                    <!-- Table -->
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-left">No.</th>
                                <th scope="col" class="text-left">No. Kelulusan Perolehan</th>
                                <th scope="col" class="text-left">No. Rujukan Permohonan</th> <!-- New column -->
                                <th scope="col" class="text-left">Tarikh Permohonan</th>
                                <th scope="col" class="text-left">Status</th>
                                <th scope="col" class="text-left">{{ $showPinHeader ? 'No PIN' : 'Tindakan' }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applications as $index => $app)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $app->approval_no ?? ($app->vessel->kelulusan_no ?? '-') }}</td>
                                <td>{{ $app->ref_no ?? 'N/A' }}</td> <!-- Displaying the reference number -->
                                <td>{{ $app->created_at->format('d-m-Y') }}</td>
                                <td>
                                    @switch($app->sequence_no)
                                        {{-- @case(100)
                                        <span class="btn col-md bg-danger" style="pointer-events: none; cursor: default;">Permohonan Tidak Sah</span>@break
                                        @case(101)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Permohonan Bermula</span>@break
                                        @case(102)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(103)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(104)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Mohon Tarikh Mesyuarat Kickoff</span>@break
                                        @case(105)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(106)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(107)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(108)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(109)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Mohon Tarikh Mesyuarat 50% Pembinaan Vesel</span>@break
                                        @case(110)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(111)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(112)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Mohon Tarikh Mesyuarat 100%</span>@break
                                        @case(113)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(114)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(115)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(116)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(117)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Negeri</span>@break
                                        @case(118)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Aktiviti SLP</span>@break
                                        @case(119)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(120)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Mohon Tarikh Pendaftaran Vesel</span>@break
                                        @case(121)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(122)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(123)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(124)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(125)
                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Daerah</span>@break
                                        @case(126)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(127)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(128)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Permohonan Berjaya!</span>@break
                                        @case(140)
                                        <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Permohonan Diluluskan</span>
                                        @break
                                        @default
                                        <span class="btn col-md bg-secondary" style="pointer-events: none; cursor: default;">Tidak Diketahui</span>
                                    @endswitch --}}
                                    @case(100)
                                            <span class="btn col-md bg-danger" style="pointer-events: none; cursor: default;">Permohonan Tidak Sah</span>@break
                                        @case(101)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Permohonan</span>@break
                                        @case(102)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Pengesahan Permohonan</span>@break
                                        @case(103)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Tarikh Mesyuarat Kickoff</span>@break
                                        @case(104)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sahkan Tarikh Mesyuarat Kickoff</span>@break
                                        @case(105)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Minit Mesyuarat Kickoff</span>@break
                                        @case(106)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Minit Mesyuarat Kickoff</span>@break
                                        @case(107)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sahkan Minit Mesyuarat Kickoff</span>@break
                                        @case(108)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Tarikh Mesyuarat 50%</span>@break
                                        @case(109)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sahkan Tarikh Mesyuarat 50%</span>@break
                                        @case(110)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Laporan Pembinaan 50%</span>@break
                                        @case(111)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Tarikh Mesyuarat 100%</span>@break
                                        @case(112)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sahkan Tarikh Mesyuarat 100%</span>@break
                                        @case(113)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Laporan Pembinaan 100%</span>@break
                                        @case(114)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Laporan HOB</span>@break
                                        @case(115)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Laporan</span>@break
                                        @case(116)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Keputusan Laporan</span>@break
                                        @case(117)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Borang Aktiviti</span>@break
                                        @case(118)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Borang Aktiviti</span>@break
                                        @case(119)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Tarikh Pemeriksaan LPI</span>@break
                                        @case(120)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sahkan Tarikh Pemeriksaan LPI</span>@break
                                        @case(121)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Isi Borang LPI</span>@break
                                        @case(122)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Borang LPI</span>@break
                                        @case(123)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Serah Lesen dan Geran Lama</span>@break
                                        @case(124)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Muat Naik Resit Bayaran</span>@break
                                        @case(125)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Resit Bayaran</span>@break
                                        @case(126)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Cetak Lesen dan Geran</span>@break
                                        @case(127)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Diproses Peringkat Ibu Pejabat</span>@break
                                        @case(128)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Permohonan Berjaya!</span>@break
                                        @case(129)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan SLP Tidak Lengkap</span>@break
                                        @case(131)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Laporan</span>@break
                                        @case(132)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Permohonan Tidak Lengkap</span>@break
                                        @case(133)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Pengesahan GA Tidak Sah</span>@break
                                        @case(134)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Minit Mesyuarat Kickoff Tidak Lengkap</span>@break
                                        @case(135)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Minit Mesyuarat Kickoff Tidak Sah</span>@break
                                        @case(136)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Laporan 100% Tidak Lengkap</span>@break
                                        @case(137)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Semakan Laporan 100% Tidak Lengkap</span>@break
                                        @case(138)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Laporan LPI Tidak Lengkap</span>@break
                                        @case(141)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Resit Pembayaran Tidak Lengkap</span>@break
                                        @case(143)
                                            <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Laporan 100% Tidak Lengkap</span>@break
                                        @case(140)
                                            <span class="btn col-md bg-success" style="pointer-events: none; cursor: default;">Permohonan Diluluskan</span>
                                        @break
                                        @default
                                            <span class="btn col-md bg-secondary" style="pointer-events: none; cursor: default;">Tidak Diketahui</span>
                                    @endswitch
                                </td>
                                

                                {{-- Ulasan --}}
                                {{-- <td>
                                    @if($app->status === 100)
                                    {{ optional($app->review2)->comments 
                                           ?? $app->review->officer_review 
                                           ?? 'Tiada Ulasan' }}
                                    @else
                                    &mdash;
                                    @endif
                                </td> --}}

                                {{-- Tindakan --}}
                                <td class="text-left">
                                    @if (in_array($app->sequence_no, [132, 133]))
                                        <a href="{{ route('special-vessel-application-new.permohonan.register', $app->id) }}" class="col-md btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    @elseif ($app->sequence_no == 103)
                                        <a href="{{ route('special-vessel-application-new.permohonan.date_kickoff.show', $app->id) }}" class="col-md btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    @elseif ($app->sequence_no == 108)
                                        <a href="{{ route('special-vessel-application-new.permohonan.date_50', $app->id) }}" class="col-md btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    @elseif ($app->sequence_no == 111)
                                        <a href="{{ route('special-vessel-application-new.permohonan.date_100', $app->id) }}" class="col-md btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    @elseif (in_array($app->sequence_no, [117, 129]))
                                        <a href="{{ route('special-vessel-application-new.permohonan.register_SLP', $app->id) }}" class="col-md btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    @elseif (in_array($app->sequence_no, [119, 138]))
                                        <a href="{{ route('special-vessel-application-new.permohonan.register_inspection', $app->id) }}" class="col-md btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </a>

                                    @elseif (in_array($app->sequence_no, [121,122,123, 124, 125, 126, 141]))
                                        <div class="border rounded p-2 text-center bg-primary">
                                            <strong></strong>
                                            <span>{{ $app->pin_no ?? '-' }}</span>
                                        </div>
                                    {{-- @if(in_array($app->sequence_no, [132, 133]))
                                    <a href="{{ route('special-vessel-application-new.permohonan.register', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 103)
                                    <a href="{{ route('special-vessel-application-new.entry.date_kickoff', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 108)
                                    <a href="{{ route('special-vessel-application-new.entry.date_kickoff', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 111)
                                    <a href="{{ route('special-vessel-application-new.entry.date_kickoff', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 117)
                                    <a href="{{ route('special-vessel-application-new.entry.date_kickoff', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 117)
                                    <a href="{{ route('special-vessel-application-new.entry.date_kickoff', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                    @elseif($app->sequence_no == 119)
                                    <a href="{{ route('special-vessel-application-new.entry.date_kickoff', $app->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a> --}}
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Tiada data permohonan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination Section -->
                    <div class="mt-4">
                        {{ $applications->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Add custom JavaScript code here if needed
    
</script>
@endpush



