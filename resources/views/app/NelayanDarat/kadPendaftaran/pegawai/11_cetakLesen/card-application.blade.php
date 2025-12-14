<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Kad Nelayan</title>
  <style>
    body {
      background: #f0f0f0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: Arial, sans-serif;
    }
    table.card {
      width: 600px;
      height: 320px;
      background: #fff;
      border: 2px solid #000;
      border-radius: 15px;
      border-collapse: separate;
      border-spacing: 6px; /* balanced spacing */
      overflow: hidden;
    }
    .card td {
      font-size: 15px;
      color: #000;
      vertical-align: middle;
      border: 1px solid #ccc;
      padding: 6px 10px; /* balanced padding */
    }
    .header {
      height: 40px;
      font-size: 19px;
      font-weight: bold;
      text-align: center;
      background: #e6f0ff;
      border: 1px solid #ccc;
      padding: 6px; /* balanced header padding */
    }
    .image-cell {
      width: 40%;
      text-align: center;
      font-size: 14px;
      font-style: italic;
    }
    .labels td {
      height: 36px;
      padding-left: 8px;
      font-size: 15px;
    }
    .labels td:first-child {
      width: 40%;
      font-weight: bold;
    }
    .labels td:last-child {
      width: 60%;
    }
  </style>
</head>
<body>

  <table class="card">
    <tr>
      <td class="header" colspan="3">JABATAN PERIKANAN MALAYSIA</td>
    </tr>
    <tr>
      <td class="header" colspan="3">KAD PENDAFTARAN NELAYAN DARAT</td>
    </tr>
    <tr>
      <td class="image-cell" rowspan="4">GAMBAR PROFIL</td>
      <td>NAMA :</td>
      <td>Ali Bin Abu</td>
    </tr>
    <tr>
      <td>NO. KP :</td>
      <td>901212-10-1234</td>
    </tr>
    <tr>
      <td>STATUS :</td>
      <td>Sambilan</td>
    </tr>
    <tr>
      <td>TARIKH SAH :</td>
      <td>18/09/2025 - 18/09/2026</td>
    </tr>
  </table>

</body>
</html>
