 <section id="maklumat-enjin" class="mb-4">
     <h5 class="fw-bold mb-0">Maklumat Enjin</h5>
     <small class="text-muted">Spesifikasi enjin, kuasa kuda, nombor siri</small>
     <hr class="mb-0 mt-2">
 </section>

 <h5 class="fw-bold mb-0">Enjin Utama</h5>
 <small class="text-muted">Spesifikasi enjin</small>

 <table class="table-bordered mt-3 table">
     <thead class="table-primary">
         <tr>
             <td style="width: 23%;">Spesifikasi</td>
             <td>Semasa Diperiksa</td>
         </tr>
     </thead>
     <tbody>
         <tr>
             <td> Jenama<span class="text-danger">*</span> </td>
             <td>
                 <select name="engine_brand" class="form-select" required>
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
             <td> Model<span class="text-danger">*</span> </td>
             <td>
                 <input type="text" name="engine_model" class="form-control" placeholder="Model">
             </td>
         </tr>
         <tr>
             <td> Turbo<span class="text-danger">*</span> </td>
             <td>
                 <select name="engine_has_turbo" class="form-select">
                     <option value="">Sila Pilih</option>
                     <option value="1">Ada</option>
                     <option value="0">Tiada</option>
                 </select>
             </td>
         </tr>
         <tr>
             <td> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
             <td>
                 <input type="number" name="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)">
             </td>
         </tr>
         <tr>
             <td> No. Enjin<span class="text-danger">*</span> </td>
             <td>
                 <input type="text" name="engine_no" class="form-control" placeholder="No. Enjin">
             </td>
         </tr>
         <tr>
             <td> Penandaan Enjin Vesel (PEV) </td>
             <td>
                 <select name="has_pev" class="form-select">
                     <option value="">Sila Pilih</option>
                     <option value="1">Ada</option>
                     <option value="0">Tiada</option>
                 </select>
             </td>
         </tr>
         <tr>
             <td> No. PEV<span class="text-danger">*</span> </td>
             <td>
                 <input type="text" name="pev_no" class="form-control" placeholder="No. PEV">
             </td>
         </tr>
     </tbody>
 </table>
 <!-- Gambar Enjin -->
 <small class="text-muted">Gambar Enjin</small>

 <table class="table-bordered mt-3 table">
     <tbody>
         <tr>
             <td style="width: 23%;">Gambar Enjin <span class="text-danger">*</span></td>
             <td>
                 <input type="file" name="engine_picture_path" class="form-control" required>
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
             </td>
         </tr>
         <tr>
             <td style="width: 23%;">Gambar No. Enjin <span class="text-danger">*</span></td>
             <td>
                 <input type="file" name="engine_no_picture_path" class="form-control" required>
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
             </td>
         </tr>
         <tr>
             <td style="width: 23%;">Gambar Penanda Enjin Vesel (PEV)</td>
             <td>
                 <input type="file" name="pev_no_picture_comment" class="form-control">
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
             </td>
         </tr>
         <tr>
             <td style="width: 23%;">Gambar Turbo</td>
             <td>
                 <input type="file" name="turbo_picture_path" class="form-control">
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>

             </td>
         </tr>
         <tr>
             <td style="width: 23%;">Gambar Generator</td>
             <td>
                 <input type="file" name="generator_picture_path" class="form-control">
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
             </td>
         </tr>
     </tbody>
 </table>

 <!-- Toggle -->
 <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#additionalEngineWrap" aria-expanded="false"
     aria-controls="additionalEngineWrap">
     <i class="fa fa-plus"></i> Enjin Tambahan
 </button>

 <!-- Collapsible: Additional Engine Attachments -->
 <div class="collapse mt-3" id="additionalEngineWrap">

     <hr>

     <h5 class="fw-bold mb-0">Enjin Tambahan</h5>
     <small class="text-muted">Butiran enjin tambahan</small>

     <table class="table-bordered mt-3 table">
         <thead class="table-primary">
             <tr>
                 <td style="width: 23%;">Spesifikasi</td>
                 <td>Semasa Diperiksa</td>
             </tr>
         </thead>
         <tbody>
             <tr>
                 <td> Jenama<span class="text-danger">*</span> </td>
                 <td>
                     <select name="engine_brand" class="form-select" required>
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
                 <td> Model<span class="text-danger">*</span> </td>
                 <td>
                     <input type="text" name="engine_model" class="form-control" placeholder="Model">
                 </td>
             </tr>
             <tr>
                 <td> Turbo<span class="text-danger">*</span> </td>
                 <td>
                     <select name="engine_has_turbo" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Ada</option>
                         <option value="0">Tiada</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
                 <td>
                     <input type="number" name="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)">
                 </td>
             </tr>
             <tr>
                 <td> No. Enjin<span class="text-danger">*</span> </td>
                 <td>
                     <input type="text" name="engine_no" class="form-control" placeholder="No. Enjin">
                 </td>
             </tr>
             <tr>
                 <td> Penandaan Enjin Vesel (PEV) </td>
                 <td>
                     <select name="has_pev" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Ada</option>
                         <option value="0">Tiada</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td> No. PEV<span class="text-danger">*</span> </td>
                 <td>
                     <input type="text" name="pev_no" class="form-control" placeholder="No. PEV">
                 </td>
             </tr>
         </tbody>
     </table>

     <small class="text-muted">Gambar Enjin Tambahan</small>


     <table class="table-bordered mt-3 table">
         <tbody>
             <tr>
                 <td style="width:23%;">Gambar Enjin (Tambahan) <span class="text-danger">*</span></td>
                 <td>
                     <input type="file" name="engine_picture_path_additional" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                         data-required-when-open="1">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                 </td>
             </tr>

             <tr>
                 <td>Gambar No. Enjin (Tambahan) <span class="text-danger">*</span></td>
                 <td>
                     <input type="file" name="engine_no_picture_path_additional" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                         data-required-when-open="1">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                 </td>
             </tr>

             <tr>
                 <td>Gambar Penanda Enjin Vesel (PEV) (Tambahan)</td>
                 <td>
                     <input type="file" name="pev_no_picture_path_additional" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                 </td>
             </tr>

             <tr>
                 <td>Gambar Turbo (Tambahan)</td>
                 <td>
                     <input type="file" name="turbo_picture_path_additional" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                 </td>
             </tr>

             <tr>
                 <td>Gambar Generator (Tambahan)</td>
                 <td>
                     <input type="file" name="generator_picture_path_additional" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
                 </td>
             </tr>
         </tbody>
     </table>

     <!-- Optional: mark this block explicitly on submit -->
     <input type="hidden" name="is_additional_engine" value="1">
 </div>

 <script>
     // Make the starred fields required only when the collapse is open
     document.addEventListener('DOMContentLoaded', function() {
         var wrap = document.getElementById('additionalEngineWrap');
         var starred = wrap.querySelectorAll('[data-required-when-open="1"]');

         function setRequired(on) {
             starred.forEach(function(el) {
                 el.toggleAttribute('required', on);
             });
         }

         // Initialize (in case default state is shown via server)
         setRequired(wrap.classList.contains('show'));

         // Bootstrap collapse events
         wrap.addEventListener('show.bs.collapse', function() {
             setRequired(true);
         });
         wrap.addEventListener('hide.bs.collapse', function() {
             setRequired(false);
         });
     });
 </script>
