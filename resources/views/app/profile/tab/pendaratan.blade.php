<div class="tab-pane fade" id="pendaratan" role="tabpanel">
    <div class="row">
        <div class="col-12">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ $tab['pendaratan']['description'] }}</h4>
                </div>
                <br>

               
                    <!-- <div class="mb-4 text-left">  
                    <a href="{{ route('profile.pilihCara', $vessel->id) }}" class="btn btn-primary btn-sm"><span class="hidden-xs"> Tambah</span></a>

                    </div> -->

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
               
                
                @if($vessel->kategori_vessel == 'Laut')
                <div class="table-responsive">
                    <table class="table table-centered text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Bil.</th>
                                <th scope="col">Pelayaran No.</th>
                                <th scope="col">Bagi Bulan</th> 
                                <th scope="col">Jumlah Hari di Laut</th>
                                <th scope="col">Tarikh & Masa (Berlepas)</th>
                                <th scope="col">Tarikh & Masa (Balik/Tiba)</th>
                                <th scope="col">Purata Masa Sekali Memukat</th>
                                <th scope="col">Dokumen</th> 
                                
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaratan as $pendaratan_item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pendaratan_item->pelayaran_no ?? 'Tiada' }}</td>
                                    <td>{{ $pendaratan_item->bulan ?? 'Tiada' }}</td>
                                    <td>{{ $pendaratan_item->jumlah_hari_di_laut ?? 'Tiada' }}</td>
                                    <td>{{isset($pendaratan_item->tarikh_masa_berlepas)  ? \Carbon\Carbon::parse($pendaratan_item->tarikh)->format('d-m-Y H:i') : 'Tiada' }}</td>
                                    <td>{{ isset($pendaratan_item->tarikh_masa_tiba ) ? \Carbon\Carbon::parse($pendaratan_item->tarikh)->format('d-m-Y H:i') : 'Tiada' }}</td>
                                    <td>{{ $pendaratan_item->purata_masa_memukat ?? 'Tiada' }}</td>
                                    <td>{{ $pendaratan_item->dokumen_nama ?? 'Tiada' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tiada Rekod</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @endif

                @if($vessel->kategori_vessel == 'Darat Tiada Vesel' || $vessel->kategori_vessel == 'Darat')
                <div class="row">
                    
                    <div class="col-sm-6">
                         <div class="form-group">
                            <label class="col-form-label">Minggu :</label>
                            <input type="text" class="form-control" value="Jun 2025 (1 - 7)" readonly>
                        </div>
                    </div>
                </div>
                <br/>
                <div class="row">
                    <div class="col-sm table-responsive">
                        <table class="table table-bordered" style="text-align: center">
                            <thead>
                                <tr>
                                    <th>Hari</th>
                                    <th>Aktiviti</th>
                                    <th>Masa</th>
                                    <th>Negeri</th>
                                    <th>Daerah</th>
                                    <th>Jenis Perairan</th>
                                    <th>Nama Tempat (Kg./Kawasan)</th>
                                    <th>Peralatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ( $landingInfos as $li )
                                    @php
                                        $landingActivities = App\Models\LandingDeclaration\LandingInfoActivity::where('landing_info_id',$li->id)->orderBy('time')->get();
                                        $row = $landingActivities->count();
                                    @endphp
                                    <tr>
                                        <td rowspan="{{ $row + 1 }}">
                                            <div>
                                                <b>{{ Carbon\Carbon::parse($li->landing_date)->locale('ms')->isoFormat('dddd') }}</b>
                                            </div>
                                            <div>
                                                {{ optional($li->landing_date)->format('d-m-Y') }}
                                            </div>
                                        </td>
                                        @if ($row > 0)
                                            <td>
                                                {{$landingActivities[0]->landing_activity_type_id != null ? App\Models\LandingDeclaration\LandingActivityType::find($landingActivities[0]->landing_activity_type_id)->name  : '' }}
                                                <form method="post" action="{{ route('landingdeclaration.application.deleteActivity',$landingActivities[0]->id) }}"> 
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="{{ route('landingdeclaration.application.editWeekEditActivity', $landingActivities[0]->id) }}" class="btn btn-warning btn-sm" title="Kemaskini"><i class="fas fa-edit"></i></a>
                                                    <button type="submit" onclick="return confirm($('<span>Padam Aktiviti?</span>').text())" class="btn btn-danger btn-sm" title="Padam"><i class="fas fa-trash"></i>
                                                </form>
                                            </td>
                                            <td>{{$landingActivities[0]->time}}</td>
                                            <td>{{$landingActivities[0]->state_id != null ? Helper::getCodeMasterNameById($landingActivities[0]->state_id)  : ''}}</td>
                                            <td>{{$landingActivities[0]->district_id != null ? Helper::getCodeMasterNameById($landingActivities[0]->district_id)  : ''}}</td>
                                            <td>{{$landingActivities[0]->landing_water_type_id ? App\Models\LandingDeclaration\LandingWaterType::find($landingActivities[0]->landing_water_type_id)->name  : '' }} </td>
                                            <td>{{$landingActivities[0]->location_name}}</td>
                                            <td>{{$landingActivities[0]->equipment}}</td>
                                        @else
                                            <td colspan="7">
                                                <a href="{{ route('landingdeclaration.application.editWeekAddActivity', $li->id) }}" class="btn btn-secondary btn-sm" title="tambah"><i class="fas fa-plus"></i></a>
                                            </td>
                                        @endif
                                    </tr>
                                    @if ($row>0)
                                        @for ( $i=1;$i<$row;$i++)
                                            <tr>
                                                <td>
                                                    {{$landingActivities[$i]->landing_activity_type_id != null ? App\Models\LandingDeclaration\LandingActivityType::find($landingActivities[$i]->landing_activity_type_id)->name  : '' }}
                                                    <form method="post" action="{{ route('landingdeclaration.application.deleteActivity',$landingActivities[$i]->id) }}"> 
                                                        @csrf
                                                        @method('DELETE')
                                                        <a href="{{ route('landingdeclaration.application.editWeekEditActivity', $landingActivities[$i]->id) }}" class="btn btn-warning btn-sm" title="Kemaskini"><i class="fas fa-edit"></i></a>
                                                        <button type="submit" onclick="return confirm($('<span>Padam Aktiviti?</span>').text())" class="btn btn-danger btn-sm" title="Padam"><i class="fas fa-trash"></i>
                                                    </form>
                                                </td>
                                                <td>{{$landingActivities[$i]->time}}</td>
                                                <td>{{$landingActivities[$i]->state_id != null ? Helper::getCodeMasterNameById($landingActivities[$i]->state_id)  : ''}}</td>
                                                <td>{{$landingActivities[$i]->district_id != null ? Helper::getCodeMasterNameById($landingActivities[$i]->district_id)  : ''}}</td>
                                                <td>{{$landingActivities[$i]->landing_water_type_id ? App\Models\LandingDeclaration\LandingWaterType::find($landingActivities[$i]->landing_water_type_id)->name  : '' }} </td>
                                                <td>{{$landingActivities[$i]->location_name}}</td>
                                                <td>{{$landingActivities[$i]->equipment}}</td>
                                            </tr>
                                        @endfor
                                        <tr>
                                            <td colspan="7">
                                                <a href="{{ route('landingdeclaration.application.editWeekAddActivity', $li->id) }}" class="btn btn-secondary btn-sm" title="Tambah"><i class="fas fa-plus"></i></a>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tiada Rekod</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <br />
                @endif
                                    
                              



                <div class="d-flex justify-content-center mt-4">
                    <a href="javascript:history.back()" class="btn btn-outline-white btn-sm me-2">
                        Kembali <i class="icon-xxs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
