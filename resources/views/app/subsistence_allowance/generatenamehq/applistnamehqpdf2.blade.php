<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Permohonan</title>
    <style>
        .page-break {
            page-break-after: always;
        }
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }

        .no-border-table {
        border-collapse: collapse;
        }

        .no-border-table th,
        .no-border-table td {
        border: none;        
        padding: 8px;       
        text-align: left;     
        }
    </style>
    @php
        $count = 0;
        $totalApplicant = $nameList->count();
        $totalPages = $totalApplicant > 0 ? (int) ceil($totalApplicant / 10) : 1;
    @endphp
</head>
<body>
    @for ($page=0; $page<$totalPages; $page++)
        @if ($page!=0)
        <div class="page-break"></div>
        @endif
        <div class="row">
            <div style="text-align: center;"><b>SENARAI PERMOHONAN</b></div>
            <div style="text-align: center;"><b>PROGRAM BAYARAN ELAUN SARA HIDUP NELAYAN DARAT</b></div>
            <br/>
            <table class="no-border-table" style="width: 100%;">
                <tr>
                    <!-- <td style="width: 50%; padding-top: 0; padding-bottom: 0;">Negeri : <b>{{--strtoupper($state->name)--}}</b></td> -->
                    <td style="width: 50%; padding-top: 0; padding-bottom: 0;">Negeri : <b>HQ</b></td>
                    <td style="width: 50%; padding-top: 0; padding-bottom: 0;">Halaman : <b>{{ $page+1 }} daripada {{$totalPages}}</b></td>
                </tr>
                <tr>
                    <td style="width: 50%; padding-top: 0;">Mesyuarat : <b>{{strtoupper($app->phase)}} {{$app->year}}</b></td>
                    <td style="width: 50%; padding-top: 0;"></td>
                </tr>
            </table>
            
            <table>
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 5%;">Bil</th>
                        <th rowspan="2">Nama Nelayan</th>
                        <th rowspan="2">No. Kad Pengenalan</th>
                        <th rowspan="2">Catatan/Ulasan</th>
                        <th rowspan="2">Pengesahan Penghulu / Ketua Kampung</th>
                        <th rowspan="2">Kelulusan Jawatankuasa ESHND Pejabat Perikanan Negeri</th>
                        <th style="width: 21%;" colspan="3">Kelulusan Jawatankuasa ESHND Ibu Pejabat Perikanan</th>
                    </tr>
                    <tr>
                        <th style="width: 7%;">Dilulus</th>
                        <th style="width: 7%;">Layak Tetapi Tidak Dilulus</th>
                        <th style="width: 7%;">Tidak Dilulus</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!$nameList->isEmpty())
                        @for($i = $page * 10; $i<$totalApplicant; $i++)
                            @php
                                $fishermanType = Helper::getCodeMasterNameById($nameList[$i]->fisherman_type_id);
                                $fishermanInfo = App\Models\darat_user_fisherman_info::where('user_id',$nameList[$i]->user_id)->first();
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $nameList[$i]->fullname }}</td>
                                <td>{{ $nameList[$i]->icno }}</td>
                                <td>{{ $fishermanType }}</td>
                                <td>{{ $fishermanInfo->receive_approval }}</td>
                                <td>
                                    @if($nameList[$i]->status_quota == 'layak diluluskan')
                                        DISOKONG
                                    @elseif ($nameList[$i]->status_quota == 'layak tidak diluluskan')
                                        LAYAK TETAPI TIDAK DISOKONG
                                    @elseif ($nameList[$i]->status_quota == 'ditolak')
                                        TIDAK DISOKONG
                                    @endif
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    @else
                        <tr>
                            <td style="text-align: center;" colspan="8">-Tiada Rekod-</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <br/>
            <div><b>Kelulusan Jawatankuasa ESHND Ibu Pejabat Perikanan</b></div>
            <table class="no-border-table" style="width: 50%;">
                <tr>
                    <td>Tandatangan</td>
                    <td style="width: 1%;">:</td>
                    <td>................................................</td>
                </tr>
                <tr>
                    <td>Nama dan Cop Rasmi</td>
                    <td style="width: 1%;">:</td>
                    <td>................................................</td>
                </tr>
                <tr>
                    <td>Tarikh</td>
                    <td style="width: 1%;">:</td>
                    <td>................................................</td>
                </tr>
            </table>
        </div>
    @endfor
</body>
</html>
