<?php

namespace App\Http\Controllers\Fa;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\SampleArea;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Audit;
use Illuminate\Support\Str;


class SampleAreaController extends Controller
{

    public function list(Request $request)
    {

        $draf = $this->getSampleAreaStatus("FA_DRAF");
        $tidak_lengkap = $this->getSampleAreaStatus("KDP_TIDAK_LENGKAP");
        $form = SampleArea::with('user')
            ->sortable()
            ->where('created_by', Auth::user()->id)
            ->latest()
            ->paginate(10)
            ->through(function ($item) use ($draf, $tidak_lengkap) {
                if ($item->status_id == $draf || $item->status_id == $tidak_lengkap) {
                    $item->url = route('fa.samplearea.open', ['id' => $item->id]);
                    $item->class = 'fas fa-edit';
                    $item->title = 'kemas-kini';
                } else {
                    $item->url = route('fa.samplearea.view', ['id' => $item->id]);
                    $item->class = "fas fa-eye";
                    $item->title = 'Lihat';
                }

                return $item;
            });

        $data = [
            'form' => $form,
        ];

        return view('app.fa.samplearea', $data);
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function open(Request $request, $id = null)
    {

        $datanegeri = CodeMaster::getCodeMastersByType('state')->sortBy('name')->keyBy('id');;

        $daerah = CodeMaster::getCodeMastersByType('district')->groupBy('parent_id');

        $pengkalan = CodeMaster::getCodeMastersByType('hub')->groupBy('parent_id');

        $negeri = $datanegeri->map(function ($n) use ($daerah, $pengkalan) {

            return [
                'nama' => $n->name,
                'daerah' => $daerah->get($n->id, collect())?->map(function ($d) use ($pengkalan) {
                    return [
                        'id' => $d->id,
                        'name' => $d->name,
                        'pengkalan' => $pengkalan->get($d?->id, collect())->map(function ($p) {
                            return [
                                'id' => $p->id,
                                'name' => $p->name,
                            ];
                        })->values()->toArray(),
                    ];
                })->values()->toArray(),
            ];
        })->toArray();

        $form = SampleArea::where('created_by', Auth::user()->id)->where('id', $id)->first();


        $completed = false;
        if ($form && $form->status_id !== $this->getSampleAreaStatus("FA_DRAF") && $form->status_id !== $this->getSampleAreaStatus("KDP_TIDAK_LENGKAP")) {
            $completed = true;
        }

        $data = [
            'form' => $form,
            'negeri' => $negeri,
            'completed' => $completed,
            'readonly' => false,
        ];

        return view('app.fa.opensamplearea', $data);
    }

    protected function validateNotis(Request $request)
    {
        $today = now()->format('Y-m-d');
        $data = $request->validate([
            'formuuid' => ['required'],
            'negeri' => 'required',
            'daerah' => 'required',
            'pengkalan' => 'required',
            'startdate' => 'required|date',
            'enddate' => 'required|date',
            'tarikhlesen' => ['required', 'date', "after_or_equal:$today"],

            'lokasi' => 'required|array|min:1',
            'lokasi.*' => 'required|string|max:255',

            'peralatan' => 'required|array|min:1',
            'peralatan.*' => 'required|string|max:255',


        ], [
            'negeri.required' => 'Negeri diperlukan.',
            'daerah.required' => 'Daerah diperlukan.',
            'pengkalan.required' => 'Pengkalan diperlukan.',
            'tempohbenih.required' => 'Tempoh benih diperlukan.',
            'tempohbenih.string' => 'Tempoh benih mesti berupa teks.',
            'tarikhlesen.required' => 'Tarikh lesen diperlukan.',
            'tarikhlesen.date' => 'Tarikh lesen mesti format tarikh yang sah.',
            'tarikhlesen.after_or_equal' => 'Tarikh Lesen tidak boleh sebelum hari ini.',

            'lokasi.required' => 'Lokasi diperlukan.',
            'lokasi.array' => 'Lokasi mesti dalam bentuk senarai.',
            'lokasi.min' => 'Sila masukkan sekurang-kurangnya satu lokasi.',
            'lokasi.*.required' => 'Setiap lokasi mesti diisi.',
            'lokasi.*.string' => 'Lokasi mesti berupa teks.',
            'lokasi.*.max' => 'Lokasi tidak boleh melebihi 255 aksara.',

            'peralatan.required' => 'Peralatan diperlukan.',
            'peralatan.array' => 'Peralatan mesti dalam bentuk senarai.',
            'peralatan.min' => 'Sila masukkan sekurang-kurangnya satu peralatan.',
            'peralatan.*.required' => 'Setiap peralatan mesti diisi.',
            'peralatan.*.string' => 'Peralatan mesti berupa teks.',
            'peralatan.*.max' => 'Peralatan tidak boleh melebihi 255 aksara.',

        ]);

        return $data;
    }

    protected function validateLaporan(Request $request)
    {
        $data = $request->validate([
            'formuuid' => ['required'],
            'saiz' => ['required', 'array'],
            'saiz.*' => ['required', 'numeric', 'min:4.0', 'max:10.0'],

            'bilangan' => ['required', 'array'],
            'bilangan.*' => ['required', 'integer', 'min:1'],
            'supporting_doc' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ], [
            'saiz.required' => 'Saiz diperlukan.',
            'saiz.array' => 'Saiz mesti dalam bentuk senarai.',
            'saiz.*.required' => 'Saiz setiap item diperlukan.',
            'saiz.*.numeric' => 'Saiz mesti nombor.',
            'saiz.*.min' => 'Saiz mesti sekurang-kurangnya 4.0.',
            'saiz.*.max' => 'Saiz mesti tidak melebihi 10.0.',

            'bilangan.required' => 'Bilangan diperlukan.',
            'bilangan.array' => 'Bilangan mesti dalam bentuk senarai.',
            'bilangan.*.required' => 'Bilangan setiap item diperlukan.',
            'bilangan.*.integer' => 'Bilangan mesti nombor bulat.',
            'bilangan.*.min' => 'Bilangan mesti sekurang-kurangnya 1.',
            'supporting_doc.mimes' => 'Dokumen sokongan mesti dalam format: PDF, DOC, DOCX, JPG, atau PNG.',
            'supporting_doc.max' => 'Dokumen sokongan tidak boleh melebihi 5MB.',

        ]);

        return $data;
    }

    protected function validatekawasan(Request $request)
    {
        $data = $request->validate([
            'longitude' => ['required', 'array'],
            'longitude.*' => ['required', 'numeric', 'between:-180,180'],

            'latitude' => ['required', 'array'],
            'latitude.*' => ['required', 'numeric', 'between:-90,90'],

            'keluasan' => ['required', 'numeric', 'min:0'],
        ], [
            'longitude.required' => 'Panjang lokasi diperlukan.',
            'longitude.array' => 'Panjang lokasi mesti dalam format senarai.',
            'longitude.*.required' => 'Panjang lokasi setiap item diperlukan.',
            'longitude.*.numeric' => 'Panjang lokasi mesti nombor.',
            'longitude.*.between' => 'Panjang lokasi mesti antara -180 hingga 180.',

            'latitude.required' => 'Lebar lokasi diperlukan.',
            'latitude.array' => 'Lebar lokasi mesti dalam format senarai.',
            'latitude.*.required' => 'Lebar lokasi setiap item diperlukan.',
            'latitude.*.numeric' => 'Lebar lokasi mesti nombor.',
            'latitude.*.between' => 'Lebar lokasi mesti antara -90 hingga 90.',

            'keluasan.required' => 'Keluasan kawasan diperlukan.',
            'keluasan.numeric' => 'Keluasan kawasan mesti nombor.',
            'keluasan.min' => 'Keluasan kawasan mesti sekurang-kurangnya 0.',
        ]);

        return $data;
    }

    //    public function saveopen(Request $request)
    // {


    //     $formid = $request->input('formid');
    //     $formuuid = $request->input('formuuid');

    //     $data = [];
    //     $finished = false;
    //     $status_id = $this->getSampleAreaStatus("FA_DRAF");



    //     if ($formid == "kawasanprojekform") {
    //         $validated = $this->validateKawasan($request);

    //         $longitudes = $validated['longitude'] ?? [];
    //         $latitudes = $validated['latitude'] ?? [];

    //         $location = [];
    //         foreach ($longitudes as $index => $longitude) {
    //             $location[$index] = [
    //                 'longitude' => $longitude,
    //                 'latitude' => $latitudes[$index] ?? null,
    //             ];
    //         }

    //        $data = [
    //     "location" => json_encode($location, JSON_UNESCAPED_UNICODE),
    //     "land_area" => $validated['keluasan'],
    //     "status_id" => $status_id
    //     ];


    //     } else if ($formid == "laporansampelform") {
    //         $validated = $this->validateLaporan($request);

    //         $data = [];

    //         if ($request->hasFile('supporting_doc')) {
    //             $file = $request->file('supporting_doc');
    //             // Store in 'public/supporting_docs'
    //             $filePath = $file->store('supporting_docs', 'public');
    //             // Save the path relative to 'storage'
    //             $data['supporting_doc'] = 'storage/' . $filePath;
    //         }
    //     } else if ($formid == "notisform") {
    //         $validated = $this->validateNotis($request);

    //         $idcm = CodeMaster::getCodeMasterIdByTypeName("hub", $validated['pengkalan']);

    //         if (!$idcm) {
    //             $currentCount = CodeMaster::where('type', 'hub')
    //                 ->where('parent_id', $validated['daerah'])
    //                 ->count();

    //             $cm = new CodeMaster();
    //             $cm->type = 'hub';
    //             $cm->code = $currentCount + 1;
    //             $cm->name = $validated['pengkalan'];
    //             $cm->name_ms = $validated['pengkalan'];
    //             $cm->order = $currentCount + 1;
    //             $cm->parent_id = $validated['daerah'];
    //             $cm->created_by = auth()->id();
    //             $cm->updated_by = auth()->id();
    //             $cm->save();

    //             $idcm = $cm->id;
    //         }

    //         $data = [
    //             'state_id' => $validated['negeri'],
    //             'district_id' => $validated['daerah'],
    //             'hub_id' => $idcm,
    //             'status_id' => $status_id,
    //             'start_date' => $validated['startdate'],
    //             'end_date' => $validated['enddate'],
    //             'issued_date' => $validated['tarikhlesen']
    //         ];

    //         $datalokasi = [];
    //         foreach ($validated['lokasi'] as $lokasi) {
    //             $datalokasi[] = [
    //                 'name' => $lokasi,
    //             ];
    //         }

    //         $dataperalatan = [];
    //         foreach ($validated['peralatan'] as $peralatan) {
    //             $dataperalatan[] = [
    //                 'name' => $peralatan,
    //             ];
    //         }
    //     }

    //     if ($request->input('action_type') == "submit") {
    //         $finished = true;
    //         $status_id = $this->getSampleAreaStatus("FA_HANTAR");
    //         $data['status_id'] = $status_id;
    //     }

    //     $samplearea = SampleArea::updateOrCreate(
    //         ['id' => $formuuid],
    //         $data
    //     );

    //     if ($formid == "notisform" && is_null($samplearea->reference)) {
    //         $count = SampleArea::where('state_id', $samplearea->state_id)
    //             ->where('district_id', $samplearea->district_id)
    //             ->count();

    //         $reference = "DOF." . Str::substr($samplearea->state->name, 0, 3) . "." . Str::substr($samplearea->district->name, 0, 3) . "/" . $count;

    //         $samplearea->update([
    //             "reference" => strtoupper($reference)
    //         ]);
    //     }

    //     $latest = $samplearea->history()->latest()->first();

    //     if (!$latest || $latest->status_id !== $status_id) {
    //         $samplearea->history()->create([
    //             'status_id' => $status_id,
    //         ]);
    //     }

    //     if ($formid == "laporansampelform") {
    //         $existingReports = $samplearea->reports()->get()->keyBy('size');
    //         $newSizes = collect($validated['saiz']);

    //         foreach ($validated['saiz'] as $index => $size) {
    //             $reportData = [
    //                 'size' => $size,
    //                 'frequency' => $validated['bilangan'][$index],
    //             ];

    //             if ($existingReports->has($size)) {
    //                 $existingReports[$size]->update($reportData);
    //             } else {
    //                 $samplearea->reports()->create($reportData);
    //             }
    //         }

    //         $reportsToDelete = $samplearea->reports()
    //             ->whereNotIn('size', $newSizes)
    //             ->get();

    //         foreach ($reportsToDelete as $report) {
    //             $report->delete();
    //         }
    //     } else if ($formid == "notisform") {
    //         $samplearea->area_location()->delete();
    //         $samplearea->area_location()->createMany($datalokasi);

    //         $samplearea->items()->delete();
    //         $samplearea->items()->createMany($dataperalatan);
    //     }

    //     return response()->json([
    //         'id' => $samplearea->id,
    //         'finished' => $finished
    //     ]);


    // }

    public function saveopen(Request $request)
    {
        $formid = $request->input('formid');
        $formuuid = $request->input('formuuid');

        $data = [];
        $finished = false;
        $status_id = $this->getSampleAreaStatus("FA_DRAF"); // ✅ Must return scalar (ID only)

        if ($formid == "kawasanprojekform") {
            $validated = $this->validateKawasan($request);

            $longitudes = $validated['longitude'] ?? [];
            $latitudes = $validated['latitude'] ?? [];

            $location = [];
            foreach ($longitudes as $index => $longitude) {
                $location[$index] = [
                    'longitude' => $longitude,
                    'latitude' => $latitudes[$index] ?? null,
                ];
            }

            $data = [
                "location"   => json_encode($location, JSON_UNESCAPED_UNICODE),
                "land_area"  => $validated['keluasan'],
                "status_id"  => $status_id, // ✅ scalar
            ];
        } else if ($formid == "laporansampelform") {
            $validated = $this->validateLaporan($request);

            $data = [];

            if ($request->hasFile('supporting_doc')) {
                $file = $request->file('supporting_doc');
                $filePath = $file->store('supporting_docs', 'public');
                $data['supporting_doc'] = 'storage/' . $filePath;
            }
        } else if ($formid == "notisform") {
            $validated = $this->validateNotis($request);

            $idcm = CodeMaster::getCodeMasterIdByTypeName("hub", $validated['pengkalan']);

            if (!$idcm) {
                $currentCount = CodeMaster::where('type', 'hub')
                    ->where('parent_id', $validated['daerah'])
                    ->count();

                $cm = new CodeMaster();
                $cm->type = 'hub';
                $cm->code = $currentCount + 1;
                $cm->name = $validated['pengkalan'];
                $cm->name_ms = $validated['pengkalan'];
                $cm->order = $currentCount + 1;
                $cm->parent_id = $validated['daerah'];
                $cm->created_by = auth()->id();
                $cm->updated_by = auth()->id();
                $cm->save();

                $idcm = $cm->id;
            }

            $data = [
                'state_id'    => $validated['negeri'],
                'district_id' => $validated['daerah'],
                'hub_id'      => $idcm,
                'status_id'   => $status_id,
                'start_date'  => $validated['startdate'],
                'end_date'    => $validated['enddate'],
                'issued_date' => $validated['tarikhlesen']
            ];

            $datalokasi = [];
            foreach ($validated['lokasi'] as $lokasi) {
                $datalokasi[] = ['name' => $lokasi];
            }

            $dataperalatan = [];
            foreach ($validated['peralatan'] as $peralatan) {
                $dataperalatan[] = ['name' => $peralatan];
            }
        }

        if ($request->input('action_type') == "submit") {
            $finished = true;
            $status_id = $this->getSampleAreaStatus("FA_HANTAR"); // ✅ scalar
            $data['status_id'] = $status_id;
        }

        // Optional debug: uncomment to verify
        // dd(['status_id' => $status_id, 'data' => $data]);

        $samplearea = SampleArea::updateOrCreate(
            ['id' => $formuuid],
            array_merge($data, [
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ])
        );

        if ($formid == "notisform" && is_null($samplearea->reference)) {
            $count = SampleArea::where('state_id', $samplearea->state_id)
                ->where('district_id', $samplearea->district_id)
                ->count();

            $reference = "DOF." . Str::substr($samplearea->state->name, 0, 3) . "." . Str::substr($samplearea->district->name, 0, 3) . "/" . $count;

            $samplearea->update([
                "reference" => strtoupper($reference)
            ]);
        }

        $latest = $samplearea->history()->latest()->first();

        if (!$latest || $latest->status_id !== $status_id) {
            $samplearea->history()->create([
                'status_id' => $status_id,
            ]);
        }

        if ($formid == "laporansampelform") {
            $existingReports = $samplearea->reports()->get()->keyBy('size');
            $newSizes = collect($validated['saiz']);

            foreach ($validated['saiz'] as $index => $size) {
                $reportData = [
                    'size' => $size,
                    'frequency' => $validated['bilangan'][$index],
                ];

                if ($existingReports->has($size)) {
                    $existingReports[$size]->update($reportData);
                } else {
                    $samplearea->reports()->create($reportData);
                }
            }

            $reportsToDelete = $samplearea->reports()
                ->whereNotIn('size', $newSizes)
                ->get();

            foreach ($reportsToDelete as $report) {
                $report->delete();
            }
        } else if ($formid == "notisform") {
            $samplearea->area_location()->delete();
            $samplearea->area_location()->createMany($datalokasi);

            $samplearea->items()->delete();
            $samplearea->items()->createMany($dataperalatan);
        }

        return response()->json([
            'id' => $samplearea->id,
            'finished' => $finished
        ]);
    }

    




    public function viewopen(Request $request, $id = null)
    {



        $form = SampleArea::where('created_by', Auth::user()->id)->where('id', $id)->first();


        $completed = false;
        if ($form && $form->status_id !== $this->getSampleAreaStatus("FA_DRAF") && $form->status_id !== $this->getSampleAreaStatus("KDP_TIDAK_LENGKAP")) {
            $completed = true;
        }

        $data = [
            'form' => $form,
            'completed' => $completed
        ];

        return view('app.fa.viewsamplearea', $data);
    }

    protected function getSampleAreaStatus($code)
    {
        return CodeMaster::getSingleCodeMasterId('sample_area_open', $code);
    }
}
