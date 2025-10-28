@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-2">Pengesahan Pelupusan SSD</h2>
                    <div style="background:#fff; border:1px solid #e3e6f0; box-shadow:0 2px 8px rgba(0,0,0,0.03); border-radius:8px; padding:0 0 24px 0;">
                        <div class="fw-bold" style="background:#1890ff;color:white;padding:12px 16px;font-size:18px;border-top:3px solid #1890ff;border-radius:8px 8px 0 0;">
                            <i class="fas fa-check-double"></i> Pengesahan Pelupusan SSD
                        </div>
                        
                        <div style="padding:16px;">
                            <div class="alert alert-info" style="margin-bottom:20px;">
                                <h5><i class="icon fas fa-info"></i> Maklumat</h5>
                                Sila semak dan sahkan senarai pelupusan SSD yang diterima dari KCSPT(N).
                            </div>

                            <div class="card mb-3" style="border:1px solid #e3e6f0;">
                                <div class="card-header" style="background-color:#f8f9fa; border-bottom:1px solid #e3e6f0;">
                                    <span class="fw-bold">Senarai Pelupusan untuk Pengesahan</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Tiada senarai pelupusan untuk disahkan pada masa ini.</p>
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

