@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .full-width-card {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .full-width-container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        .appeal-form {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
        }
        .action-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
    </style>
@endpush

@section('content')
<form id="appeal-form" method="POST" action="{{ route('skl.submit-appeal', $application->application_id) }}" enctype="multipart/form-data">
    @csrf
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid full-width-container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Page header -->
                        <div class="mb-4">
                            <h3 class="text-primary">Rayuan Permohonan</h3>
                            <p class="text-muted">Sila lengkapkan maklumat rayuan di bawah untuk permohonan ID: {{ $application->application_id }}</p>
                        </div>
                    </div>
                </div>

                <!-- Appeal Form -->
                <div class="row">
                    <div class="col-12">
                        <div class="card full-width-card">
                            <div class="card-body appeal-form">
                                
                                <!-- Appeal Justification -->
                                <div class="mb-4">
                                    <label for="appeal_justification" class="form-label">Sebab/Justifikasi Rayuan *</label>
                                    <textarea class="form-control" id="appeal_justification" name="appeal_justification" rows="6" 
                                              placeholder="Sila nyatakan sebab dan justifikasi rayuan anda..." required></textarea>
                                    <small class="form-text text-muted">Sila berikan penjelasan yang terperinci mengenai sebab rayuan anda.</small>
                                </div>

                                <!-- Supporting Documents -->
                                <div class="mb-4">
                                    <label for="supporting_documents" class="form-label">Dokumen Sokongan:</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="supporting_documents" name="supporting_documents[]" 
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" multiple>
                                        <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('supporting_documents').click()">
                                            Browse
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        Format yang diterima: PDF, DOC, DOCX, JPG, PNG. Saiz maksimum: 5MB setiap fail.
                                    </small>
                                </div>

                                <!-- Action Buttons -->
                                <div class="action-buttons">
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-secondary" onclick="goBack()">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="saveDraft()">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane"></i> Hantar
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Go back to previous page
    function goBack() {
        if (confirm('Adakah anda pasti ingin kembali? Data yang tidak disimpan akan hilang.')) {
            window.history.back();
        }
    }

    // Save as draft (placeholder function)
    function saveDraft() {
        alert('Draf rayuan telah disimpan.');
    }

    // Form validation before submission
    document.getElementById('appeal-form').addEventListener('submit', function(e) {
        const justification = document.getElementById('appeal_justification').value.trim();
        
        if (justification.length < 50) {
            e.preventDefault();
            alert('Sila berikan justifikasi rayuan yang lebih terperinci (minimum 50 aksara).');
            return false;
        }
        
        if (confirm('Adakah anda pasti ingin menghantar rayuan ini? Rayuan akan dikaji semula oleh pihak berwajib.')) {
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghantar...';
            submitBtn.disabled = true;
            return true;
        } else {
            e.preventDefault();
            return false;
        }
    });

    // File upload preview
    document.getElementById('supporting_documents').addEventListener('change', function(e) {
        const files = e.target.files;
        if (files.length > 0) {
            let fileNames = [];
            for (let i = 0; i < files.length && i < 3; i++) {
                fileNames.push(files[i].name);
            }
            if (files.length > 3) {
                fileNames.push(`dan ${files.length - 3} fail lagi...`);
            }
            
            // Create or update file preview
            let preview = document.getElementById('file-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.id = 'file-preview';
                preview.className = 'mt-2 text-muted small';
                this.parentNode.insertAdjacentElement('afterend', preview);
            }
            preview.innerHTML = '<i class="fas fa-paperclip"></i> ' + fileNames.join(', ');
        }
    });
</script>
@endpush