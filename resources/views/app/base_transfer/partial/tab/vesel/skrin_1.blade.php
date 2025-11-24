<!-- Maklumat Vesel -->
<div class="row">
	<h5 class="fw-bold mb-0">Maklumat Vesel</h5>
	<small class="text-muted">Senarai vesel yang dimiliki oleh pemohon</small>
	<hr>

	<div class="border rounded p-1">
		<table class="table table-borderless">
			<thead class="table-primary">
				<tr>
					<th scope="col">Bil.</th>
					<th scope="col">No. Pendaftaran Vesel</th>
					<th scope="col">Nama Vesel</th>
					<th scope="col">Jenis Vesel</th>
					<th scope="col">Tahun Dibina</th>
					<th scope="col">Status</th>
					<th scope="col">Tindakan</th>
				</tr>
			</thead>
			<tbody>
				@if ($allVessel->isNotEmpty())
					@foreach ($allVessel as $v)
						<tr>
							<td>{{ $loop->index + 1 }}</td>
							<td>{{ $v->registration_no }}</td>
							<td>{{ $v->registration_no }}</td>
							<td> - </td>
							<td> - </td>
							<td>
								@if ($v->is_active)
									<span class="badge bg-success">Aktif</span>
								@else
									<span class="badge bg-secondary">Tidak Aktif</span>
								@endif
							</td>
							<td>
								<button class="btn btn-primary btn-sm" onclick="window.open('/vessel/1', '_blank')">
									Lihat Butiran
								</button>
							</td>
						</tr>
					@endforeach
				@else
					<tr>
						<td colspan="7" style="text-align: center;">-Tiada Vesel-</td>
					</tr>
				@endif
				<!-- <tr>
					<td>1</td>
					<td>VES1234</td>
					<td>Sri Laut 1</td>
					<td>Bot Pukat Tunda</td>
					<td>2018</td>
					<td><span class="badge bg-success">Aktif</span></td>
					<td>
						<button class="btn btn-primary btn-sm" onclick="window.open('/vessel/1', '_blank')">
						Lihat Butiran
						</button>
					</td>
				</tr>
				<tr>
					<td>2</td>
					<td>VES5678</td>
					<td>Sri Laut 2</td>
					<td>Bot Pukat Jerut</td>
					<td>2020</td>
					<td><span class="badge bg-success">Aktif</span></td>
					<td>
						<button class="btn btn-primary btn-sm" onclick="window.open('/vessel/2', '_blank')">
						Lihat Butiran
						</button>
					</td>
				</tr>
				<tr>
					<td>3</td>
					<td>VES9012</td>
					<td>Sri Laut 3</td>
					<td>Sampan</td>
					<td>2015</td>
					<td><span class="badge bg-secondary">Tidak Aktif</span></td>
					<td>
						<button class="btn btn-primary btn-sm" onclick="window.open('/vessel/3', '_blank')">
						Lihat Butiran
						</button>
					</td>
				</tr> -->
			</tbody>
		</table>
	</div>
</div>
