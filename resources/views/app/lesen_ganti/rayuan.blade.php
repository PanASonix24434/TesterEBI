@extends('layouts.app')

@push('styles')
<style type="text/css">
</style>
@endpush

@section('content')

<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <h3 class="mb-2">Permohonan Penggantian Lesen/Geran</h3>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header bg-primary">
                    <h5 class="card-title mb-0">Permohonan Rayuan</h5>
                </div>

                <div class="card-body">
                    <form 
                        method="POST" 
                        @if(empty($disabled)) action="{{ route('licenseReplacement.hantarRayuan', ['id' => $replacement->id]) }}" @endif
                        enctype="multipart/form-data" 
                        id="upload-form"
                    >
                        @csrf
                        
                        <!-- Ulasan / Keterangan Sokongan -->
                        <div class="mb-3">
                            <label for="ulasan" class="form-label">
                                Ulasan atau Keterangan Sokongan <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                id="ulasan" 
                                name="ulasan" 
                                class="form-control" 
                                rows="4" 
                                required 
                                {{ !empty($disabled) ? 'disabled' : '' }}
                            >{{ old('remarks', $replacement->latestAppeal->remarks ?? '') }}</textarea>
                        </div>

                        <!-- Upload Dokumen Sokongan -->
                        <div class="mb-3">
                            <label for="dokumen_sokongan" class="form-label">
                                Upload Dokumen Sokongan (maksimum 3 fail)
                            </label>

                            <div id="hidden-inputs"></div>
                            
                            <input 
                                type="file" 
                                id="dokumen_sokongan" 
                                name="dokumen_sokongan[]" 
                                multiple 
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" 
                                class="form-control" 
                                {{ !empty($disabled) ? 'disabled' : '' }}
                            >
                            
                            <small class="form-text text-muted d-block mt-2">
                                Sila muat naik maksimum 3 fail.<br>
                                Format dibenarkan: PDF, JPG, JPEG, PNG, DOC, DOCX.<br>
                                Saiz maksimum: 5MB setiap fail.
                            </small>

                            <ul class="list-group mt-2" id="fileList">
                            @if(!empty($disabled))
                                {{-- VIEW MODE --}}
                                @if($replacement->latestAppeal && $replacement->latestAppeal->documents->count() > 0)
                                    @foreach($replacement->latestAppeal->documents as $doc)
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-column flex-md-row">
                                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                                @php
                                                    $ext = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION));
                                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                                                @endphp

                                                @if($isImage)
                                                    <img src="{{ asset('storage/' . $doc->file_path) }}" 
                                                        alt="{{ $doc->file_name }}" 
                                                        style="height:50px; width:auto; border-radius:5px;">
                                                @else
                                                    <i class="bi bi-file-earmark-text fs-4 me-2"></i>
                                                @endif

                                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank">
                                                    {{ $doc->file_name ?? basename($doc->file_path) }}
                                                </a>

                                                @if(!empty($doc->file_size))
                                                    <small class="text-muted ms-2">({{ number_format($doc->file_size / 1024 / 1024, 2) }} MB)</small>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="list-group-item">Tiada fail dimuat naik.</li>
                                @endif
                            @else
                                {{-- CREATE MODE --}}
                                <li class="list-group-item">Tiada fail dipilih.</li>
                            @endif
                        </ul>

                        </div>

                        <!-- Submit Button - Only show if create mode -->
                        @empty($disabled)
                            <button type="submit" class="btn btn-primary">Hantar</button>
                        @endempty
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@if(empty($disabled))
<script type="text/javascript">
    $(document).ready(function() {
        let filesArray = [];
        let fileCounter = 0;

        $('#dokumen_sokongan').on('change', function(e) {
            let newFiles = Array.from(e.target.files);
            let remainingSlots = 3 - filesArray.length;
            let filesToAdd = newFiles.slice(0, remainingSlots);
            
            if (newFiles.length > remainingSlots) {
                alert(`Hanya boleh memuat naik maksimum 3 fail. ${remainingSlots} fail telah ditambah.`);
            }
            
            filesToAdd.forEach(file => {
                filesArray.push({ file: file, id: fileCounter++ });
            });

            updateFileList();
            $(this).val('');
        });

        $('#fileList').on('click', '.remove-file', function() {
            let fileId = parseInt($(this).data('file-id'));
            filesArray = filesArray.filter(item => item.id !== fileId);
            updateFileList();
        });

        function updateFileList() {
            $('#fileList').empty();
            $('#hidden-inputs').empty();

            if (filesArray.length === 0) {
                $('#fileList').append('<li class="list-group-item">Tiada fail dipilih.</li>');
                return;
            }

            filesArray.forEach((fileItem) => {
                let file = fileItem.file;
                let fileId = fileItem.id;

                let hiddenInput = $('<input>')
                    .attr('type', 'file')
                    .attr('name', 'dokumen_sokongan[]')
                    .addClass('d-none')
                    .attr('id', 'hidden-file-' + fileId);
                
                let dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                hiddenInput[0].files = dataTransfer.files;
                $('#hidden-inputs').append(hiddenInput);

                let listItem = $('<li>').addClass('list-group-item d-flex justify-content-between align-items-center flex-column flex-md-row');
                let previewContainer = $('<div>').addClass('d-flex align-items-center gap-3 flex-grow-1');

                if (file.type.startsWith('image/')) {
                    let img = $('<img>').css({height: '50px', width: 'auto', 'border-radius': '5px'}).attr('alt', file.name);
                    let reader = new FileReader();
                    reader.onload = function(e) { img.attr('src', e.target.result); };
                    reader.readAsDataURL(file);

                    previewContainer.append(img).append($('<span>').text(file.name));
                } else {
                    previewContainer.append($('<i class="bi bi-file-earmark-text fs-4 me-2"></i>')).append($('<span>').text(file.name));
                }

                let fileSize = (file.size / 1024 / 1024).toFixed(2);
                previewContainer.append($('<small class="text-muted ms-2">').text(`(${fileSize} MB)`));

                let removeBtn = $('<button type="button" class="btn btn-sm btn-danger remove-file">&times;</button>').attr('data-file-id', fileId);

                listItem.append(previewContainer).append(removeBtn);
                $('#fileList').append(listItem);
            });
        }

        $('#upload-form').on('submit', function(e) {
            let oversizedFiles = filesArray.filter(item => item.file.size > 5 * 1024 * 1024);
            if (oversizedFiles.length > 0) {
                e.preventDefault();
                alert('Beberapa fail melebihi saiz maksimum 5MB. Sila pilih fail yang lebih kecil.');
                return false;
            }
            return true;
        });

        updateFileList();
    });
</script>
@endif
@endpush
