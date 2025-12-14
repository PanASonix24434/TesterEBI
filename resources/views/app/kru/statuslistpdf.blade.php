<!DOCTYPE html>
<html lang="{{-- str_replace('_', '-', app()->getLocale()) --}}">
	<head>
	    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<title>kru_app_status_list_{{$app->reference_number}}.pdf</title>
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
					<div class="row">
						<table>
							<tr>
								<td><b>Jenis Permohonan<b></td>
								<td>:</td>
								<td>{{ App\Models\Kru\KruApplicationType::find($app->kru_application_type_id)->name }}</td>
							</tr>
							<tr>
								<td><b>No Rujukan<b></td>
								<td>:</td>
								<td>{{ $app->reference_number }}</td>
							</tr>
							<tr>
								<td><b>Pejabat Permohonan<b></td>
								<td>:</td>
								<td>{{ $app->entity_id != null ? strtoupper(Helper::getEntityNameById($app->entity_id)) : '' }}</td>
							</tr>
							<tr>
								<td><b>Tarikh Permohonan<b></td>
								<td>:</td>
								<td>{{  $app->submitted_at!=null ? $app->submitted_at->format('d/m/Y h:i:s A') : '' }}</td>
							</tr>
						</table>
					</div>
					<br/>
					<div class="row">
						<table class="bordered-table">
							@if ($logs->isNotEmpty())
								@foreach ($logs as $log)
									@php
										$userlog = App\Models\User::find($log->created_by);
										$roles = $userlog->roles;
									@endphp
									<tr>
										<td style="width: 20%;">
											<div><small><b>{{$log->name}}</b></small></div>
											<hr/>
											<div><small><b>{{$userlog->roles->sortBy('name')->pluck('name')->implode(', ')}}</b></small></div>
										</td>
										<td style="vertical-align: top;">
      										<div class="flex-container">
												<small><b>{{Helper::getCodeMasterNameById($log->kru_application_status_id)}}</b></small>
												<small>{{$log->created_at->format('d/m/Y h:i:s A')}}</small>
											</div>
											<br/>
											<div><small>{{$log->remark}}</small></div>
										</td>
									</tr>
								@endforeach
							@else
								<tr>
									<td>-Tiada Status-</th>
								</tr>
							@endif
						</table>
					</div>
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