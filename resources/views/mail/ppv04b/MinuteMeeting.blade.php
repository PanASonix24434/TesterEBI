<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minit Mesyuarat Kick-Off Perolehan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .header img {
            width: 90px;
            height: auto;
            margin-right: 20px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .main-table th, .main-table td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: top;
        }
        .section-header {
            background-color: #0d2d4f; /* Dark Blue */
            color: #fff;
            font-weight: bold;
            font-size: 14px;
            padding: 8px;
            text-align: left;
        }
        .label-col {
            font-weight: bold;
            width: 15%;
        }
        .placeholder {
            color: #007bff; /* Blue */
            font-style: italic;
        }
        .text-center {
            text-align: center;
        }
        .signature-table td {
            height: 100px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <!-- Make sure the path to your logo is correct -->
        <img src="/images/logo_jata_dof.png" alt="Jata Negara" style="width: 90px; height: auto;">
        <h1>[ MESYUARAT KICK-OFF PEROLEHAN {{ $meetingData->procurement_code ?? 'XXXXXXXXXXXXXX' }} ]</h1>
    </div>

    <!-- BUTIRAN MESYUARAT -->
    <div class="section-header">BUTIRAN MESYUARAT</div>
    <div class="placeholder text-center" style="padding: 5px 0;">[ {{ $meetingData->title ?? 'Tajuk Mesyuarat' }} ]</div>
    
    <table class="main-table">
        <tbody>
            <tr>
                <td class="label-col">Bilangan</td>
                <td>{{ $meetingData->ref_number ?? '' }}</td>
                <td class="label-col">Tarikh</td>
                <td>{{ $meetingData->date ? $meetingData->date->format('d/m/Y') : '' }}</td>
            </tr>
            <tr>
                <td class="label-col">Masa</td>
                <td>{{ $meetingData->time ?? '' }}</td>
                <td class="label-col">Tempat</td>
                <td>{{ $meetingData->venue ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-col">Pengerusi</td>
                <td>{{ $meetingData->chairman ?? '' }}</td>
                <td class="label-col">Setiausaha</td>
                <td>{{ $meetingData->secretary ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-col">No. Ruj. Fail</td>
                <td colspan="3">{{ $meetingData->file_ref ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-col" style="vertical-align: middle;">Kehadiran</td>
                <td colspan="3">
                    @if(!empty($meetingData->attendees))
                        <ol style="margin:0; padding-left: 20px;">
                            @foreach($meetingData->attendees as $attendee)
                                <li>{{ $attendee['name'] }} ({{ $attendee['position'] }})</li>
                            @endforeach
                        </ol>
                    @else
                        <span class="placeholder">[boleh rujuk senarai jemputan]</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label-col" style="vertical-align: middle;">Tidak Hadir dengan Maaf</td>
                <td colspan="3">
                    @if(!empty($meetingData->absentees))
                         <ol style="margin:0; padding-left: 20px;">
                            @foreach($meetingData->absentees as $absentee)
                                <li>{{ $absentee['name'] }} ({{ $absentee['position'] }})</li>
                            @endforeach
                        </ol>
                    @else
                        <span class="placeholder">[boleh rujuk senarai jemputan]</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <!-- A. PERUTUSAN PENGERUSI -->
    <div class="section-header">A. PERUTUSAN PENGERUSI</div>
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%;">Bil.</th>
                <th style="width: 65%;">Perkara</th>
                <th style="width: 30%;">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($meetingData->chairman_remarks as $index => $remark)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{!! nl2br(e($remark['matter'])) !!}</td>
                <td>{{ $remark['action'] }}</td>
            </tr>
            @empty
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td></td>
                <td></td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- B. PERBINCANGAN -->
    <div class="section-header">B. PERBINCANGAN <span style="font-weight:normal;">(PERKARA-PERKARA YANG DIBINCANGKAN)</span></div>
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%;">Bil.</th>
                <th style="width: 65%;">Perkara</th>
                <th style="width: 30%;">Tindakan</th>
            </tr>
        </thead>
        <tbody>
             @forelse($meetingData->discussion_items as $index => $item)
                <!-- Main Item -->
                <tr style="background-color: #f2f2f2;">
                    <td class="text-center">{{ $index + 1 }}.0</td>
                    <td colspan="2"><strong>{{ $item['title'] }}</strong></td>
                </tr>
                <!-- Sub Items -->
                @forelse($item['points'] as $pointIndex => $point)
                <tr>
                    <td class="text-center">{{ $index + 1 }}.{{ $pointIndex + 1 }}</td>
                    <td>{!! nl2br(e($point['matter'])) !!}</td>
                    <td>{{ $point['action'] }}</td>
                </tr>
                @empty
                 <tr>
                    <td>&nbsp;</td>
                    <td>(Tiada perbincangan lanjut)</td>
                    <td></td>
                </tr>
                @endforelse
            @empty
            <tr>
                <td>&nbsp;</td>
                <td>Tiada agenda perbincangan.</td>
                <td></td>
            </tr>
             @endforelse
        </tbody>
    </table>

    <!-- C. HAL-HAL LAIN -->
    <div class="section-header">C. HAL-HAL LAIN</div>
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%;">Bil.</th>
                <th style="width: 65%;">Perkara</th>
                <th style="width: 30%;">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($meetingData->other_matters as $index => $matter)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{!! nl2br(e($matter['matter'])) !!}</td>
                <td>{{ $matter['action'] }}</td>
            </tr>
            @empty
            <tr>
                <td>&nbsp;</td>
                <td>Tiada hal-hal lain.</td>
                <td></td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- D. PENANGGUHAN MESYUARAT -->
    <div class="section-header">D. PENANGGUHAN MESYUARAT</div>
    <table class="main-table">
        <tbody>
            <tr>
                <td>{{ $meetingData->adjourned_at ?? '...' }}.</td>
            </tr>
        </tbody>
    </table>

    <!-- PENGESAHAN MINIT -->
    <div class="section-header">PENGESAHAN MINIT</div>
    <table class="main-table signature-table">
        <thead>
            <tr>
                <th style="width: 40%;">Nama & Jawatan</th>
                <th style="width: 30%;">Tandatangan</th>
                <th style="width: 30%;">Tarikh</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Disediakan oleh:</strong>
                    <br><br>
                    {{ $meetingData->prepared_by['name'] ?? '' }}
                    <br>
                    <em>({{ $meetingData->prepared_by['position'] ?? 'pihak urus setia' }})</em>
                </td>
                <td></td>
                <td></td>
            </tr>
             <tr>
                <td>
                    <strong>Disahkan oleh:</strong>
                    <br><br>
                    {{ $meetingData->approved_by['name'] ?? '' }}
                    <br>
                    <em>({{ $meetingData->approved_by['position'] ?? 'Pengerusi' }})</em>
                </td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>