 <section id="maklumat-peralatan-keselamatan" class="mb-4">
     <h5 class="fw-bold mb-0">Maklumat Peralatan Keselamatan</h5>
     <small class="text-muted">Peralatan keselamatan dan kecemasan</small>
     <hr class="mb-0 mt-2">
 </section>

 <div class="responsive m-0 mb-5 rounded border p-0">
     <table class="table-borderless table">
         <thead class="table-primary">
             <tr>
                 <td style="width: 8.95%;">Alatan</td>
                 <td style="width: 10%;">Status</td>
                 <td style="width: 10%;">Kuantiti</td>
                 <td style="width: 10%;">Keadaan</td>
             </tr>
         </thead>
         <tbody>
             <tr>
                 <td>Jaket keselamatan</td>
                 <td>
                     <select name="jacket_status" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Ada</option>
                         <option value="0">Tiada</option>
                     </select>
                 </td>
                 <td><input type="number" name="jacket_quantity" class="form-control" placeholder="">
                 </td>
                 <td>
                     <select name="jacket_condition" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Baik</option>
                         <option value="0">Rosak</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td>Boya keselamatan</td>
                 <td>
                     <select name="bouya_status" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Ada</option>
                         <option value="0">Tiada</option>
                     </select>
                 </td>
                 <td><input type="number" name="bouya_quantity" class="form-control" placeholder="">
                 </td>
                 <td>
                     <select name="bouya_condition" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Baik</option>
                         <option value="0">Rosak</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td>Alat pemadam api</td>
                 <td>
                     <select name="fire_extinguisher_status" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Ada</option>
                         <option value="0">Tiada</option>
                     </select>
                 </td>
                 <td><input type="number" name="fire_extinguisher_quantity" class="form-control" placeholder="">
                 </td>
                 <td>
                     <select name="fire_extinguisher_condition" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Baik</option>
                         <option value="0">Rosak</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td>Radio Wireless</td>
                 <td>
                     <select name="wireless_radio_status" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Ada</option>
                         <option value="0">Tiada</option>
                     </select>
                 </td>
                 <td><input type="number" name="wireless_radio_quantity" class="form-control" placeholder="">
                 </td>
                 <td>
                     <select name="wireless_radio_condition" class="form-select">
                         <option value="">Sila Pilih</option>
                         <option value="1">Baik</option>
                         <option value="0">Rosak</option>
                     </select>
                 </td>
             </tr>
             <tr>
                 <td style="width: 23%;">Gambar Jaket Keselamatan</td>
                 <td colspan="3">
                     <input type="file" name="jacket_picture_path" class="form-control">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                 </td>
             </tr>
             <tr>
                 <td style="width: 23%;">Gambar Alat Pemadam Api</td>
                 <td colspan="3">
                     <input type="file" name="fire_extinguisher_picture_path" class="form-control">
                     <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
                 </td>
             </tr>
         </tbody>
     </table>
 </div>
