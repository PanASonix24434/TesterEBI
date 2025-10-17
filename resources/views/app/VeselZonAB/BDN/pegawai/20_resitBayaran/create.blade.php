@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Maklumat Resit Bayaran</h3>
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>

            <!-- Applicant Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Resit Bayaran</h5>
                </div>
                <div class="card-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3" id="resitTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumat-tab" type="button" role="tab" aria-controls="maklumat" aria-selected="true">Maklumat Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-tab" type="button" role="tab" aria-controls="laporan" aria-selected="false">Laporan Akhir</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="lpi-tab" type="button" role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="status-tab" type="button" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="tindakan-tab" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                        </li>
                    </ul>
                    <div class="tab-content p-4 border border-top-0 bg-white" id="resitTabsContent">
                        <!-- Maklumat Permohonan Tab -->
                        <div class="tab-pane fade show active" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                            <h5>Maklumat Permohonan</h5>
                            
                            <div class="row">
                                <!-- Dokumen Pelan Lakaran Vesel -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Dokumen Pelan Lakaran Vesel:</label>
                                    @if($application->general_arrangement_path)
                                        <button type="button" onclick="showFileModal('{{ $application->general_arrangement_path }}', 'Dokumen Pelan Lakaran Vesel')" class="btn btn-primary mt-2">
                                            <i class="fa fa-eye"></i> Lihat Dokumen
                                        </button>
                                    @else
                                        <div class="text-muted mt-2">Tiada dokumen</div>
                                    @endif
                                </div>
                                <!-- Dokumen Surat Tempahan Limbungan -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Dokumen Surat Tempahan Limbungan:</label>
                                    @if($application->appointment_shipyard_letter_path)
                                        <button type="button" onclick="showFileModal('{{ $application->appointment_shipyard_letter_path }}', 'Dokumen Surat Tempahan Limbungan')" class="btn btn-primary mt-2">
                                            <i class="fa fa-eye"></i> Lihat Dokumen
                                        </button>
                                    @else
                                        <div class="text-muted mt-2">Tiada dokumen</div>
                                    @endif
                                </div>
                                <!-- Cadangan Limbungan -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Cadangan Limbungan:</label>
                                    <div class="form-control-static">
                                        {{ $application->shipyard ?? '-' }}
                                    </div>
                                </div>
                                <!-- No Pengesahan Pelan Lakaran Vesel -->
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">No Pengesahan Pelan Lakaran Vesel:</label>
                                    <div class="form-control-static">
                                        {{ $application->approval_ga_no ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Seterusnya Button -->
                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary" data-nav-to="laporan">
                                    <i class="fa fa-arrow-right"></i> Seterusnya
                                </button>
                            </div>
                        </div>
                        
                        <!-- Laporan Akhir Tab -->
                        <div class="tab-pane fade" id="laporan" role="tabpanel" aria-labelledby="laporan-tab">
                            <!-- Top links -->
                            <div class="mb-3 d-flex gap-2">
                                <a href="#" class="btn btn-outline-secondary disabled" tabindex="-1" aria-disabled="true">Minute Meeting</a>
                                <a href="#" class="btn btn-outline-secondary disabled" tabindex="-1" aria-disabled="true">Laporan 50%</a>
                            </div>
                            <h5>Laporan Akhir</h5>
                            <!-- Show all details from $laporan -->
                            @if(isset($laporan) && count($laporan) > 0)
                                @foreach($laporan as $item)
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Tarikh Mesyuarat:</div>
                                                <div class="col-md-8">{{ $item->date_meeting }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Masa Mesyuarat:</div>
                                                <div class="col-md-8">{{ $item->time_meeting }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Lokasi:</div>
                                                <div class="col-md-8">{{ $item->location }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Base:</div>
                                                <div class="col-md-8">{{ $item->base }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Pegawai Bertugas:</div>
                                                <div class="col-md-8">{{ $item->officer_incharge }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Jawatan Pegawai:</div>
                                                <div class="col-md-8">{{ $item->officer_position }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Tempat Bertugas:</div>
                                                <div class="col-md-8">{{ $item->place_incharge }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <h5>Maklumat Vesel</h5>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Ukuran Panjang (UDV):</div>
                                                <div class="col-md-8">{{ $item->udv_length }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Ukuran Lebar (UDV):</div>
                                                <div class="col-md-8">{{ $item->udv_width }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Ukuran Dalam (UDV):</div>
                                                <div class="col-md-8">{{ $item->udv_depth }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Tonnage (UDV):</div>
                                                <div class="col-md-8">{{ $item->udv_tonnage }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">UGV A:</div>
                                                <div class="col-md-8">{{ $item->ugv_a }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">UGV B:</div>
                                                <div class="col-md-8">{{ $item->ugv_b }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">UGV C:</div>
                                                <div class="col-md-8">{{ $item->ugv_c }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">UGV D:</div>
                                                <div class="col-md-8">{{ $item->ugv_d }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">UGV E:</div>
                                                <div class="col-md-8">{{ $item->ugv_e }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">UGV F:</div>
                                                <div class="col-md-8">{{ $item->ugv_f }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">No GA:</div>
                                                <div class="col-md-8">{{ $item->GA_no }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Tarikh GA:</div>
                                                <div class="col-md-8">{{ $item->GA_date }}</div>
                                            </div>
                                            <!-- Vessel Pictures -->
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Kanan:</div>
                                                <div class="col-md-8">
                                                    @if($item->vessel_picture_right_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->vessel_picture_right_path }}', 'Gambar Kanan')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Kiri:</div>
                                                <div class="col-md-8">
                                                    @if($item->vessel_picture_left_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->vessel_picture_left_path }}', 'Gambar Kiri')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Depan:</div>
                                                <div class="col-md-8">
                                                    @if($item->vessel_picture_front_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->vessel_picture_front_path }}', 'Gambar Depan')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Belakang:</div>
                                                <div class="col-md-8">
                                                    @if($item->vessel_picture_back_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->vessel_picture_back_path }}', 'Gambar Belakang')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Keseluruhan:</div>
                                                <div class="col-md-8">
                                                    @if($item->vessel_picture_overall_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->vessel_picture_overall_path }}', 'Gambar Keseluruhan')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <h5>Maklumat Enjin</h5>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Jenama Enjin:</div>
                                                <div class="col-md-8">{{ $item->engine_brand }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Model Enjin:</div>
                                                <div class="col-md-8">{{ $item->engine_model }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Horsepower:</div>
                                                <div class="col-md-8">{{ $item->horsepower }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">No Enjin:</div>
                                                <div class="col-md-8">{{ $item->engine_no }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Ada Turbo:</div>
                                                <div class="col-md-8">{{ $item->has_turbo ? 'Ya' : 'Tidak' }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Enjin Baru:</div>
                                                <div class="col-md-8">{{ $item->is_brand_new ? 'Ya' : 'Tidak' }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Engine PEV:</div>
                                                <div class="col-md-8">{{ $item->engine_pev ? 'Ya' : 'Tidak' }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">No Engine PEV:</div>
                                                <div class="col-md-8">{{ $item->engine_pev_no }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Unit Tangki Minyak:</div>
                                                <div class="col-md-8">{{ $item->fueltank_unit }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Kapasiti Tangki Minyak:</div>
                                                <div class="col-md-8">{{ $item->fueltank_capacity }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Generator HP:</div>
                                                <div class="col-md-8">{{ $item->generator_hp }}</div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Generator Power:</div>
                                                <div class="col-md-8">{{ $item->generator_power }}</div>
                                            </div>
                                            <!-- Engine Pictures -->
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Enjin:</div>
                                                <div class="col-md-8">
                                                    @if($item->engine_pic_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->engine_pic_path }}', 'Gambar Enjin')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar No Enjin:</div>
                                                <div class="col-md-8">
                                                    @if($item->engine_no_pic_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->engine_no_pic_path }}', 'Gambar No Enjin')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar No Engine PEV:</div>
                                                <div class="col-md-8">
                                                    @if($item->engine_pev_no_pic_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->engine_pev_no_pic_path }}', 'Gambar No Engine PEV')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Turbo:</div>
                                                <div class="col-md-8">
                                                    @if($item->engine_turbo_pic_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->engine_turbo_pic_path }}', 'Gambar Turbo')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-md-4 fw-bold">Gambar Generator:</div>
                                                <div class="col-md-8">
                                                    @if($item->engine_generator_pic_path)
                                                        <a href="#" onclick="showFileModal('{{ $item->engine_generator_pic_path }}', 'Gambar Generator')" class="btn btn-link p-0">Lihat</a>
                                                    @else - @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-warning">Tiada maklumat laporan akhir.</div>
                            @endif
                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" data-nav-to="maklumat">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" data-nav-to="lpi">
                                    <i class="fa fa-arrow-right"></i> Seterusnya
                                </button>
                            </div>
                        </div>
                        <!-- Laporan LPI Tab -->
                        <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                            <h5>Laporan LPI</h5>
                            <div class="card mb-3">
                                <div class="card-body">
                                    @if(isset($lpi))
                                        <!-- All LPI fields as previously inserted -->
                                        <h6 class="fw-bold">Maklumat Vesel</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Lebar Marker Nail:</div>
                                            <div class="col-md-8">{{ $lpi->width_marker_nail ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan Marker Nail:</div>
                                            <div class="col-md-8">{{ $lpi->width_marker_nail_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Pilot House Cat Sebenar:</div>
                                            <div class="col-md-8">{{ $lpi->pilot_house_paint_true ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Pilot House Cat Cerah:</div>
                                            <div class="col-md-8">{{ $lpi->pilot_house_paint_bright ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Pilot House Ada Kod Zon:</div>
                                            <div class="col-md-8">{{ $lpi->pilot_house_has_zone_code ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Pilot House Alphabet:</div>
                                            <div class="col-md-8">{{ $lpi->pilot_house_alphabet }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Pilot House Atas Bumbung:</div>
                                            <div class="col-md-8">{{ $lpi->pilot_house_on_roof ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan Pilot House:</div>
                                            <div class="col-md-8">{{ $lpi->pilot_house_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Iron Hammer Marker:</div>
                                            <div class="col-md-8">{{ $lpi->iron_hammer_marker }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Iron Hammer Alphabet:</div>
                                            <div class="col-md-8">{{ $lpi->iron_hammer_alphabet }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan Iron Hammer:</div>
                                            <div class="col-md-8">{{ $lpi->iron_hammer_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">No Pendaftaran (Punch):</div>
                                            <div class="col-md-8">{{ $lpi->registration_number_is_punch ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">No Pendaftaran (Cat):</div>
                                            <div class="col-md-8">{{ $lpi->registration_number_is_paint ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan No Pendaftaran:</div>
                                            <div class="col-md-8">{{ $lpi->registration_number_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada QR Code:</div>
                                            <div class="col-md-8">{{ $lpi->has_qr_code ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">QR Code Berfungsi:</div>
                                            <div class="col-md-8">{{ $lpi->qr_code_is_working ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar QR:</div>
                                            <div class="col-md-8">@if($lpi->qr_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->qr_picture_path }}', 'Gambar QR')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan QR:</div>
                                            <div class="col-md-8">{{ $lpi->qr_picture_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada Jalur Putih:</div>
                                            <div class="col-md-8">{{ $lpi->has_white_stripes ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Jalur Putih Cerah:</div>
                                            <div class="col-md-8">{{ $lpi->white_stripes_is_bright ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Net Drum:</div>
                                            <div class="col-md-8">{{ $lpi->net_drum_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan Pukat Tunda:</div>
                                            <div class="col-md-8">{{ $lpi->pukat_tunda_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ukuran Panjang (UDV):</div>
                                            <div class="col-md-8">{{ $lpi->length_udv }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ukuran Lebar (UDV):</div>
                                            <div class="col-md-8">{{ $lpi->width_udv }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ukuran Dalam (UDV):</div>
                                            <div class="col-md-8">{{ $lpi->depth_udv }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Jumlah GRT:</div>
                                            <div class="col-md-8">{{ $lpi->grt_total }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">UGV A:</div>
                                            <div class="col-md-8">{{ $lpi->ugv_a }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">UGV B:</div>
                                            <div class="col-md-8">{{ $lpi->ugv_b }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">UGV C:</div>
                                            <div class="col-md-8">{{ $lpi->ugv_c }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">UGV D:</div>
                                            <div class="col-md-8">{{ $lpi->ugv_d }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">UGV E:</div>
                                            <div class="col-md-8">{{ $lpi->ugv_e }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">UGV F:</div>
                                            <div class="col-md-8">{{ $lpi->ugv_f }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Kiri:</div>
                                            <div class="col-md-8">@if($lpi->vessel_picture_left_path)<a href="#" onclick="showFileModal('{{ $lpi->vessel_picture_left_path }}', 'Gambar Kiri')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Kanan:</div>
                                            <div class="col-md-8">@if($lpi->vessel_picture_right_path)<a href="#" onclick="showFileModal('{{ $lpi->vessel_picture_right_path }}', 'Gambar Kanan')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Depan:</div>
                                            <div class="col-md-8">@if($lpi->vessel_picture_front_path)<a href="#" onclick="showFileModal('{{ $lpi->vessel_picture_front_path }}', 'Gambar Depan')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Belakang:</div>
                                            <div class="col-md-8">@if($lpi->vessel_picture_back_path)<a href="#" onclick="showFileModal('{{ $lpi->vessel_picture_back_path }}', 'Gambar Belakang')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Keseluruhan:</div>
                                            <div class="col-md-8">@if($lpi->vessel_picture_overall_path)<a href="#" onclick="showFileModal('{{ $lpi->vessel_picture_overall_path }}', 'Gambar Keseluruhan')">Lihat</a>@else - @endif</div>
                                        </div>

                                        <hr>
                                        <h6 class="fw-bold">Maklumat Enjin</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Jenama Enjin:</div>
                                            <div class="col-md-8">{{ $lpi->engine_brand }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Model Enjin:</div>
                                            <div class="col-md-8">{{ $lpi->engine_model }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada Turbo:</div>
                                            <div class="col-md-8">{{ $lpi->engine_has_turbo ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Turbo HP:</div>
                                            <div class="col-md-8">{{ $lpi->turbo_hp }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">No Enjin:</div>
                                            <div class="col-md-8">{{ $lpi->engine_no }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada PEV:</div>
                                            <div class="col-md-8">{{ $lpi->has_pev ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">No PEV:</div>
                                            <div class="col-md-8">{{ $lpi->pev_no }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Enjin:</div>
                                            <div class="col-md-8">@if($lpi->engine_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->engine_picture_path }}', 'Gambar Enjin')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar No Enjin:</div>
                                            <div class="col-md-8">@if($lpi->engine_no_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->engine_no_picture_path }}', 'Gambar No Enjin')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Catatan No PEV:</div>
                                            <div class="col-md-8">{{ $lpi->pev_no_picture_comment }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Turbo:</div>
                                            <div class="col-md-8">@if($lpi->turbo_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->turbo_picture_path }}', 'Gambar Turbo')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Generator:</div>
                                            <div class="col-md-8">@if($lpi->generator_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->generator_picture_path }}', 'Gambar Generator')">Lihat</a>@else - @endif</div>
                                        </div>

                                        <hr>
                                        <h6 class="fw-bold">Peralatan Pelayaran</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status Lampu Pelayaran:</div>
                                            <div class="col-md-8">{{ $lpi->shipping_lights_status ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Lampu Pelayaran:</div>
                                            <div class="col-md-8">{{ $lpi->shipping_lights_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan Lampu Pelayaran:</div>
                                            <div class="col-md-8">{{ $lpi->shipping_lights_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status MTU:</div>
                                            <div class="col-md-8">{{ $lpi->mtu_status ? 'Ya' : 'Tidak'  }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan MTU:</div>
                                            <div class="col-md-8">{{ $lpi->mtu_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan MTU:</div>
                                            <div class="col-md-8">{{ $lpi->mtu_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status AIS:</div>
                                            <div class="col-md-8">{{ $lpi->ais_status ? 'Ya' : 'Tidak'  }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan AIS:</div>
                                            <div class="col-md-8">{{ $lpi->ais_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan AIS:</div>
                                            <div class="col-md-8">{{ $lpi->ais_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status GPS:</div>
                                            <div class="col-md-8">{{ $lpi->gps_status ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan GPS:</div>
                                            <div class="col-md-8">{{ $lpi->gps_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan GPS:</div>
                                            <div class="col-md-8">{{ $lpi->gps_condition ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status CCTV:</div>
                                            <div class="col-md-8">{{ $lpi->cctv_status ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar MTU/AIS:</div>
                                            <div class="col-md-8">@if($lpi->mtu_ais_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->mtu_ais_picture_path }}', 'Gambar MTU/AIS')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Lampu Pelayaran:</div>
                                            <div class="col-md-8">@if($lpi->shipping_lights_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->shipping_lights_picture_path }}', 'Gambar Lampu Pelayaran')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar CCTV:</div>
                                            <div class="col-md-8">@if($lpi->cctv_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->cctv_picture_path }}', 'Gambar CCTV')">Lihat</a>@else - @endif</div>
                                        </div>

                                        <hr>
                                        <h6 class="fw-bold">Peralatan Keselamatan</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status Jaket:</div>
                                            <div class="col-md-8">{{ $lpi->jacket_status }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Jaket:</div>
                                            <div class="col-md-8">{{ $lpi->jacket_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan Jaket:</div>
                                            <div class="col-md-8">{{ $lpi->jacket_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status Bouya:</div>
                                            <div class="col-md-8">{{ $lpi->bouya_status }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Bouya:</div>
                                            <div class="col-md-8">{{ $lpi->bouya_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan Bouya:</div>
                                            <div class="col-md-8">{{ $lpi->bouya_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status Pemadam Api:</div>
                                            <div class="col-md-8">{{ $lpi->fire_extinguisher_status }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Pemadam Api:</div>
                                            <div class="col-md-8">{{ $lpi->fire_extinguisher_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan Pemadam Api:</div>
                                            <div class="col-md-8">{{ $lpi->fire_extinguisher_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status Radio Tanpa Wayar:</div>
                                            <div class="col-md-8">{{ $lpi->wireless_radio_status }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Radio Tanpa Wayar:</div>
                                            <div class="col-md-8">{{ $lpi->wireless_radio_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan Radio Tanpa Wayar:</div>
                                            <div class="col-md-8">{{ $lpi->wireless_radio_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Jaket:</div>
                                            <div class="col-md-8">@if($lpi->jacket_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->jacket_picture_path }}', 'Gambar Jaket')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Pemadam Api:</div>
                                            <div class="col-md-8">@if($lpi->fire_extinguisher_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->fire_extinguisher_picture_path }}', 'Gambar Pemadam Api')">Lihat</a>@else - @endif</div>
                                        </div>

                                        <hr>
                                        <h6 class="fw-bold">Kelengkapan Menangkap Ikan</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada Echo Sounder:</div>
                                            <div class="col-md-8">{{ $lpi->has_echo_sounder ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada Sonar:</div>
                                            <div class="col-md-8">{{ $lpi->has_sonar ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada Net Hauler:</div>
                                            <div class="col-md-8">{{ $lpi->has_net_hauler ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada Power Block:</div>
                                            <div class="col-md-8">{{ $lpi->has_power_block ? 'Ya' : 'Tidak' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Bilangan Kompartmen Ikan:</div>
                                            <div class="col-md-8">{{ $lpi->fish_compartment_quantity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Ada RSW:</div>
                                            <div class="col-md-8">{{ $lpi->has_rsw ? 'Ya' : 'Tidak' }}</div>
                                        </div>

                                        <hr>
                                        <h6 class="fw-bold">Butiran Pemeriksaan</h6>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Keadaan Vesel:</div>
                                            <div class="col-md-8">{{ $lpi->vessel_condition }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Kebersihan Vesel:</div>
                                            <div class="col-md-8">{{ $lpi->vessel_purity }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Jenis Kulit Vesel:</div>
                                            <div class="col-md-8">{{ $lpi->vessel_skin_type }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Status Kulit Vesel:</div>
                                            <div class="col-md-8">{{ $lpi->vessel_skin_status }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Tarikh Pemeriksaan:</div>
                                            <div class="col-md-8">{{ $lpi->inspection_date }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Lokasi Pemeriksaan:</div>
                                            <div class="col-md-8">{{ $lpi->inspection_location }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Borang Pemeriksaan:</div>
                                            <div class="col-md-8">@if($lpi->inspection_form_path)<a href="#" onclick="showFileModal('{{ $lpi->inspection_form_path }}', 'Borang Pemeriksaan')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Semasa Pemeriksaan:</div>
                                            <div class="col-md-8">@if($lpi->vessel_picture_during_path)<a href="#" onclick="showFileModal('{{ $lpi->vessel_picture_during_path }}', 'Gambar Semasa Pemeriksaan')">Lihat</a>@else - @endif</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-md-4 fw-bold">Gambar Pemeriksa & Pemilik:</div>
                                            <div class="col-md-8">@if($lpi->inspector_owner_picture_path)<a href="#" onclick="showFileModal('{{ $lpi->inspector_owner_picture_path }}', 'Gambar Pemeriksa & Pemilik')">Lihat</a>@else - @endif</div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning">Tiada maklumat Laporan LPI.</div>
                                    @endif
                                </div>
                            </div>
                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" data-nav-to="laporan">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" data-nav-to="status">
                                    <i class="fa fa-arrow-right"></i> Seterusnya
                                </button>
                            </div>
                        </div>
                        
                        <!-- Status Permohonan Tab -->
                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                        <h5>Status Permohonan</h5>
                            @if(isset($logs) && $logs->count())
                                @foreach($logs as $log)
                                    <div class="mb-4">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th colspan="2" class="bg-light">
                                                    {{ $log->applicationStatus->name ?? '-' }}
                                                    <span class="float-end text-muted" style="font-weight:normal;">
                                                        {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
                                                    </span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td style="width: 20%;"><strong>Status:</strong></td>
                                                <td>
                                                    @php
                                                        $status = null;
                                                        $label = null;
                                                        $value = null;
                                                        if (!is_null($log->review_flag)) {
                                                            $status = $log->review_flag;
                                                            $label = 'Semakan';
                                                            $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                        } elseif (!is_null($log->confirmation_flag)) {
                                                            $status = $log->confirmation_flag;
                                                            $label = 'Pengesahan';
                                                            $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                        } elseif (!is_null($log->support_flag)) {
                                                            $status = $log->support_flag;
                                                            $label = 'Sokongan';
                                                            $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                        } elseif (!is_null($log->decision_flag)) {
                                                            $status = $log->decision_flag;
                                                            $label = 'Keputusan';
                                                            $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                        }
                                                    @endphp
                                                    @if($label)
                                                        <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $label }}: {{ $value }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Staf:</strong></td>
                                                <td>{{ $log->creator->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Ulasan:</strong></td>
                                                <td>
                                                    <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                            @endif
                            
                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" data-nav-to="lpi">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" data-nav-to="tindakan">
                                    <i class="fa fa-arrow-right"></i> Seterusnya
                                </button>
                            </div>
                        </div>
                        
                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <form id="paymentForm" action="{{ route('mppi-vessel-application-veselzonab.payment-filling.save', $application->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <h5 class="mb-4">Terima Bayaran</h5>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="resit_no" class="form-label">Nombor Resit Bayaran <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="resit_no" name="resit_no" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="resit_pic_path" class="form-label">Resit Bayaran <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="resit_pic_path" name="resit_pic_path" accept="image/*,.pdf" required>
                                                    <label class="custom-file-label" for="resit_pic_path">Pilih Fail</label>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">Sila muat naik gambar atau PDF resit bayaran</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 table-responsive">
                                        <div class="form-group">
                                            <label class="col-form-label">Senarai Item:</label>
                                            <button type="button" class="btn btn-sm btn-primary float-right" data-bs-toggle="modal" data-bs-target="#itemModal">
                                                <i class="fa fa-plus"></i> Tambah Item
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Item Bayaran</th>
                                                    <th>Jumlah (RM)</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody id="listItem">
                                                <!-- Items will be added here dynamically -->
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="2" class="text-end">Jumlah Keseluruhan (RM):</th>
                                                    <th id="totalAmount">0.00</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                
                                <!-- Navigation Buttons -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-secondary" data-nav-to="status">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="handleSaveDraft()">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-check"></i> Hantar
                                    </button>
                                </div>
                            </form>

                            <!-- Add Item Modal -->
                            <div class="modal fade" id="itemModal" tabindex="-1" role="dialog" aria-labelledby="itemModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="itemModalLabel">Tambah Item</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="modalForm">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label>Item Bayaran <span class="text-danger">*</span></label>
                                                            <select class="form-control select2" id="selItemType" name="selItemType" style="width: 100%;" required>
                                                                <option value="">- Sila Pilih -</option>
                                                                @foreach ($paymentItems as $key => $value)
                                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="amount">Jumlah (RM) <span class="text-danger">*</span></label>
                                                            <input type="number" name="amount" class="form-control" id="amount" step=".01" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                                                <button type="button" class="btn btn-primary" id="btnAddItem">Tambah</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- File Viewer Modal -->
<div class="modal fade" id="fileViewerModal" tabindex="-1" aria-labelledby="fileViewerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="fileViewerModalLabel">Dokumen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="min-height: 70vh;">
                <div id="fileViewerContent" class="h-100">
                    <iframe id="fileViewerFrame" class="w-100 h-100" style="border: none;"></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.applicant-info-item {
    margin-bottom: 15px;
}
.info-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}
.info-value {
    color: #212529;
    margin-bottom: 0;
}
.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.form-control-static {
    padding: 0.375rem 0.75rem;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    min-height: 38px;
    display: flex;
    align-items: center;
}
.badge {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}
.select2-container--open {
    z-index: 2000 !important;
}
.select2-container {
    z-index: 2000 !important;
}
.modal {
    z-index: 1050 !important;
}
.modal-backdrop {
    z-index: 1040 !important;
}
/* Disabled tab styling */
.nav-link.disabled {
    pointer-events: none;
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
@endpush




@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /**
     * Shows a file in a modal window.
     * @param {string} filePath - The path to the file.
     * @param {string} title - The title for the modal.
     */
    function showFileModal(filePath, title) {
        console.log('showFileModal called with:', filePath, title);
        const modalElement = document.getElementById('fileViewerModal');
        const modalTitle = document.getElementById('fileViewerModalLabel');
        const fileViewerFrame = document.getElementById('fileViewerFrame');

        if (!modalElement || !modalTitle || !fileViewerFrame) {
            console.error('File viewer modal elements not found!');
            return;
        }

        modalTitle.textContent = title;
        // Ensure the path is correctly formatted for the iframe
        fileViewerFrame.src = `{{ url('storage') }}/${filePath}`.replace(/\/g, '/');
        
        const modalInstance = new bootstrap.Modal(modalElement);
        modalInstance.show();
    }

    /**
     * Safely switches between tabs.
     * @param {string} toTabId - The ID of the tab to show.
     */
    function switchTab(toTabId) {
        console.log('Switching to tab:', toTabId);
        
        // Hide all tab panes
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.remove('show', 'active');
        });
        
        // Remove active class from all tab buttons
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
            link.setAttribute('aria-selected', 'false');
        });
        
        // Show the target tab pane
        const targetPane = document.getElementById(toTabId);
        if (targetPane) {
            targetPane.classList.add('show', 'active');
        }
        
        // Activate the target tab button
        const targetTab = document.getElementById(`${toTabId}-tab`);
        if (targetTab) {
            targetTab.classList.add('active');
            targetTab.setAttribute('aria-selected', 'true');
            targetTab.classList.remove('disabled');
        }
        
        console.log('Tab switch completed');
    }

    /**
     * Handle save draft functionality
     */
    function handleSaveDraft() {
        console.log('Save draft clicked');
        // Add your save draft logic here
        alert('Fungsi simpan draf belum diimplementasi.');
    }

    document.addEventListener('DOMContentLoaded', function() {
        console.log('Initializing application script...');

        // Attach event listeners to all navigation buttons
        document.querySelectorAll('[data-nav-to]').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const targetTab = button.getAttribute('data-nav-to');
                console.log('Navigation button clicked, target:', targetTab);
                switchTab(targetTab);
            });
        });

        // Attach listeners for all 'Lihat Dokumen' buttons dynamically
        document.querySelectorAll('button[onclick^="showFileModal"], a[onclick^="showFileModal"]').forEach(element => {
            const onclickAttr = element.getAttribute('onclick');
            if (onclickAttr) {
                // Extract parameters from the inline onclick attribute
                const params = onclickAttr.match(/showFileModal\(([^)]+)\)/);
                if (params) {
                    const [path, title] = params[1].split(',').map(s => s.trim().replace(/['"]/g, ''));
                    
                    element.removeAttribute('onclick'); // Remove inline handler
                    element.addEventListener('click', (e) => {
                        e.preventDefault();
                        showFileModal(path, title);
                    });
                }
            }
        });

        // Initialize Select2 for dropdowns
        if (typeof $.fn.select2 !== 'undefined') {
            $('.select2').select2({
                dropdownParent: $('#itemModal')
            });
        }

        console.log('Application script initialized.');

        // Payment form functionality
        let itemCounter = 0;
        let totalAmount = 0;

        // Add item functionality
        document.getElementById('btnAddItem')?.addEventListener('click', function() {
            const itemType = document.getElementById('selItemType').value;
            const amount = parseFloat(document.getElementById('amount').value);
            
            if (!itemType || !amount) {
                alert('Sila isi semua medan yang diperlukan.');
                return;
            }

            const itemName = document.getElementById('selItemType').options[document.getElementById('selItemType').selectedIndex].text;
            
            // Add to table
            const tbody = document.getElementById('listItem');
            const row = tbody.insertRow();
            row.innerHTML = `
                <td>${itemName}</td>
                <td>${amount.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            `;

            // Add hidden inputs to form
            const form = document.getElementById('paymentForm');
            const itemTypeInput = document.createElement('input');
            itemTypeInput.type = 'hidden';
            itemTypeInput.name = `items[${itemCounter}][type]`;
            itemTypeInput.value = itemType;
            form.appendChild(itemTypeInput);

            const amountInput = document.createElement('input');
            amountInput.type = 'hidden';
            amountInput.name = `items[${itemCounter}][amount]`;
            amountInput.value = amount;
            form.appendChild(amountInput);

            // Update total
            totalAmount += amount;
            document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);

            // Clear modal form
            document.getElementById('modalForm').reset();
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('itemModal'));
            modal.hide();

            itemCounter++;
        });

        // Remove item functionality
        document.getElementById('listItem')?.addEventListener('click', function(e) {
            if (e.target.closest('.remove-item')) {
                const row = e.target.closest('tr');
                const amount = parseFloat(row.cells[1].textContent);
                totalAmount -= amount;
                document.getElementById('totalAmount').textContent = totalAmount.toFixed(2);
                row.remove();
            }
        });

        // File input label update
        document.getElementById('resit_pic_path')?.addEventListener('change', function() {
            const fileName = this.files[0]?.name || 'Pilih Fail';
            this.nextElementSibling.textContent = fileName;
        });
    });

</script>
@endpush

@endsection
