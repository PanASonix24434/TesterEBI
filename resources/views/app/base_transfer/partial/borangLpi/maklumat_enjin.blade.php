 <section id="maklumat-enjin" class="mb-4">
     <h5 class="fw-bold mb-0">Maklumat Enjin</h5>
     <small class="text-muted">Spesifikasi enjin, kuasa kuda, nombor siri</small>
     <hr class="mb-0 mt-2">
 </section>

 <table class="table-borderless mt-3 table border">
     <thead class="table-primary">
         <tr>
             <td style="width: 23%;">Spesifikasi</td>
             <td>Semasa Diperiksa</td>
         </tr>
     </thead>
     <tbody>
         <tr>
             <td class="table-primary"> Jenama<span class="text-danger">*</span> </td>
             <td>
                 <select name="engine_brand" class="form-select" required>
                     <option value="">Sila Pilih</option>
                     <option value="Cummins" @if (optional($lpiEngine)->engine_brand == 'Cummins') selected @endif>CUMMINS</option>
                     <option value="Nissan" @if (optional($lpiEngine)->engine_brand == 'Nissan') selected @endif>NISSAN</option>
                     <option value="Hino" @if (optional($lpiEngine)->engine_brand == 'Hino') selected @endif>HINO</option>
                     <option value="Mitsubishi" @if (optional($lpiEngine)->engine_brand == 'Mitsubishi') selected @endif>MITSUBISHI</option>
                     <option value="Weichai" @if (optional($lpiEngine)->engine_brand == 'Weichai') selected @endif>WEICHAI</option>
                     <option value="Yanmar" @if (optional($lpiEngine)->engine_brand == 'Yanmar') selected @endif>YANMAR</option>
                 </select>
             </td>
         </tr>
         <tr>
             <td class="table-primary"> Model<span class="text-danger">*</span> </td>
             <td>
                 <input type="text" name="engine_model" class="form-control" placeholder="Model" value="{{optional($lpiEngine)->engine_model}}">
             </td>
         </tr>
         <tr>
             <td class="table-primary"> Turbo<span class="text-danger">*</span> </td>
             <td>
                 <select name="engine_has_turbo" class="form-select">
                     <option value="">Sila Pilih</option>
                     <option value="1" @if (optional($lpiEngine)->engine_has_turbo == 1) selected @endif>Ada</option>
                     <option value="0" @if (optional($lpiEngine)->engine_has_turbo == 0) selected @endif>Tiada</option>
                 </select>
             </td>
         </tr>
         <tr>
             <td class="table-primary"> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
             <td>
                 <input type="number" name="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)" value="{{optional($lpiEngine)->turbo_hp}}">
             </td>
         </tr>
         <tr>
             <td class="table-primary"> No. Enjin<span class="text-danger">*</span> </td>
             <td>
                 <input type="text" name="engine_no" class="form-control" placeholder="No. Enjin" value="{{optional($lpiEngine)->engine_no}}">
             </td>
         </tr>
         <tr>
             <td class="table-primary"> Penandaan Enjin Vesel (PEV) </td>
             <td>
                 <select name="has_pev" id="has_pev" class="form-select">
                     <option value="">Sila Pilih</option>
                     <option value="1" @if (optional($lpiEngine)->has_pev == 1) selected @endif>Ada</option>
                     <option value="0" @if (optional($lpiEngine)->has_pev == 0) selected @endif>Tiada</option>
                 </select>
             </td>
         </tr>
         <tr id="pev_no_row" style="display:none;">
             <td class="table-primary"> No. PEV<span class="text-danger">*</span> </td>
             <td>
                 <input type="text" name="pev_no" id="pev_no" class="form-control" placeholder="No. PEV" value="{{ optional($lpiEngine)->pev_no }}">
             </td>
         </tr>

     </tbody>
 </table>

 <!-- Gambar Enjin -->
 <div class="mt-8">
     <h5 class="mt-5">Gambar Enjin</h5>
 </div>
 <table class="table-borderless mt-3 table border">
     <tbody>
         <tr>
            <td style="width: 23%;" class="table-primary">Gambar Enjin <span class="text-danger">*</span></td>
            @if ($lpiEngine && !empty($lpiEngine->engine_picture_path))
                @php
                    $lpifilename = pathinfo($lpiEngine->engine_picture_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_enjin.{{pathinfo($lpiEngine->engine_picture_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="engine_picture_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
         </tr>
         <tr>
            <td style="width: 23%;" class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
            @if ($lpiEngine && !empty($lpiEngine->engine_no_picture_path))
                @php
                    $lpifilename = pathinfo($lpiEngine->engine_no_picture_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_no_enjin.{{pathinfo($lpiEngine->engine_no_picture_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="engine_no_picture_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
         </tr>
         <tr>
             <td style="width: 23%;" class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
            @if ($lpiEngine && !empty($lpiEngine->pev_no_picture_path))
                @php
                    $lpifilename = pathinfo($lpiEngine->pev_no_picture_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_penanda_enjin_vesel.{{pathinfo($lpiEngine->pev_no_picture_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="pev_no_picture_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
         </tr>
         <tr>
             <td style="width: 23%;" class="table-primary">Gambar Turbo</td>
            @if ($lpiEngine && !empty($lpiEngine->turbo_picture_path))
                @php
                    $lpifilename = pathinfo($lpiEngine->turbo_picture_path, PATHINFO_BASENAME);
                @endphp
                <td>
                    <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                        gambar_turbo.{{pathinfo($lpiEngine->turbo_picture_path, PATHINFO_EXTENSION)}}
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                        onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                            }">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            @else
                <td>
                    <input type="file" name="turbo_picture_path" class="form-control" required>
                    <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                </td>
            @endif
         </tr>

     </tbody>
 </table>
 <div class="d-flex justify-content-start mb-2">
     <button type="button" id="toggle-engine-additional" class="btn btn-outline-primary btn-sm">
         <i class="fa fa-plus"></i> Enjin Tambahan
     </button>
 </div>

 {{-- Hidden by default; auto-open if old input exists --}}
 <div id="engine-additional" class="d-none" data-open="{{ optional($lpiEngine)->engine_brand_additional ? '1' : '0' }}">

     <section id="maklumat-enjin" class="mb-4">
         <h5 class="fw-bold mb-0">Maklumat Enjin (Tambahan)</h5>
         <small class="text-muted">Spesifikasi enjin, kuasa kuda, nombor siri</small>
         <hr class="mb-0 mt-2">
     </section>

     <table class="table-borderless mt-3 table border">
         <thead class="table-primary">
             <tr>
                 <td style="width:23%;">Spesifikasi</td>
                 <td>Semasa Diperiksa</td>
             </tr>
         </thead>
         <tbody>
             <tr>
                 <td class="table-primary">Jenama <span class="text-danger">*</span></td>
                 <td>
                     <select name="engine_brand_additional" class="form-select" data-required>
                         <option value="">Sila Pilih</option>
                         @foreach (['Cummins', 'Nissan', 'Hino', 'Mitsubishi', 'Weichai', 'Yanmar'] as $b)
                             <option value="{{ $b }}" @if (optional($lpiEngine)->engine_brand_additional == $b) selected @endif>{{ strtoupper($b) }}</option>
                         @endforeach
                     </select>
                 </td>
             </tr>
             <tr>
                 <td class="table-primary">Model <span class="text-danger">*</span></td>
                 <td><input type="text" name="engine_model_additional" class="form-control" value="{{ optional($lpiEngine)->engine_model_additional }}"
                         data-required></td>
             </tr>
             <tr>
                 <td class="table-primary">Turbo <span class="text-danger">*</span></td>
                 <td>
                     <select name="engine_has_turbo_additional" class="form-select" data-required>
                         <option value="">Sila Pilih</option>
                         <option value="1" @selected(optional($lpiEngine)->engine_has_turbo_additional == 1)>Ada</option>
                         <option value="0" @selected(optional($lpiEngine)->engine_has_turbo_additional == 0)>Tiada</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td class="table-primary">Kuasa Kuda (hp) <span class="text-danger">*</span></td>
                 <td><input type="number" name="turbo_hp_additional" class="form-control" value="{{ optional($lpiEngine)->turbo_hp_additional }}" data-required>
                 </td>
             </tr>
             <tr>
                 <td class="table-primary">No. Enjin <span class="text-danger">*</span></td>
                 <td><input type="text" name="engine_no_additional" class="form-control" value="{{ optional($lpiEngine)->engine_no_additional }}"
                         data-required></td>
             </tr>
             <tr>
                 <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                 <td>
                     <select name="has_pev_additional" id="has_pev_additional" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1" @selected(optional($lpiEngine)->has_pev_additional == 1)>Ada</option>
                         <option value="0" @selected(optional($lpiEngine)->has_pev_additional == 0)>Tiada</option>
                     </select>
                 </td>
             </tr>

             <tr id="pev_no_row_additional" style="display:none;">
                 <td class="table-primary">No. PEV <span class="text-danger">*</span></td>
                 <td>
                     <input type="text" name="pev_no_additional" id="pev_no_additional" class="form-control"
                         value="{{ optional($lpiEngine)->pev_no_additional }}">
                 </td>
             </tr>

         </tbody>
     </table>

     <h6 class="mt-4">Gambar Enjin (Tambahan)</h6>
     <table class="table-borderless mt-3 table border">
         <tbody>
             <tr>
                <td style="width:23%;" class="table-primary">Gambar Enjin <span class="text-danger">*</span></td>
                @if ($lpiEngine && !empty($lpiEngine->engine_picture_path_additional))
                    @php
                        $lpifilename = pathinfo($lpiEngine->engine_picture_path_additional, PATHINFO_BASENAME);
                    @endphp
                    <td>
                        <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                            gambar_enjin.{{pathinfo($lpiEngine->engine_picture_path_additional, PATHINFO_EXTENSION)}}
                        </a>
                        <button type="button" class="btn btn-danger btn-sm"
                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                    document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                                }">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                @else
                    <td>
                        <input type="file" name="engine_picture_path_additional" class="form-control" data-required>
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    </td>
                @endif
             </tr>
             <tr>
                <td class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
                @if ($lpiEngine && !empty($lpiEngine->engine_no_picture_path_additional))
                    @php
                        $lpifilename = pathinfo($lpiEngine->engine_no_picture_path_additional, PATHINFO_BASENAME);
                    @endphp
                    <td>
                        <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                            gambar_no_enjin.{{pathinfo($lpiEngine->engine_no_picture_path_additional, PATHINFO_EXTENSION)}}
                        </a>
                        <button type="button" class="btn btn-danger btn-sm"
                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                    document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                                }">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                @else
                    <td>
                        <input type="file" name="engine_no_picture_path_additional" class="form-control" data-required>
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    </td>
                @endif
             </tr>
             <tr>
                <td class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
                @if ($lpiEngine && !empty($lpiEngine->pev_no_picture_path_additional))
                    @php
                        $lpifilename = pathinfo($lpiEngine->pev_no_picture_path_additional, PATHINFO_BASENAME);
                    @endphp
                    <td>
                        <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                            gambar_no_enjin.{{pathinfo($lpiEngine->pev_no_picture_path_additional, PATHINFO_EXTENSION)}}
                        </a>
                        <button type="button" class="btn btn-danger btn-sm"
                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                    document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                                }">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                @else
                    <td>
                        <input type="file" name="pev_no_picture_path_additional" class="form-control" data-required>
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    </td>
                @endif
             </tr>
             <tr>
                <td class="table-primary">Gambar Turbo</td>
                @if ($lpiEngine && !empty($lpiEngine->turbo_picture_path_additional))
                    @php
                        $lpifilename = pathinfo($lpiEngine->turbo_picture_path_additional, PATHINFO_BASENAME);
                    @endphp
                    <td>
                        <a href="{{ route('basetransferhelper.previewLpiDocByName',['filename' => $lpifilename])}}" target="_blank">
                            gambar_no_enjin.{{pathinfo($lpiEngine->turbo_picture_path_additional, PATHINFO_EXTENSION)}}
                        </a>
                        <button type="button" class="btn btn-danger btn-sm"
                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                    document.getElementById('delete-file-form-{{ $lpifilename }}').submit();
                                }">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                @else
                    <td>
                        <input type="file" name="turbo_picture_path_additional" class="form-control" data-required>
                        <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                    </td>
                @endif
             </tr>

         </tbody>
     </table>
 </div>

 <div class="mt-8">
     <h5 class="mt-5">Generator</h5>
 </div>

 <table class="table-borderless mt-3 table border">
     <tbody>
         <tr>
             <td style="width: 25%;" class="table-primary">
                 Generator <span class="text-danger">*</span>
             </td>
             <td>
                 <select name="has_generator" id="has_generator" class="form-select" required>
                     <option value="">Sila Pilih</option>
                     <option value="1">Ada</option>
                     <option value="0">Tiada</option>
                 </select>
             </td>
         </tr>

         <!-- Add id + hidden here -->
         <tr id="gen_units_row" hidden>
             <td class="table-primary">Bilangan Generator <span class="text-danger">*</span></td>
             <td>
                 <input type="number" min="1" max="12" step="1" value="1" class="form-control" id="generator_units"
                     placeholder="cth: 2">
             </td>
         </tr>
     </tbody>
 </table>

 <!-- Container jadual dinamik -->
 <div id="generator_tables" class="d-none"></div>

 <!-- Template jadual satu unit -->
 <template id="generator-table-template">
     <div class="mb-3 rounded border p-3 shadow-sm">
         <div class="d-flex justify-content-between align-items-center mb-2">
             <h6 class="mb-0">Generator Unit <span class="gen-index"></span></h6>
             <button type="button" class="btn btn-sm btn-danger gen-remove" title="Buang unit">
                 <i class="fa fa-trash"></i>
             </button>
         </div>

         <table class="table-borderless mt-2 table border">
             <thead class="table-primary">
                 <tr>
                     <td style="width:23%;">Spesifikasi</td>
                     <td>Semasa Diperiksa</td>
                 </tr>
             </thead>
             <tbody>
                 <tr>
                     <td class="table-primary">Jenama <span class="text-danger">*</span></td>
                     <td>
                         <select name="generators[__INDEX__][engine_brand]" class="form-select gen-req">
                             <option value="">Sila Pilih</option>
                             <option value="Cummins">CUMMINS</option>
                             <option value="Nissan">NISSAN</option>
                             <option value="Hino">HINO</option>
                             <option value="Mitsubishi">MITSUBISHI</option>
                             <option value="Weichai">WEICHAI</option>
                             <option value="Yanmar">YANMAR</option>
                         </select>
                     </td>
                 </tr>

                 <tr>
                     <td class="table-primary">Model <span class="text-danger">*</span></td>
                     <td>
                         <input type="text" name="generators[__INDEX__][engine_model]" class="form-control gen-req" placeholder="Model">
                     </td>
                 </tr>

                 <tr>
                     <td class="table-primary">Turbo <span class="text-danger">*</span></td>
                     <td>
                         <select name="generators[__INDEX__][engine_has_turbo]" class="form-select gen-req">
                             <option value="">Sila Pilih</option>
                             <option value="1">Ada</option>
                             <option value="0">Tiada</option>
                         </select>
                     </td>
                 </tr>

                 <tr>
                     <td class="table-primary">Kuasa Kuda (Kwatt) <span class="text-danger">*</span></td>
                     <td>
                         <input type="number" min="1" name="generators[__INDEX__][engine_hp]" class="form-control gen-req"
                             placeholder="Kuasa Kuda (hp)">
                     </td>
                 </tr>

                 <tr>
                     <td class="table-primary">No. Enjin <span class="text-danger">*</span></td>
                     <td>
                         <input type="text" name="generators[__INDEX__][engine_no]" class="form-control gen-req" placeholder="No. Enjin">
                     </td>
                 </tr>

                 <tr>
                     <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                     <td>
                         <select name="generators[__INDEX__][has_pev]" class="form-select has-pev">
                             <option value="">Sila Pilih</option>
                             <option value="1">Ada</option>
                             <option value="0">Tiada</option>
                         </select>
                     </td>
                 </tr>

                 <tr class="pev-no-row d-none">
                     <td class="table-primary">No. PEV <span class="text-danger">*</span></td>
                     <td>
                         <input type="text" name="generators[__INDEX__][pev_no]" class="form-control pev-no-input" placeholder="No. PEV">
                     </td>
                 </tr>
             </tbody>
         </table>
     </div>
 </template>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 @push('scripts')
     <script>
         $(function() {
             console.log('jQuery loaded:', $.fn.jquery);

             /* ================= Utilities ================= */
             function togglePair($select, $row, $input) {
                 if ($select.val() === '1') {
                     $row.removeClass('d-none').show();
                     $input.attr('required', true);
                 } else {
                     $row.addClass('d-none').hide();
                     $input.removeAttr('required').val('');
                 }
             }

             function initFixedPair(selectId, rowId, inputId) {
                 const $sel = $(selectId),
                     $row = $(rowId),
                     $inp = $(inputId);
                 if ($sel.length && $row.length && $inp.length) {
                     togglePair($sel, $row, $inp); // on load
                     $sel.on('change', () => togglePair($sel, $row, $inp)); // on change
                 }
             }

             /* ================= Main + Additional Engine PEV ================= */
             initFixedPair('#has_pev', '#pev_no_row', '#pev_no');
             initFixedPair('#has_pev_additional', '#pev_no_row_additional', '#pev_no_additional');

             /* ================= Toggle Additional Engine Section ================= */
             const $btnAdd = $('#toggle-engine-additional');
             const $boxAdd = $('#engine-additional');

             function setAdditionalState(show) {
                 console.log('toggle additional ->', show);
                 $boxAdd.toggleClass('d-none', !show);
                 $boxAdd.find('input, select, textarea').prop('disabled', !show);
                 $boxAdd.find('[data-required]').prop('required', show);

                 if (show) {
                     // re-evaluate PEV row inside additional
                     const $sel = $('#has_pev_additional');
                     const $row = $('#pev_no_row_additional');
                     const $inp = $('#pev_no_additional');
                     if ($sel.length && $row.length && $inp.length) togglePair($sel, $row, $inp);
                 } else {
                     $('#pev_no_row_additional').addClass('d-none').hide();
                     $('#pev_no_additional').removeAttr('required').val('');
                 }
             }

             // init from old() value
             setAdditionalState(String($boxAdd.data('open')) === '1');
             // button click
             $btnAdd.on('click', function() {
                 setAdditionalState($boxAdd.hasClass('d-none'));
             });

             /* ================= Generators ================= */
             const $hasGenSel = $('#has_generator');
             const $unitsRow = $('#gen_units_row');
             const $unitsInp = $('#generator_units');
             const $wrap = $('#generator_tables');
             const $tmpl = $('#generator-table-template');

             const hasGenerator = () => $hasGenSel.val() === '1';

             function toggleGeneratorSection() {
                 const on = hasGenerator();
                 $unitsRow.prop('hidden', !on);
                 if ($unitsInp.length) $unitsInp.prop('required', on);

                 $wrap.toggleClass('d-none', !on);
                 $wrap.find('.gen-req').prop('required', on);

                 if (!on) {
                     $wrap.empty();
                 } else if (!$wrap.children().length) {
                     adjustUnitCount(parseInt($unitsInp.val() || '1', 10));
                 }
             }

             function createUnitCard(index) {
                 const $node = $($tmpl.html());
                 $node.attr('data-gen-index', index);
                 $node.find('.gen-index').text(index + 1);

                 // Fix name attributes
                 $node.find('input, select, textarea').each(function() {
                     const $el = $(this);
                     const name = $el.attr('name');
                     if (name) $el.attr('name', name.replace('__INDEX__', index));
                 });

                 // PEV toggle inside generator unit
                 const $pevSelect = $node.find('.has-pev');
                 const $pevRow = $node.find('.pev-no-row');
                 const $pevInput = $node.find('.pev-no-input');

                 function toggleGenPev() {
                     togglePair($pevSelect, $pevRow, $pevInput);
                 }
                 toggleGenPev();
                 $pevSelect.on('change', toggleGenPev);

                 // Remove unit
                 $node.find('.gen-remove').on('click', function() {
                     $node.remove();
                     renumber();
                     if ($unitsInp.length) {
                         $unitsInp.val($wrap.find('[data-gen-index]').length || 1);
                     }
                 });

                 return $node;
             }

             function adjustUnitCount(target) {
                 if (!hasGenerator()) return;
                 target = parseInt(target, 10);
                 if (isNaN(target) || target < 1) target = 1;
                 if (target > 12) target = 12;

                 const current = $wrap.find('[data-gen-index]').length;

                 // add
                 for (let i = current; i < target; i++) {
                     $wrap.append(createUnitCard(i));
                 }
                 // remove
                 for (let i = current - 1; i >= target; i--) {
                     $wrap.find('[data-gen-index="' + i + '"]').remove();
                 }

                 renumber();
                 if (hasGenerator()) $wrap.find('.gen-req').prop('required', true);
             }

             function renumber() {
                 $wrap.find('[data-gen-index]').each(function(newIdx) {
                     const $card = $(this);
                     $card.attr('data-gen-index', newIdx);
                     $card.find('.gen-index').text(newIdx + 1);

                     $card.find('input, select, textarea').each(function() {
                         const $el = $(this);
                         const name = $el.attr('name');
                         if (name) {
                             $el.attr('name', name.replace(/generators\[\d+\]/, 'generators[' + newIdx + ']'));
                         }
                     });
                 });
             }

             // events
             $hasGenSel.on('change', toggleGeneratorSection);
             $unitsInp.on('input', function() {
                 adjustUnitCount($(this).val());
             });

             // init
             toggleGeneratorSection();
         });
     </script>
 @endpush
