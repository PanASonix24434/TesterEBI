<!DOCTYPE html>
<html lang="{{-- str_replace('_', '-', app()->getLocale()) --}}">
	<head>
	    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<title>landing_summary_{{$user->username}}_{{$year}}_{{$month}}.pdf'</title>
		<style type="text/css">
	        .page-break {
	            page-break-after: always;
	        }

	        .section {
	            page-break-inside: avoid;
	        }

	        @page { margin: 50px 100px; }

			/* Bootstrap Style */
	        body {
	        	margin: 0px;
	        	font-family: Arial, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
	        	/* font-size: 1rem; */
				font-size: 14px;
	        	font-weight: 400;
	        	line-height: 1.2;
	        	color: #212529;
	        	text-align: left;
	        	background-color: #fff;
	        }

			.bordered-table {
				border-collapse: collapse;
				width: 100%; /* Optional: Make the table full-width */
			}

			.bordered-table th,
			.bordered-table td {
				border: 1px solid #000;
				padding: 8px; /* Optional: Add space inside cells */
				text-align: left; /* Optional: Align content */
			}
			.flex-container {
				display: flex;
				justify-content: space-between;
				width: 100%; /* Optional: ensures the container fills the cell */
			}
	    </style>
	</head>
	<body>
		<div>
			<div class="card card-info">
				<div class="card-body">
					<div class="row" style="text-align: center;">
						<b>RINGKASAN MAKLUMAT PENDARATAN</b>
					</div>
					<br/>
					<div class="row">
						<table style="width: 100%;">
							<tr>
								<td><b>Pemohon<b></td>
								<td>:</td>
								<td>{{ strtoupper($user->name) }}</td>
							</tr>
							<tr>
								<td><b>No. Kad Pengenalan<b></td>
								<td>:</td>
								<td>{{ $user->username }}</td>
							</tr>
							<tr>
								<td><b>Pejabat Permohonan<b></td>
								<td>:</td>
								<td>{{ $monthly->entity_id != null ? strtoupper(Helper::getEntityNameById($monthly->entity_id)) : '' }}</td>
							</tr>
							<tr>
								<td><b>Tarikh Permohonan<b></td>
								<td>:</td>
								<td>{{  $monthly->submitted_at!=null ? $monthly->submitted_at->format('d/m/Y h:i:s A') : '' }}</td>
							</tr>
						</table>
					</div>
					<br/>
					<div class="row">
						<table style="width: 100%;">
							<tr>
								<td style="width: 20%;"></td>
								<td style="width: 5%;"></td>
								<td style="width: 25%;"></td>
								<td style="width: 20%;"></td>
								<td style="width: 5%;"></td>
								<td style="width: 25%;"></td>
							</tr>
							<tr>
								<td><b>Tahun<b></td>
								<td>:</td>
								<td>{{ $year }}</td>
								<td><b>Bulan<b></td>
								<td>:</td>
								<td>{{ $month }}</td>
							</tr>
							<tr>
								<td><b>Hari Operasi<b></td>
								<td>:</td>
								<td>{{ $operatedDays }}</td>
								<td><b>Jumlah Pendaratan(Kg)<b></td>
								<td>:</td>
								<td>{{ $totalLanding }}</td>
							</tr>
						</table>
					</div>
					@if ($data->isNotEmpty())
						@foreach ($data as $sD)
							<br/>
							<hr/>
							<div class="row">
								<b>SENARAI SPESIES: {{ $sD->location }}, {{ $sD->district }}</b>
							</div>
							<br/>
							<div class="row">
								<div class="col-md-12">
									<table class="bordered-table">
										<thead>
											<tr>
												<th>Spesies</th>
												<th style="width: 20%;">Jumlah Berat (KG)</th>
												<th style="width: 20%;">Jumlah Harga (RM)</th>
											</tr>
										</thead>
										<tbody id="listSpecies">
											@if (!$sD->species->isEmpty())
												@foreach ($sD->species as $sps)
													<tr>
														<td>{{ $sps->speciesName }}</td>
														<td>{{ $sps->totalWeight }}</td>
														<td>{{ $sps->totalPrice }}</td>
													</tr>
												@endforeach
											@else
												<tr>
													<td colspan="3">-</td>
												</tr>
											@endif
										</tbody>
									</table>
								</div>
							</div>
						@endforeach
					@endif
				</div>
			</div>
		</div>
		<!-- <div class="page-break"></div> -->
		<script type="text/php">
	        if (isset($pdf)) {
	            $x = 570; // potrait: 570, landscape: 815
	            $y = 815; // potrait: 815, landscape: 570
	            //$text = "{PAGE_NUM}/{PAGE_COUNT}";
				$text = "";
	            $font = null;
	            $size = 9;
	            $color = array(0,0,0);
	            $word_space = 0.0; // default
	            $char_space = 0.0; // default
	            $angle = 0.0; // default
	            $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
	        }
	    </script>
	</body>
</html>