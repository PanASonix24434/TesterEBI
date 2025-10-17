<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Permohonan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h3 style="text-align: center;">Senarai Pembaharuan</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Negeri</th>
                <th>Daerah</th>
                <th>Pejabat</th>
                <th>Nama Pemohon</th>
                <th>No Kad Pengenalan</th>
                <th>Jenis Permohonan</th>
                <th>Tarikh Permohonan</th>
                <th>No Rujukan</th>
                <th>Purata Pendapatan Tahunan Terkini (RM)</th>
                <th>Keputusan Negeri</th>
                <!-- <th>Purata Berat Tangkapan (KG)</th> -->
                <!-- <th>Purata Hasil Tangkapan (RM)</th> -->
                <!-- <th>Status Sokongan JK Negeri</th> -->
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $index => $app)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $app->state_id != null ? strtoupper(Helper::getCodeMasterNameById($app->state_id)) : '' }}</td>
                    <td>{{ $app->district_id != null ? strtoupper(Helper::getCodeMasterNameById($app->district_id)) : '' }}</td>
                    <td>{{ $app->entity_id != null ? strtoupper(Helper::getEntityNameById($app->entity_id)) : '' }}</td>
                    <td>{{ $app->fullname }}</td>
                    <td>{{ $app->icno }}</td>
                    <td>{{ $app->type_registration }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->created_at)->format('d M Y') }}</td>
                    <td>{{ $app->registration_no }}</td>
                    <td>{{ $app->tot_allincome}}</td>
                    <td>
                        @if($app->status_quota == 'layak diluluskan')
                            DISOKONG
                        @elseif ($app->status_quota == 'layak tidak diluluskan')
                            LAYAK TETAPI TIDAK DISOKONG
                        @elseif ($app->status_quota == 'ditolak')
                            TIDAK DISOKONG
                        @endif
                    </td>
                    <!-- <td>-</td> -->
                    <!-- <td>-</td> -->
                    <!-- <td>-</td> -->
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
