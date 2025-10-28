@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-2">Key In Serahan SSD</h2>
                    <div style="background:#fff; border:1px solid #e3e6f0; box-shadow:0 2px 8px rgba(0,0,0,0.03); border-radius:8px; padding:0 0 24px 0;">
                        <div class="fw-bold" style="background:#1890ff;color:white;padding:12px 16px;font-size:18px;border-top:3px solid #1890ff;border-radius:8px 8px 0 0;">
                            <i class="fas fa-keyboard"></i> Key In Serahan SSD
                        </div>
                        
                        <div style="padding:16px;">
                            <div class="alert alert-info" style="margin-bottom:20px;">
                                <h5><i class="icon fas fa-info"></i> Maklumat</h5>
                                Key-in maklumat stok SSD yang diserahkan.
                            </div>

                            <form id="keyInSerahanForm" method="POST" action="">
                                @csrf
                                
                                <div class="card mb-3" style="border:1px solid #e3e6f0;">
                                    <div class="card-header" style="background-color:#f8f9fa; border-bottom:1px solid #e3e6f0;">
                                        <span class="fw-bold">Maklumat Serahan</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="tarikh_serahan" class="form-label">
                                                    Tarikh Serahan <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" class="form-control" id="tarikh_serahan" name="tarikh_serahan" required value="{{ date('Y-m-d') }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="bilangan_stok" class="form-label">
                                                    Bilangan Stok SSD <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control" id="bilangan_stok" name="bilangan_stok" required min="1" placeholder="Masukkan bilangan stok">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

