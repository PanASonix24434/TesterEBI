 <section id="maklumat-peralatan-keselamatan" class="mb-4">
     <h5 class="fw-bold mb-0">Maklumat Peralatan Keselamatan</h5>
     <small class="text-muted">Peralatan keselamatan dan kecemasan</small>
     <hr class="mb-0 mt-2">
 </section>

 <table class="table-borderless border mt-3 table">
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
             <td class="table-primary">Jaket keselamatan</td>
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
             <td class="table-primary">Boya keselamatan</td>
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
             <td class="table-primary">Alat pemadam api</td>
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
             <td class="table-primary">Radio Wireless</td>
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
             <td class="table-primary">Rakit Keselamatan <br> <small class="text-muted">(Untuk vesel Zon C3 sahaja)</small></td>
             <td>
                 <select name="safety_raft" class="form-select">
                     <option value="">Sila Pilih</option>
                     <option value="1">Ada</option>
                     <option value="0">Tiada</option>
                 </select>
             </td>
             <td><input type="number" name="safety_raft_quantity" class="form-control" placeholder="">
             </td>
             <td>
                 <select name="safety_raft_condition" class="form-select">
                     <option value="">Sila Pilih</option>
                     <option value="1">Baik</option>
                     <option value="0">Rosak</option>
                 </select>
             </td>
         </tr>
     </tbody>
 </table>

 <table class="table-borderless border table">
     <tbody>
         <tr>
             <td style="width: 23%;" class="table-primary">Gambar Jaket Keselamatan</td>
             <td>
                 <input type="file" name="jacket_picture_path" class="form-control">
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
             </td>
         </tr>

         <tr>
             <td style="width: 23%;" class="table-primary">Gambar Raket Keselamatan <br> <small class="text-muted">(Untuk vesel Zon C3 sahaja)</small></td>
             <td>
                 <input type="file" name="raft_picture_path" class="form-control">
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
             </td>
         </tr>
         <tr>
             <td style="width: 23%;" class="table-primary">Gambar Alat Pemadam Api</td>
             <td>
                 <input type="file" name="fire_extinguisher_picture_path" class="form-control">
                 <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>
             </td>
         </tr>
     </tbody>
 </table>
