@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .container-timeline {
        max-height: 400px;
        overflow-y: auto;
    }

    .timeline-point {
        position: absolute;
        left: 0;
        width: 18px;
        height: 18px;
        border-radius: 50%;
    }

    .timeline-date {
        position: absolute;
        left: 30px;
        top: 0px;
        font-weight: bold;
        color: #333;
        z-index: 1;
    }

    .timeline-card {
        margin-left: 20px;
        margin-top: 20px;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <div class="mb-5">
                        <h3 class="mb-0"></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">FA</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pembukaan Kawasan Pensampelan</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card mb-10">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0 text-white">Pembukaan Kawasan Benih Kerang Semulajadi / Kerang Dewasa Semulajadi</h4>
                        </div>
                        <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                            <br>
                            <div class="tab-pane fade show active" id="pills-javascript-behavior-design" role="tabpanel">
                                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="project-tab" data-bs-toggle="tab" href="#project" role="tab">Kawasan Pensampelan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="laporan-tab" data-bs-toggle="tab" href="#laporansampel" role="tab">Laporan Pensampelan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="notis-tab" data-bs-toggle="tab" href="#notis" role="tab">Notis</a>
                                    </li>
                                </ul>

                                <div class="tab-content p-4" id="myTabContent">
                                    @include('app.fa.tab.kawasanprojek', [
                                        'active' => true,
                                        "nexttab" => "nextTab('laporan-tab','kawasanprojekform')"
                                    ])
                                    @include('app.fa.tab.laporansampel', [
                                        "nexttab" => "'notis-tab','laporansampelform'"
                                    ])
                                    @include('app.fa.tab.notis', [
                                        'save' => '<button type="button" class="btn btn-success btn-sm" onclick="submitform(\'notisform\')"><i class="fas fa-save"></i> Simpan</button>',
                                        'savesubmit' => '<button type="button" class="btn btn-primary btn-sm" onclick="submitform(\'notisform\',\'submit\')"><i class="fas fa-save"></i> Simpan & Hantar</button>'
                                    ])
                                </div>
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
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>

<script>
    $('.datepicker').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true
    });

    function showAlert(type, message, title = "", callback = null) {
        Swal.fire({
            icon: type,
            title: title || (type === "warning" ? "Are you sure?" : ""),
            html: message
        }).then((result) => {
            if (callback && result.isConfirmed) callback();
        });
    }

    function nextTab(tabId, formid, actionType = 'save') {
        Swal.fire({
            title: 'Adakah anda pasti?',
            text: 'Maklumat akan disimpan sebelum meneruskan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Simpan & Teruskan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                submitform(formid, actionType, function(response) {
                    const tab = document.getElementById(tabId);
                    if (tab) new bootstrap.Tab(tab).show();
                });
            }
        });
    }

    var formuuid = "{{ $form?->id }}";

    function submitform(formid, actionType = "save", onSuccess = null) {
        const formElement = document.getElementById(formid);
        if (!formElement) {
            showAlert("error", "Borang tidak dijumpai: " + formid, "Ralat");
            return;
        }

        if (onSuccess === null && actionType === "submit") {
            Swal.fire({
                title: "Sahkan Penghantaran",
                text: "Adakah anda pasti ingin menghantar borang ini?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya, Hantar",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    doSubmit(actionType, onSuccess, formid);
                }
            });
        } else {
            doSubmit(actionType, onSuccess, formid);
        }
    }

    function doSubmit(actionType, onSuccess, formid) {
        const formElement = document.getElementById(formid);
        let formData = new FormData(formElement);
        formData.append('formid', formid);
        formData.append('formuuid', formuuid);
        formData.append('action_type', actionType);

        $.ajax({
            url: "{{ route('fa.samplearea.open') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                showAlert("success", "Borang berjaya dihantar!", "Berjaya", response.finished ? completed : null);
                formuuid = response.id;
                if (typeof onSuccess === "function") onSuccess(response);
            },
            error: function(xhr) {
                let messages = [];

                try {
                    let res = JSON.parse(xhr.responseText);

                    if (res.errors) {
                        for (let key in res.errors) {
                            if (res.errors.hasOwnProperty(key)) {
                                messages = messages.concat(res.errors[key]);
                            }
                        }
                    } else if (res.message) {
                        messages.push(res.message);
                    } else if (res.error) {
                        messages.push(res.error);
                    } else {
                        messages.push("Ralat tidak dikenalpasti. Sila hubungi pentadbir sistem.");
                    }
                } catch (e) {
                    messages.push("Ralat berlaku semasa menghantar borang. Respon pelayan tidak sah.");
                }

                const uniqueMessages = [...new Set(messages)];
                const messageString = uniqueMessages.join('<br>');

                showAlert("error", messageString, "Ralat Penghantaran");
            }
        });
    }

    function completed() {
        Swal.fire({
            title: "Info",
            text: "Permohonan Telah Selesai Dihantar.",
            icon: "info",
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then(() => {
            window.location.href = "{{ route('fa.samplearea.list') }}";
        });
    }

    @if($completed)
        completed();
    @endif

    // Turf Area Auto Calculate
    document.addEventListener("DOMContentLoaded", function () {
        const inputs = document.querySelectorAll(".coordinate-input");
        const totalPoints = 4;

        function getCoordinates() {
            const coords = [];
            for (let i = 0; i < totalPoints; i++) {
                const lat = parseFloat(document.getElementById(`latitud_${i}`).value);
                const lng = parseFloat(document.getElementById(`longitud_${i}`).value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    coords.push([lng, lat]); // [lng, lat]
                }
            }
            return coords.length === totalPoints ? coords : null;
        }

        function calculateArea(coords) {
            coords.push(coords[0]); // close polygon
            const polygon = turf.polygon([coords]);
            const area = turf.area(polygon);
            const hectares = area / 10000;
            document.getElementById("keluasan").value = hectares.toFixed(4);
        }

        inputs.forEach(input => {
            input.addEventListener("input", () => {
                const coords = getCoordinates();
                if (coords) calculateArea(coords);
            });
        });
    });
</script>
@endpush
