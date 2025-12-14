<input type="hidden" name="current_form" value="formA">
<div class="w-100 d-flex justify-content-between align-items-start">
       <div>
           <h5 class="fw-bold mb-0">Rekod Kesihatan Nelayan</h5>
           <small class="text-muted">
               Senarai maklumat pemeriksaan dan perakuan kesihatan nelayan yang telah direkodkan berdasarkan
               rekod terdahulu.
           </small>
       </div>

       <div>
           <!-- Download form link (styled as button) -->
           <a href="{{ route('public.download.pkn') }}" class="btn btn-primary">
               <i class="fa fa-download"></i> Borang Pemeriksaan Kesihatan Nelayan (PKN.01.2024)
           </a>

       </div>
   </div>

   <hr>

   <!-- Inputs side by side -->
   <div class="row g-3">
       <!-- Perakuan Kesihatan dropdown -->
       <div class="col-md-6">
           <label for="perakuan" class="form-label">Perakuan Kesihatan <span class="text-danger">*</span></label>
           <select id="perakuan" name="perakuan" class="form-select" required>
               <option value="">-- Pilih --</option>
               <option value="1">Sihat</option>
               <option value="0">Tidak Sihat</option>
           </select>
       </div>
       <!-- Upload Pemeriksaan Kesihatan -->
       <div class="col-md-6">
           <label for="pemeriksaan" class="form-label">Muatnaik Pemeriksaan Kesihatan Nelayan <span class="text-danger">*</span></label>
           <input type="file" id="pemeriksaan" name="pemeriksaan" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
           <small class="text-muted">Format yang dibenarkan: PDF, JPG, PNG</small>
       </div>
   </div>

   <br class="">

   <div class="row g-3">
       <div class="w-100 d-flex justify-content-between align-items-start">
           <div>
               <h5 class="fw-bold mb-0">Rekod Kursus Pantas Nelayan</h5>
               <small class="text-muted">
                   Maklumat nombor siri kursus dan sijil yang berkaitan dengan penyertaan nelayan dalam kursus
                   singkat.
               </small>
           </div>
       </div>
       <hr>

       <div class="row g-3">
           <!-- Nombor Siri Kursus -->
           <div class="col-md-6">
               <label for="no_siri_kursus" class="form-label">Nombor Siri Kursus</label>
               <input type="text" id="no_siri_kursus" name="no_siri_kursus" class="form-control" value="KRS-001-2024" readonly>
           </div>

           <!-- Nombor Siri Sijil -->
           <div class="col-md-6">
               <label for="no_siri_sijil" class="form-label">Nombor Siri Sijil</label>
               <input type="text" id="no_siri_sijil" name="no_siri_sijil" class="form-control" value="SJL-12345" readonly>
           </div>
       </div>
   </div>

   <br class="">

   <hr class="my-1">

   <div class="form-check mb-4 mt-4 text-center">
       <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
       <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
           Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
           Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
           undang-undang boleh dikenakan ke atas saya.
       </label>
   </div>

   <div class="text-center">
       <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>Hantar Permohonan</button>
   </div>

   </div>

   <div class="card-footer bg-white">

   </div>
