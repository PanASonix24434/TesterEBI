<!-- Rekod Kesalahan -->
<h5 class="fw-bold mb-0">Rekod Kesalahan</h5>
<small class="text-muted">Senarai rekod kesalahan berkaitan vesel</small>
<hr>

<div class="border rounded p-1">
  <table class="table table-borderless">
    <thead class="table-primary">
      <tr>
        <th scope="col">Bil.</th>
        <th scope="col">No. Pendaftaran Vesel</th>
        <th scope="col">Tarikh Kesalahan</th>
        <th scope="col">Jenis Kesalahan</th>
        <th scope="col">Butiran</th>
        <th scope="col">Tindakan</th>
        <th scope="col">Status</th>
        <th scope="col">Laporan</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>VES1234</td>
        <td>02 Ogos 2025</td>
        <td>Tiada Lesen Sah</td>
        <td>Lesen tamat tempoh semasa pemeriksaan di pangkalan.</td>
        <td>Kompaun RM500</td>
        <td><span class="badge bg-success">Kompaun Dibayar</span></td>
        <td>
          <button class="btn btn-primary btn-sm" type="button" onclick="window.open('/kesalahan/1', '_blank')">
            Lihat Laporan
          </button>
        </td>
      </tr>
      <tr>
        <td>2</td>
        <td>VES5678</td>
        <td>20 Julai 2025</td>
        <td>Pengubahsuaian Tanpa Kebenaran</td>
        <td>Penambahan gear menangkap ikan tanpa kelulusan bertulis.</td>
        <td>Arahan Pembaikan</td>
        <td><span class="badge bg-warning text-dark">Dalam Siasatan</span></td>
        <td>
          <button class="btn btn-primary btn-sm" type="button" onclick="window.open('/kesalahan/2', '_blank')">
            Lihat Laporan
          </button>
        </td>
      </tr>
      <tr>
        <td>3</td>
        <td>VES9012</td>
        <td>11 Mei 2025</td>
        <td>Tidak Mematuhi Had Muatan</td>
        <td>Berat melebihi had dibenarkan semasa operasi.</td>
        <td>Rujuk Pendakwaan</td>
        <td><span class="badge bg-danger">Rujuk Pendakwaan</span></td>
        <td>
          <button class="btn btn-primary btn-sm" type="button" onclick="window.open('/kesalahan/3', '_blank')">
            Lihat Laporan
          </button>
        </td>
      </tr>
    </tbody>
  </table>
</div>
