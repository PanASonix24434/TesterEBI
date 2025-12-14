@php
  // Fallback helpers
  $na   = 'TIDAK DIKETAHUI';
  $noUserProfile   = '-Tiada Profil-';
@endphp
<div class="row">
  <!-- Maklumat Peribadi -->
	<h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
	<small class="text-muted">Maklumat peribadi pemohon</small>
	<hr>

	<div class=" p-1 border rounded">
		<table class="table table-borderless mb-0">
			<tbody>
				<tr>
					<td class="col-md-4 table-primary">Nama</td>
					<td>{{ $owner->name ?? $na }}</td>
				</tr>
				<tr>
					<td class="table-primary">No. Kad Pengenalan</td>
					<td>{{ $owner->ic_no ?? $na }}</td>
				</tr>
				<tr>
					<td class="table-primary">Umur</td>
					<td>{{ $ownerProfile != null ? '-' : $noUserProfile}}</td>
				</tr>
				<tr>
					<td class="table-primary">Jantina</td>
					<td>{{ $ownerProfile != null ? '-' : $noUserProfile}}</td>
				</tr>
				<tr>
					<td class="table-primary">Agama</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->religion != null)
								{{Helper::getCodeMasterNameByTypeCode2('religion',$ownerProfile->religion)}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Bangsa</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->race != null)
								{{Helper::getCodeMasterNameByTypeCode2('race',$ownerProfile->race)}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Status Perkahwinan</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->wedding_status != null)
								{{Helper::getCodeMasterNameByTypeCode2('marital_status',$ownerProfile->wedding_status)}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Status OKU</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->oku_status == 1)
								YA
							@elseif ($ownerProfile->oku_status == 0)
								TIDAK
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Status Bumiputera</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->bumiputera_status == 1)
								YA
							@elseif ($ownerProfile->bumiputera_status == 0)
								TIDAK
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Emel</td>
					<td>{{ $owner->email ?? $na }}</td>
				</tr>
			</tbody>
		</table>
	</div>

	<br>

	<!-- Maklumat Perhubungan -->
	<h5 class="fw-bold mb-0">Maklumat Perhubungan</h5>
	<small class="text-muted">Nombor telefon dan maklumat hubungan</small>
	<hr>

	<div class=" p-1 border rounded">
		<table class="table table-borderless mb-0">
			<tbody>
				<tr>
					<td class="col-md-4 table-primary">No. Telefon</td>
					<td>
						@if ($ownerProfile != null)
							{{ $ownerProfile->no_phone ?? $na }}
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">No. Telefon (Kedua)</td>
					<td>
						@if ($ownerProfile != null)
							{{ $ownerProfile->secondary_phone_number ?? $na }}
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">No. Telefon Pejabat</td>
					<td>
						@if ($ownerProfile != null)
							{{ $ownerProfile->no_phone_office ?? $na }}
						@else
							{{$noUserProfile}}
						@endif
					</td>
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
					<td>
						@if ($ownerProfile != null)
							<div>
								{{ $ownerProfile->address1 ?? $na }}
							</div>
							@if (!empty($ownerProfile->address2))
								<div>
									{{ $ownerProfile->address2 }}
								</div>
							@endif
							@if (!empty($ownerProfile->address3))
								<div>
									{{ $ownerProfile->address3 }}
								</div>
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Poskod</td>
					<td>
						@if ($ownerProfile != null)
							{{ $ownerProfile->poskod ?? $na }}
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Daerah</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->district != null)
								{{strtoupper(Helper::getCodeMasterNameById($ownerProfile->district))}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Negeri</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->state != null)
								{{strtoupper(Helper::getCodeMasterNameById($ownerProfile->state))}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Parlimen</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->parliament != null)
								{{Helper::getParliamentNameById($ownerProfile->parliament)}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Kerusi Parlimen</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->parliament_seat != null)
								{{Helper::getParliamentSeatNameById($ownerProfile->parliament_seat)}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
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
					<td class="col-md-4 table-primary">Alamat Surat-Menyurat</td>
					<td>
						@if ($ownerProfile != null)
							<div>
								{{ $ownerProfile->secondary_address_1 ?? $na }}
							</div>
							@if (!empty($ownerProfile->secondary_address_2))
								<div>
									{{ $ownerProfile->secondary_address_2 }}
								</div>
							@endif
							@if (!empty($ownerProfile->secondary_address_3))
								<div>
									{{ $ownerProfile->secondary_address_3 }}
								</div>
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Poskod</td>
					<td>
						@if ($ownerProfile != null)
							{{ $ownerProfile->secondary_postcode ?? $na }}
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Daerah</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->secondary_district != null)
								{{strtoupper(Helper::getCodeMasterNameById($ownerProfile->secondary_district))}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
				<tr>
					<td class="table-primary">Negeri</td>
					<td>
						@if ($ownerProfile != null)
							@if ($ownerProfile->secondary_state != null)
								{{strtoupper(Helper::getCodeMasterNameById($ownerProfile->secondary_state))}}
							@else
								{{$na}}
							@endif
						@else
							{{$noUserProfile}}
						@endif
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
