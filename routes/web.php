<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/basic-info', function () {
    $applicationType = (object) ['name_ms' => 'Basic Info'];
    $moduleName = (object) ['name' => 'General'];
    return view('basic-info', compact('applicationType', 'moduleName'));
});

Route::get('/borang-lpi', function () {
    $applicationType = (object) ['name_ms' => 'Borang LPI'];
    $moduleName = (object) ['name' => 'General'];
    return view('borang-lpi', compact('applicationType', 'moduleName'));
});

Route::get('/borang-pemeriksaan', function () {
    $applicationType = (object) ['name_ms' => 'Borang Pemeriksaan'];
    $moduleName = (object) ['name' => 'General'];
    return view('borang-pemeriksaan', compact('applicationType', 'moduleName'));
});

Route::get('/PP-GE-01-B/PemeriksaanLPI/lpi-getEquipment', function () {
    $group_id = request('group_id');
    $equipments = [
        1 => ['1' => 'Fishing Rod A', '2' => 'Fishing Rod B'],
        2 => ['3' => 'Fishing Net Large', '4' => 'Fishing Net Small'],
        3 => ['5' => 'Bait Bucket Plastic', '6' => 'Bait Bucket Metal'],
        4 => ['7' => 'Life Jacket Adult', '8' => 'Life Jacket Child'],
        5 => ['9' => 'Anchor Heavy', '10' => 'Anchor Light'],
    ];
    return response()->json($equipments[$group_id] ?? []);
})->name('PP-GE-01-B.PemeriksaanLPI.lpi-getEquipment');

Route::get('/pp-ge-01-a/pegawai/cetak-lesen', function () {
    $applicationType = (object) ['name_ms' => 'Cetak Lesen'];
    $moduleName = (object) ['name' => 'Pegawai'];
    return view('PP_GE_01_A.Pegawai.CetakLesen.index', compact('applicationType', 'moduleName'));
});

Route::get('/pp-ge-01-a/pegawai/cetak-lesen/create', function () {
    $applicationType = (object) ['name_ms' => 'Cetak Lesen'];
    $moduleName = (object) ['name' => 'Pegawai'];
    return view('PP_GE_01_A.Pegawai.CetakLesen.create', compact('applicationType', 'moduleName'));
})->name('PP-GE-01-A.CetakLesen.create');

$pegawaiFolders = [
    'CetakLesen', 'Keputusan', 'KeputusanRayuanPPN', 'LaporanLPI_3', 'LaporanPemeriksaan100',
    'PemeriksaanLPI', 'PemeriksaanLPI_2', 'PengesahanBayaran', 'PengesahanPematuhanPelesenan',
    'PindaTarikh100', 'PindaTarikhJemputan', 'ResitPembayaran', 'SemakanDokumen', 'SemakanDokumen_2',
    'SemakanPengesahan100', 'SemakanUlasan', 'SemakanUlasanFAN', 'SemakanUlasanKCSPTN',
    'SemakanUlasanPPW', 'SerahLesenGeran', 'SokonganUlasan', 'SokonganUlasanKCSPTN'
];

foreach ($pegawaiFolders as $folder) {
    Route::get("/pp-ge-01-a/pegawai/{$folder}", function () use ($folder) {
        $applicationType = (object) ['name_ms' => ucfirst(str_replace('_', ' ', $folder))];
        $moduleName = (object) ['name' => 'Pegawai'];
        return view("PP_GE_01_A.Pegawai.{$folder}.index", compact('applicationType', 'moduleName'));
    })->name("PP-GE-01-A." . str_replace('_', '-', $folder) . ".index");

    Route::get("/pp-ge-01-a/pegawai/{$folder}/create", function () use ($folder) {
        $applicationType = (object) ['name_ms' => ucfirst(str_replace('_', ' ', $folder))];
        $moduleName = (object) ['name' => 'Pegawai'];
        return view("PP_GE_01_A.Pegawai.{$folder}.create", compact('applicationType', 'moduleName'));
    })->name("PP-GE-01-A." . str_replace('_', '-', $folder) . ".create");
}

$pemohonPages = [
    'index', 'create', 'appeal', 'reject', 'create-agreeVesselNumber', 'create-registerInspection',
    'create-uploadNewGA', 'create_suggestInspecttionDate100'
];

foreach ($pemohonPages as $page) {
    $viewName = $page;
    $cleanName = $page;
    if (strpos($page, 'create') === 0) {
        $cleanName = str_replace(['create-', 'create_'], '', $page);
    }
    $route = Route::get("/pp-ge-01-a/pemohon/{$page}", function () use ($viewName) {
        $applicationType = (object) ['name_ms' => 'Default Application'];
        $moduleName = (object) ['name' => 'Pemohon'];
        return view("PP_GE_01_A.Pemohon.{$viewName}", compact('applicationType', 'moduleName'));
    })->name("PP-GE-01-A.Permohonan.{$cleanName}");
}

Route::get('/inspection/{id}', function ($id) {
    $applicationType = (object) ['name_ms' => 'Inspection ' . $id];
    $moduleName = (object) ['name' => 'Inspection'];
    return view('borang-lpi', compact('applicationType', 'moduleName'));
});
