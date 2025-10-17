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
                    <div class="col-md-8">
                        <h3 class="mb-2">Permohonan Penggantian Lesen Hilang/Musnah</h3>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" action="{{ $replacement ? route('licenseReplacement.update', $replacement->id) : route('licenseReplacement.mohon') }}">
                            @csrf
                            @if($replacement)
                                @method('PUT')
                            @endif
                            <input type="hidden" name="tab" value="hilang">
                            
                            <div class="form-group mb-3">
                                <label>Dokumen asas yg perlu dimuat naik adalah seperti berikut:</label>
                                <ul>
                                    <li>Laporan Polis</li>
                                    <li>Akuan Sumpah</li>
                                    <li>Lain-Lain Dokumen</li>
                                </ul>
                                @if(isset($replacement) && $replacement->documents->count() > 0)
                                    <div class="mb-3">
                                        <strong>Dokumen yang telah dimuat naik:</strong>
                                        @foreach($replacement->documents as $document)
                                            <div class="d-flex align-items-center justify-content-between mb-2 p-2 border rounded" id="document-{{ $document->id }}">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge badge-info me-2">
                                                        @if($document->document_type === 'laporan_polis')
                                                            Laporan Polis
                                                        @elseif($document->document_type === 'lain_lain_dokumen')
                                                            Lain-Lain Dokumen
                                                        @elseif($document->document_type === 'akuan_sumpah')
                                                            Akuan Sumpah
                                                        @else
                                                            {{ ucfirst(str_replace('_', ' ', $document->document_type)) }}
                                                        @endif
                                                    </span>
                                                    <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="text-decoration-none">
                                                        {{ $document->original_filename }}
                                                    </a>
                                                </div>
                                                @if((!isset($replacement) || $replacement->status === 'pemohon_draft') && !session('viewOnly'))
                                                    <button type="button" class="btn btn-danger btn-sm delete-document" data-document-id="{{ $document->id }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            
                            @if((!isset($replacement) || $replacement->status === 'pemohon_draft') && !session('viewOnly'))
                                <div class="form-group mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="mb-0">Muat Naik Dokumen:</label>
                                        <button type="button" class="btn btn-success btn-sm" id="add-document">
                                            <i class="fa fa-plus"></i> Tambah Dokumen
                                        </button>
                                    </div>
                                    <div id="document-container">
                                        <div class="document-upload-item mb-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select class="form-control" name="document_types[]">
                                                        <option value="">-- Pilih Jenis Dokumen --</option>
                                                        <option value="laporan_polis">Laporan Polis</option>
                                                        <option value="lain_lain_dokumen">Lain-Lain Dokumen</option>
                                                        <option value="akuan_sumpah">Akuan Sumpah</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" >
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger btn-sm remove-document" style="display: none;">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted d-block mt-2">
                                        Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB setiap fail.
                                    </small>
                                </div>
                            @endif
                            
                            <div class="form-group mb-3 mt-4">
                                <label for="ulasan">Ulasan:</label>
                                <textarea class="form-control" id="ulasan" name="ulasan" rows="3" placeholder="Masukkan ulasan" {{ ((!isset($replacement) || $replacement->status === 'pemohon_draft') && !session('viewOnly')) ? '' : 'readonly' }}>{{ old('ulasan', $replacement->remarks ?? '') }}</textarea>
                            </div>
                            
                            <div class="form-group d-flex justify-content-end">
                                <a href="#" onclick="window.history.back();" class="btn btn-secondary me-2">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
                                @if((!isset($replacement) || $replacement->status === 'pemohon_draft') && !session('viewOnly'))
                                    <button type="submit" name="action" value="simpan" class="btn btn-primary me-2"
                                        onclick="return confirm('Simpan Dokumen ?')">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="submit" name="action" value="hantar" class="btn btn-success"
                                        onclick="return confirm('Hantar Dokumen ?')">
                                        <i class="fa fa-paper-plane"></i> Hantar
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script type="text/javascript">

        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        $(document).ready(function () {
            $('.custom-file-input').on('change', function (e) {
                var fileName = e.target.files[0]?.name;
                $(this).next('.custom-file-label').text(fileName);
            });

            // Add document field
            $('#add-document').click(function() {
                var newDocumentItem = `
                    <div class="document-upload-item mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <select class="form-control" name="document_types[]">
                                    <option value="">-- Pilih Jenis Dokumen --</option>
                                    <option value="laporan_polis">Laporan Polis</option>
                                    <option value="lain_lain_dokumen">Lain-Lain Dokumen</option>
                                    <option value="akuan_sumpah">Akuan Sumpah</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="file" class="form-control" name="documents[]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" >
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger btn-sm remove-document">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                $('#document-container').append(newDocumentItem);
                updateRemoveButtons();
            });

            // Remove document field
            $(document).on('click', '.remove-document', function() {
                $(this).closest('.document-upload-item').remove();
                updateRemoveButtons();
            });

            // Update remove button visibility
            function updateRemoveButtons() {
                var documentItems = $('.document-upload-item');
                if (documentItems.length === 1) {
                    $('.remove-document').hide();
                } else {
                    $('.remove-document').show();
                }
            }

            // Initial call to set proper button visibility
            updateRemoveButtons();

            // Delete existing document
            $(document).on('click', '.delete-document', function() {
                var documentId = $(this).data('document-id');
                var documentElement = $('#document-' + documentId);
                
                if (confirm('Adakah anda pasti untuk memadam dokumen ini?')) {
                    $.ajax({
                        url: '{{ route("licenseReplacement.deleteDocument", ":id") }}'.replace(':id', documentId),
                        type: 'DELETE',
                        data: {
                            '_token': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                documentElement.fadeOut(300, function() {
                                    $(this).remove();
                                });
                                alert('Dokumen berjaya dipadam.');
                            } else {
                                alert('Ralat: ' + response.message);
                            }
                        },
                        error: function(xhr) {
                            alert('Terdapat ralat semasa memadam dokumen. Sila cuba lagi.');
                        }
                    });
                }
            });
        });

</script>   
@endpush