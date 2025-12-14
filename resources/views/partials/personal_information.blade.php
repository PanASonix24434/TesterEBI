<h5>Maklumat Peribadi</h5>
<small class="text-muted">Maklumat peribadi pemohon</small>
<hr>

<table class="table-borderless table">
  <tbody>
    <tr>
      <td class="col-md-4">Nama</td>
      <td class="col-md-1 text-center">:</td>
      <td>{{ strtoupper($userDetail->name ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
    <tr>
      <td>No. I/C</td>
      <td class="text-center">:</td>
      <td>{{ $userDetail->icno ?? 'TIDAK DIKETAHUI' }}</td>
    </tr>
    <tr>
      <td>No. Telefon</td>
      <td class="text-center">:</td>
      <td>{{ $userDetail->no_phone ?? 'TIDAK DIKETAHUI' }}</td>
    </tr>
    <tr>
      <td>No. Telefon (Kedua)</td>
      <td class="text-center">:</td>
      <td>{{ $userDetail->secondary_phone_number ?? '-' }}</td>
    </tr>
  </tbody>
</table>

<br>

<h5>Alamat Kediaman</h5>
<small class="text-muted">Alamat lengkap tempat tinggal</small>
<hr>

<table class="table-borderless table">
  <tbody>
    <tr>
      <td class="col-md-4">Alamat</td>
      <td class="col-md-1 text-center">:</td>
      <td>
        {{ strtoupper(
          collect([$userDetail->address1 ?? null, $userDetail->address2 ?? null, $userDetail->address3 ?? null])
            ->filter()->implode(', ') ?: 'TIDAK DIKETAHUI'
        ) }}
      </td>
    </tr>
    <tr>
      <td>Poskod</td>
      <td class="text-center">:</td>
      <td>{{ $userDetail->poskod ?? 'TIDAK DIKETAHUI' }}</td>
    </tr>
    <tr>
      <td>Daerah</td>
      <td class="text-center">:</td>
      <td>{{ strtoupper($userDetail->district_name ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
    <tr>
      <td>Negeri</td>
      <td class="text-center">:</td>
      <td>{{ strtoupper($userDetail->state_name ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
  </tbody>
</table>

<br>

<h5>Alamat Surat-Menyurat</h5>
<small class="text-muted">Alamat untuk tujuan surat-menyurat</small>
<hr>

<table class="table-borderless table">
  <tbody>
    <tr>
      <td class="col-md-4">Alamat Surat-Menyurat</td>
      <td class="col-md-1 text-center">:</td>
      <td>
        {{ strtoupper(
          collect([$userDetail->secondary_address_1 ?? null, $userDetail->secondary_address_2 ?? null, $userDetail->secondary_address_3 ?? null])
            ->filter()->implode(', ') ?: 'TIDAK DIKETAHUI'
        ) }}
      </td>
    </tr>
    <tr>
      <td>Poskod</td>
      <td class="text-center">:</td>
      <td>{{ strtoupper($userDetail->secondary_postcode ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
    <tr>
      <td>Daerah</td>
      <td class="text-center">:</td>
      <td>{{ strtoupper($userDetail->secondary_district_name ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
    <tr>
      <td>Negeri</td>
      <td class="text-center">:</td>
      <td>{{ strtoupper($userDetail->secondary_state_name ?? 'TIDAK DIKETAHUI') }}</td>
    </tr>
  </tbody>
</table>

<br>

<h5>Maklumat Sebagai Nelayan</h5>
<small class="text-muted">Maklumat berkaitan pengalaman dan aktiviti sebagai nelayan</small>
<hr>

@php
  $useOff = empty($fishermanInfo) || !is_array($fishermanInfo);
@endphp

<table class="table-borderless table">
  <tbody>
    <tr>
      <td class="col-md-4">Tahun Menjadi Nelayan</td>
      <td class="col-md-1 text-center">:</td>
      <td>{{ $useOff ? $fishermanInfoOff->year_become_fisherman ?? 'TIDAK DIKETAHUI' : $fishermanInfo['year_become_fisherman'] ?? 'TIDAK DIKETAHUI' }}</td>
    </tr>
    <tr>
      <td>Tempoh Menjadi Nelayan</td>
      <td class="text-center">:</td>
      <td>
        {{ $useOff ? $fishermanInfoOff->becoming_fisherman_duration ?? 'TIDAK DIKETAHUI' : $fishermanInfo['becoming_fisherman_duration'] ?? 'TIDAK DIKETAHUI' }} TAHUN
      </td>
    </tr>
    <tr>
      <td>Hari Bekerja Menangkap Ikan Sebulan</td>
      <td class="text-center">:</td>
      <td>{{ $useOff ? $fishermanInfoOff->working_days_fishing_per_month ?? 'TIDAK DIKETAHUI' : $fishermanInfo['working_days_fishing_per_month'] ?? 'TIDAK DIKETAHUI' }}</td>
    </tr>
    <tr>
      <td>Pendapatan Tahunan Dari Menangkap Ikan</td>
      <td class="text-center">:</td>
      <td>
        RM {{ number_format($useOff ? $fishermanInfoOff->estimated_income_yearly_fishing ?? 0 : $fishermanInfo['estimated_income_yearly_fishing'] ?? 0, 2) }}
      </td>
    </tr>
    <tr>
      <td>Pendapatan Dari Pekerjaan Lain</td>
      <td class="text-center">:</td>
      <td>
        RM {{ number_format($useOff ? $fishermanInfoOff->estimated_income_other_job ?? 0 : $fishermanInfo['estimated_income_other_job'] ?? 0, 2) }}
      </td>
    </tr>
    <tr>
      <td>Hari Bekerja Di Pekerjaan Lain</td>
      <td class="text-center">:</td>
      <td>{{ $useOff ? $fishermanInfoOff->days_working_other_job_per_month ?? '-' : $fishermanInfo['days_working_other_job_per_month'] ?? '-' }}</td>
    </tr>
    <tr>
      <td>Menerima Pencen</td>
      <td class="text-center">:</td>
      <td>{{ ($useOff ? $fishermanInfoOff->receive_pension ?? 0 : $fishermanInfo['receive_pension'] ?? 0) == 1 ? 'YA' : 'TIDAK' }}</td>
    </tr>
    <tr>
      <td>Menerima Bantuan Kewangan</td>
      <td class="text-center">:</td>
      <td>{{ ($useOff ? $fishermanInfoOff->receive_financial_aid ?? 0 : $fishermanInfo['receive_financial_aid'] ?? 0) == 1 ? 'YA' : 'TIDAK' }}</td>
    </tr>
    <tr>
      <td>Pencarum KWSP</td>
      <td class="text-center">:</td>
      <td>{{ ($useOff ? $fishermanInfoOff->epf_contributor ?? 0 : $fishermanInfo['epf_contributor'] ?? 0) == 1 ? 'YA' : 'TIDAK' }}</td>
    </tr>
    <tr>
      <td>Agensi Memberi Bantuan</td>
      <td class="text-center">:</td>
      <td>
        @php
          $agencies = $useOff
            ? optional($aidAgencyOff)->pluck('agency_name')->toArray()
            : $fishermanInfo['financial_aid_agency'] ?? [];
          $agencies = is_array($agencies) ? $agencies : json_decode($agencies, true);
        @endphp

        @if (!empty($agencies))
          <ul class="mb-0 ps-3">
            @foreach ($agencies as $agency)
              <li>{{ $agency }}</li>
            @endforeach
          </ul>
        @else
          -
        @endif
      </td>
    </tr>
  </tbody>
</table>
