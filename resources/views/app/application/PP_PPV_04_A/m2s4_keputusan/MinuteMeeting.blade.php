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

@php
    $meetingData = is_object($meetingData ?? null) ? $meetingData : (object) ($meetingData ?? []);
    $meetingData->attendees = $meetingData->attendees ?? [];
    $meetingData->absentees = $meetingData->absentees ?? [];
    $meetingData->chairman_remarks = $meetingData->chairman_remarks ?? [];
    $meetingData->discussion_items = $meetingData->discussion_items ?? [];
    $meetingData->other_matters = $meetingData->other_matters ?? [];
    $meetingData->adjourned_at = $meetingData->adjourned_at ?? null;
    $meetingData->approved_by = $meetingData->approved_by ?? [];
    $meetingData->prepared_by = $meetingData->prepared_by ?? [];

    $meeting = (object) [
        'reference_no' => $meetingData->file_ref ?? $meetingData->ref_number ?? $meetingData->reference_number ?? null,
        'title' => $meetingData->title ?? null,
        'date' => $meetingData->date ?? null,
        'time' => $meetingData->time ?? null,
        'location' => $meetingData->venue ?? null,
        'mc' => $meetingData->chairman ?? null,
        'note_taker' => $meetingData->secretary ?? null,
    ];
@endphp

<div class="container">
    <div class="header">
        <img src="/images/jata.png" alt="Jata Negara">
        <div style="margin-left: 20px;">
            <h1>MINIT MESYUARAT KICK-OFF PROJEK</h1>
            <div class="placeholder">
                {{ $meetingData->procurement_code ?? $meeting->reference_no ?? '-' }}
            </div>
        </div>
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
                <td colspan="3">{{ $meeting->title ?? ($meetingData->title ?? 'Tajuk Mesyuarat') }}</td>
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
                <td>{{ $meeting->mc ?? ($meetingData->approved_by['name'] ?? '') }}</td>
                <td class="label-col">Pencatit Minit</td>
                <td>{{ $meeting->note_taker ?? ($meetingData->prepared_by['name'] ?? '') }}</td>
            </tr>
            <tr>
                <td class="label-col" style="vertical-align: middle;">Kehadiran</td>
                <td colspan="3">
                    @if(!empty($meetingData->attendees))
                        <ol style="margin:0; padding-left: 20px;">
                            @foreach($meetingData->attendees as $attendee)
                                <li>{{ $attendee['name'] ?? 'N/A' }} - {{ $attendee['position'] ?? 'N/A' }}</li>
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
                            @foreach($meetingData->absentees as $attendee)
                                <li>{{ $attendee['name'] ?? 'N/A' }} - {{ $attendee['position'] ?? 'N/A' }}</li>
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
                <td>{!! nl2br(e($remark['matter'] ?? '')) !!}</td>
                <td>{{ $remark['action'] ?? '' }}</td>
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
                <tr style="background-color: #f5f5f5;">
                    <td class="text-center">{{ $index + 1 }}.0</td>
                    <td colspan="2"><strong>{{ $item['title'] ?? 'Perbincangan' }}</strong></td>
                </tr>
                @if(!empty($item['points']))
                    @foreach($item['points'] as $pointIndex => $point)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}.{{ $pointIndex + 1 }}</td>
                            <td>{!! nl2br(e($point['matter'] ?? '')) !!}</td>
                            <td>{{ $point['action'] ?? '' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td>&nbsp;</td>
                        <td>(Tiada perbincangan lanjut)</td>
                        <td></td>
                    </tr>
                @endif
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
                <td>{!! nl2br(e($matter['matter'] ?? '')) !!}</td>
                <td>{{ $matter['action'] ?? '' }}</td>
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
            @php
                $adjournedEntries = collect(explode(';', $meetingData->adjourned_at ?? ''))
                    ->map(fn($line) => trim($line))
                    ->filter()
                    ->values();
            @endphp

            @if($adjournedEntries->isNotEmpty())
                @foreach($adjournedEntries as $index => $entry)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{!! nl2br(e($entry)) !!}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td class="text-center">1</td>
                    <td>Mesyuarat ditangguhkan pada ...</td>
                </tr>
            @endif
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
                    {{ $meetingData->prepared_by['name'] ?? $meeting->note_taker ?? '' }}
                    <br>
                    <em>{{ $meetingData->prepared_by['position'] ?? 'FA(N)' }}</em>
                </td>
                <td></td>
            </tr>
             <tr>
                <td>
                    <strong>Disahkan oleh:</strong>
                    <br><br>
                    {{ $meetingData->approved_by['name'] ?? $meeting->mc ?? '' }}
                    <br>
                    <em>{{ $meetingData->approved_by['position'] ?? 'KCSPT(N)' }}</em>
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>
