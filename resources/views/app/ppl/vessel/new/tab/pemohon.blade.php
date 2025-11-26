<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
    <!-- Maklumat Peribadi -->
    <h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
    <small class="text-muted">Maklumat peribadi pemohon</small>
    <hr>

    <div class=" p-1 border rounded">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">Nama</td>
                    <td>{{$form->user->name}}</td>
                </tr>
                <tr>
                    <td class="table-primary">No. Kad Pengenalan</td>
                    <td>{{ $form->user->username }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Umur</td>
                    <td>{{$form->user->calculateAge()}}</td>
                </tr>
                <tr>
                    <td class="table-primary">Jantina</td>
                    <td>{{$form->user->gender}}</td>
                </tr>
                <tr>
                    <td class="table-primary">Agama</td>
                    <td>Islam</td>
                </tr>
                <tr>
                    <td class="table-primary">Bangsa</td>
                    <td>Melayu</td>
                </tr>
                <tr>
                    <td class="table-primary">Status Perkahwinan</td>
                    <td>Berkahwin</td>
                </tr>
                <tr>
                    <td class="table-primary">Status OKU</td>
                    <td>Tidak</td>
                </tr>
                <tr>
                    <td class="table-primary">Status Bumiputera</td>
                    <td>{{$form->user->bumiputera_type == 1 ? "Ya" : "Tidak"}}</td>
                </tr>
                <tr>
                    <td class="table-primary">Emel</td>
                    <td>{{$form->user->email}}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <br>

    <h5 class="fw-bold mb-0">Maklumat Perhubungan</h5>
    <small class="text-muted">Nombor telefon dan maklumat hubungan</small>
    <hr>

    <div class=" p-1 border rounded">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">No. Telefon</td>
                    <td>{{ $form->user->mobile_contact_number }}</td>
                </tr>
                <tr>
                    <td class="table-primary">No. Telefon (Kedua)</td>
                    <td>{{$form->user->contact_number}}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <br>

    <!-- Alamat Kediaman -->
    <h5 class="fw-bold mb-0">Alamat Kediaman</h5>
    <small class="text-muted">Alamat lengkap tempat tinggal</small>
    <hr>

    <div class=" p-1 border rounded">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">Alamat</td>
                    <td>{{ $form->user->address1 }}<br>{{ $form->user->address2 }}<br>{{ $form->user->address3 }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Poskod</td>
                    <td>{{ $form->user->postcode }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Daerah</td>
                    <td>{{ $form->user->district_data->name }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Negeri</td>
                    <td>{{ $form->user->state_data->name }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <br>

    <!-- Alamat Surat-Menyurat -->
    <h5 class="fw-bold mb-0">Alamat Surat-Menyurat</h5>
    <small class="text-muted">Alamat untuk tujuan surat-menyurat</small>
    <hr>

    <div class=" p-1 border rounded">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">Alamat</td>
                    <td>{{ $form->user->address1 }}<br>{{ $form->user->address2 }}<br>{{ $form->user->address3 }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Poskod</td>
                    <td>{{ $form->user->postcode }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Daerah</td>
                    <td>{{ $form->user->district_data->name }}</td>
                </tr>
                <tr>
                    <td class="table-primary">Negeri</td>
                    <td>{{ $form->user->state_data->name }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <button type="button" class="btn btn-dark btn-sm" onclick="nextTab('{{$prevtab}}')">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        
        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                Teruskan <i class="fas fa-arrow-right"></i>                    
        </button>
        
    </div>

</div>
