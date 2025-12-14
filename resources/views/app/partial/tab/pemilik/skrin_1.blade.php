{{-- Tab Pemilik/Pemohon --}}
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0">Maklumat Pemohon</h6>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="30%">Nama</th>
                <td>{{ $application->applicant->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. Kad Pengenalan</th>
                <td>{{ $application->applicant->ic_number ?? '-' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $application->applicant->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>No. Telefon</th>
                <td>{{ $application->applicant->phone ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $application->applicant->address ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>

