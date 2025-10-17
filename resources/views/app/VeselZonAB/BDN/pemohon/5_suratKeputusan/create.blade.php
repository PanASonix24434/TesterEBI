@extends('layouts.app')

@push('styles')
<style type="text/css">
    .header-approval {
        background: #058ffc;
        color: #fff;
        border-radius: 8px 8px 0 0;
        padding: 2rem 0 1rem 0;
        text-align: center;
        font-size: 2rem;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .approval-content {
        background: #fff;
        border-radius: 0 0 8px 8px;
        text-align: center;
        padding: 2.5rem 1rem 0.5rem 1rem;
        min-height: 250px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        margin-bottom: 0;
    }

    .approval-content h3 {
        font-weight: 600;
        letter-spacing: 1px;
        font-size: 2rem;
    }

    .approval-content .desc {
        margin-top: 10px;
        font-size: 1.2rem;
    }

    .table-footer {
        background: #f8f9fa;
        padding: 1.5rem 1rem;
        border-radius: 0 0 8px 8px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .btn-custom-success {
        background-color: #23b263;
        color: #fff;
        border: none;
        padding: .5rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 500;
        border-radius: 6px;
        transition: background 0.2s;
    }
    .btn-custom-success:hover {
        background-color: #179b53;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="card shadow-sm">
                        <div class="header-approval">
                            Surat Kelulusan Pendaftaran
                        </div>
                        <div class="approval-content">
                            <h3>MAKLUMAN</h3>
                            <p class="desc">
                                Sila log masuk ke portal e-Lesen bagi paparan<br>
                                <b>Surat Kelulusan Pendaftaran</b>
                            </p>
                        </div>
                        <div class="table-footer">
                            <a href="{{ route('vessel-application-veselzonab-bic.acceptance-letter.submit', $applications->id ?? '') }}" class="btn btn-custom-success">
                                Selesai
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Any custom JS if needed
</script>
@endpush
