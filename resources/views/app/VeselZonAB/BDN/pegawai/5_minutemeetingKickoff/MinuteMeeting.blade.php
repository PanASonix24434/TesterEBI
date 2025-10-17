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
            margin: 0 auto;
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
        .signature-table td:first-child {
            font-weight: bold;
            font-size: calc(1em + 2px);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <!-- Make sure the path to your logo is correct -->
        <img src="/images/jata.png" alt="Jata Negara">
    </div>

    <!-- BUTIRAN MESYUARAT -->
    <div class="section-header">BUTIRAN MESYUARAT</div>
    
    <table class="main-table">
        <tbody>
            <tr>
                <td class="label-col">Nombor Rujukan</td>
                <td colspan="3">{{ $meeting->reference_no ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label-col">Tajuk</td>
                <td colspan="3">{{ $meeting->title ?? 'Tajuk Mesyuarat' }}</td>
            </tr>
            <tr>
                <td class="label-col">Tarikh</td>
                <td>{{ $meeting->date ? \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') : '' }}</td>
                <td class="label-col">Masa</td>
                <td>{{ $meeting->time ? \Carbon\Carbon::parse($meeting->time)->format('g:i A') : '' }}</td>
            </tr>
            <tr>
                <td class="label-col">Tempat</td>
                <td colspan="3">{{ $meeting->location ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-col">Pengerusi</td>
                <td>{{ $meeting->mc ?? '' }}</td>
                <td class="label-col">Pencatit Minit</td>
                <td>{{ $meeting->note_taker ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-col" style="vertical-align: middle;">Kehadiran</td>
                <td colspan="3">
                    @if($allAttendees->where('status', 'hadir')->count() > 0)
                        <ol style="margin:0; padding-left: 20px;">
                            @foreach($allAttendees->where('status', 'hadir') as $attendee)
                                <li>{{ $attendee->name }} - {{ $attendee->position ?? 'N/A' }}</li>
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
                    @if($allAttendees->where('status', 'tidak_hadir')->count() > 0)
                         <ol style="margin:0; padding-left: 20px;">
                            @foreach($allAttendees->where('status', 'tidak_hadir') as $attendee)
                                <li>{{ $attendee->name }} - {{ $attendee->position ?? 'N/A' }}</li>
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
            @forelse($contents->where('section', 'pengerusi') as $index => $content)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{!! nl2br(e($content->perkara)) !!}</td>
                <td>{{ $content->tindakan ?? '' }}</td>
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
            @forelse($contents->where('section', 'perbincangan') as $index => $content)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{!! nl2br(e($content->perkara)) !!}</td>
                <td>{{ $content->tindakan ?? '' }}</td>
            </tr>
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
            @forelse($contents->where('section', 'hal') as $index => $content)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{!! nl2br(e($content->perkara)) !!}</td>
                <td>{{ $content->tindakan ?? '' }}</td>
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
        <thead>
            <tr>
                <th style="width: 5%;">Bil.</th>
                <th style="width: 95%;">Perkara</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contents->where('section', 'penutup') as $index => $content)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{!! nl2br(e($content->perkara)) !!}</td>
            </tr>
            @empty
            <tr>
                <td class="text-center">1</td>
                <td>Mesyuarat ditangguhkan pada ...</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- PENGESAHAN MINIT -->
    <div class="section-header">PENGESAHAN MINIT</div>
    <table class="main-table signature-table">
        <thead>
            <tr>
                <th style="width: 70%;">Nama & Jawatan</th>
                <th style="width: 30%;">Tarikh</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Disediakan oleh:</strong>
                    <br><br>
                    {{ $meeting->note_taker ?? '' }}
                    <br>
                    <em>FA(N)</em>
                </td>
                <td></td>
            </tr>
             <tr>
                <td>
                    <strong>Disahkan oleh:</strong>
                    <br><br>
                    {{ $meeting->mc ?? '' }}
                    <br>
                    <em>KCSPT(N)</em>
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>
