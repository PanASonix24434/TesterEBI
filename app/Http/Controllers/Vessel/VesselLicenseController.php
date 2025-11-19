<?php

namespace App\Http\Controllers\Vessel;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\ProfilVessel\Pangkalan;
use App\Models\VesselAuditedFinancialStatement;
use App\Models\VesselBankStatement;
use App\Models\VesselCompanyAssets;
use App\Models\VesselLicenseApplication;
use App\Models\VesselLicenseApplicationTrail;
use App\Models\VesselLicenseBank;
use App\Models\VesselLicenseBeneficialOwner;
use App\Models\VesselLicenseDirector;
use App\Models\VesselLicenseDocument;
use App\Models\VesselLicenseInterview;
use App\Models\VesselLicenseShareholder;
use App\Models\VesselLicenseVessel;
use App\Models\VesselRegistered;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\VesselApplicationReview;

use App\Models\Procurement;
use Helper;

use App\Models\Entity;

use Barryvdh\DomPDF\Facade\Pdf;

class VesselLicenseController extends Controller
{
    public function index()
    {
        $applications = VesselLicenseApplication::withCount(['vessels', 'registeredVessels'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('app.vessel_license_applicant.list', compact('applications'));
    }

    public function create()
    {
        $states = CodeMaster::where('type', 'state')
            ->orderBy('name')
            ->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')
            ->orderBy('name')
            ->pluck('name', 'id');

        return view('app.vessel_license_applicant.create', compact(['states', 'districts']));
    }

    public function newApplication(Request $request)
    {
        try {
            $validated = $this->validateApplication($request);
        } catch (ValidationException $e) {
            Log::alert('Validation failed in newApplication:', $e->errors());
            return redirect()->back()->withErrors($e->errors())->withInput();
        }
        Log::info($request->all());
        try {
            DB::beginTransaction();

            $application = VesselLicenseApplication::create([
                'user_id' => Auth::id(),
                'vessel_owner_name' => $validated['applicant_name'] ?? null,
                'vessel_company_name' => $validated['company_name'] ?? null,
                'office_email' => $validated['business_email'] ?? null,
                'current_address' => $validated['registered_address'] ?? null,
                'company_address' => $validated['business_address'] ?? null,
                'is_address_same' => $validated['is_business_address_same'] == 1 ? 1 : 0,
                'postcode' => $validated['postcode'] ?? null,
                'district' => $validated['district'] ?? null,
                'city' => $validated['city'] ?? null,
                'company_postcode' => $validated['business_postcode'] ?? null,
                'company_district' => $validated['business_district'] ?? null,
                'company_city' => $validated['business_city'] ?? null,
                'ownership_category' => $validated['ownership_category'] ?? null,
                'is_bumiputera' => $validated['is_bumiputera'] ?? null,
                'mobile_no' => $validated['mobile_no'] ?? null,
                'office_no' => $validated['office_no'] ?? null,
                'fax_no' => $validated['fax_no'] ?? null,
                'applicant_email' => $validated['applicant_email'] ?? null,
                'company_reg_no' => $validated['company_reg_no'] ?? null,
                'company_reg_date' => $validated['company_reg_date'] ?? null,
                'company_expiry_date' => $validated['company_expiry_date'] ?? null,
                'company_status' => $validated['company_status'] ?? null,
                'is_involve_in_industries' => $validated['is_involve_in_industries'] ?? null,
                'total_registered_vessels' => $validated['total_registered_vessels'] ?? null,
                'involved_industries' => $validated['involved_industries'] ?? null,
                'industry_other' => $validated['industry_other'] ?? null,
                'txn_status' => $validated['transaction_status'] == 1 ? 1 : 0,
                'stage' => 2,
                'status' => 0,
                'estimated_project_cost' => 0,
                'accepted_modal' => $validated['accepted_modal'] ?? null,
                'paid_modal' => $validated['paid_modal'] ?? null,
                'business_type' => $validated['jenis_perniagaan'] ?? null,
            ]);

            foreach ($validated['shareholder_name'] ?? [] as $i => $name) {
                VesselLicenseShareholder::create([
                    'vessel_license_app_id' => $application->id,
                    'name' => $name ?? null,
                    'ic_no' => $validated['shareholder_ic_no'][$i] ?? null,
                    'is_citizen' => $validated['shareholder_citizenship_status'][$i] == 'warganegara' ? 1 : 0,
                    'share_value_rm' => $validated['shareholder_share_value_rm'][$i] ?? null,
                    'share_percentage' => $validated['shareholder_share_percentage_new'][$i] ?? null,
                ]);
            }

            foreach ($validated['director_name'] ?? [] as $i => $name) {
                VesselLicenseDirector::create([
                    'vessel_license_app_id' => $application->id,
                    'name' => $name ?? null,
                    'ic_no' => $validated['director_ic_no'][$i] ?? null,
                ]);
            }

            foreach ($validated['beneficial_name'] ?? [] as $i => $name) {
                VesselLicenseBeneficialOwner::create([
                    'vessel_license_app_id' => $application->id,
                    'name' => $name ?? null,
                    'ic_no' => $validated['beneficial_ic_no'][$i] ?? null,
                ]);
            }

            foreach ($validated['vessel_no'] ?? [] as $i => $regNo) {
                VesselRegistered::create([
                    'vessel_license_app_id' => $application->id,
                    'vessel_reg_no' => $regNo ?? null,
                    'zone' => $validated['vessel_zone'][$i] ?? null,
                ]);
            }

            $aset_tahun = $validated['aset_tahun'] ?? [];
            $aset_jenis = $validated['aset_jenis'] ?? [];
            $aset_jumlah = $validated['aset_jumlah'] ?? [];

            $asetData = [];

            foreach ($aset_tahun as $i => $year) {
                $asetData[$year] = [
                    'year' => $year,
                    'asset_type' => $aset_jenis[$i] ?? null,
                    'asset_amount' => $aset_jumlah[$i] ?? null,
                ];
            }

            ksort($asetData);

            foreach ($asetData as $data) {
                VesselCompanyAssets::create([
                    'vessel_license_app_id' => $application->id,
                    'year' => $data['year'],
                    'asset_type' => $data['asset_type'],
                    'asset_amount' => $data['asset_amount'],
                ]);
            }

            foreach ($validated['penyata_tahun'] ?? [] as $i => $year) {
                VesselAuditedFinancialStatement::create([
                    'vessel_license_app_id' => $application->id,
                    'year' => $year ?? null,
                    'profit_loss_amount' => $validated['penyata_untung_rugi'][$i] ?? null,
                ]);
            }

            foreach ($validated['bank_name'] ?? [] as $bIndex => $bankName) {
                $bank = VesselLicenseBank::create([
                    'vessel_license_app_id' => $application->id,
                    'bank_name' => $bankName ?? null,
                ]);

                foreach (($validated['month'][$bIndex] ?? []) as $sIndex => $month) {
                    VesselBankStatement::create([
                        'vessel_bank_id' => $bank->id,
                        'month' => $month ?? null,
                        'debit' => $validated['debit'][$bIndex][$sIndex] ?? 0,
                        'credit' => $validated['credit'][$bIndex][$sIndex] ?? 0,
                        'closing_balance' => $validated['closing_balance'][$bIndex][$sIndex] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('kpv0102.permohonanLesenVesel.step2', ['id' => $application->id])
                ->with('success', 'Maklumat permohonan berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return redirect()->back()->with('error', 'Ralat berlaku semasa menyimpan maklumat permohonan.');
        }
    }

    public function applicationInfo(Request $request)
    {
        $id = $request->query('id');
        $application = VesselLicenseApplication::with([
            'vessels',
        ])->findOrFail($id);

        return view('app.vessel_license_applicant.edit-stage-2', compact(['application']));
    }

    public function editStep1(Request $request)
    {
        $id = $request->query('id');
        $states = CodeMaster::where('type', 'state')
            ->orderBy('name')
            ->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')
            ->orderBy('name')
            ->pluck('name', 'id');
        $application = VesselLicenseApplication::with([
            'shareholders',
            'directors',
            'beneficialOwners',
            'vessels',
            'registeredVessels',
            'banks.statements',
            'assets',
            'financialStatements',
            'documents',
        ])->findOrFail($id);
        Log::info($application);

        return view('app.vessel_license_applicant.edit-stage-1', compact(['application', 'states', 'districts']));
    }

    public function editApplicationStage1(Request $request)
    {
        $id = $request->query('id');
        $application = VesselLicenseApplication::findOrFail($id);

        if (! in_array($application->status, [0, 3])) {
            return redirect()->back()->with('error', 'Permohonan tidak boleh diubah.');
        }

        try {
            $validated = $this->validateApplication($request);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        try {
            DB::beginTransaction();

            $application->update([
                'vessel_owner_name' => $validated['applicant_name'] ?? null,
                'vessel_company_name' => $validated['company_name'] ?? null,
                'office_email' => $validated['business_email'] ?? null,
                'current_address' => $validated['registered_address'] ?? null,
                'company_address' => $validated['business_address'] ?? null,
                'is_address_same' => ($validated['is_business_address_same'] ?? 0) == 1 ? 1 : 0,
                'postcode' => $validated['postcode'] ?? null,
                'district' => $validated['district'] ?? null,
                'city' => $validated['city'] ?? null,
                'company_postcode' => $validated['business_postcode'] ?? null,
                'company_district' => $validated['business_district'] ?? null,
                'company_city' => $validated['business_city'] ?? null,
            //    'ownership_category' => $validated['ownership_category'] ?? null,
                'is_bumiputera' => $validated['is_bumiputera'] ?? null,
                'mobile_no' => $validated['mobile_no'] ?? null,
                'office_no' => $validated['office_no'] ?? null,
                'fax_no' => $validated['fax_no'] ?? null,
                'applicant_email' => $validated['applicant_email'] ?? null,
                'company_reg_no' => $validated['company_reg_no'] ?? null,
                'company_reg_date' => $validated['company_reg_date'] ?? null,
                'company_expiry_date' => $validated['company_expiry_date'] ?? null,
                'company_status' => $validated['company_status'] ?? null,
                'is_involve_in_industries' => $validated['is_involve_in_industries'] ?? null,
                'total_registered_vessels' => $validated['total_registered_vessels'] ?? null,
                'involved_industries' => $validated['involved_industries'] ?? null,
                'industry_other' => $validated['industry_other'] ?? null,
                'txn_status' => ($validated['transaction_status'] ?? 0) == 1 ? 1 : 0,
                'stage' => 2,
                'status' => $application->status,
                'estimated_project_cost' => $validated['estimated_project_cost'] ?? 0,
                'accepted_modal' => $validated['accepted_modal'] ?? null,
                'paid_modal' => $validated['paid_modal'] ?? null,
                'business_type' => $validated['jenis_perniagaan'] ?? null,
            ]);

            $application->shareholders()->delete();
            foreach ($validated['shareholder_name'] ?? [] as $i => $name) {
                $application->shareholders()->create([
                    'name' => $name ?? null,
                    'ic_no' => $validated['shareholder_ic_no'][$i] ?? null,
                    'is_citizen' => ($validated['shareholder_citizenship_status'][$i] ?? '') == 'warganegara' ? 1 : 0,
                    'share_value_rm' => $validated['shareholder_share_value_rm'][$i] ?? null,
                    'share_percentage' => $validated['shareholder_share_percentage_new'][$i] ?? null,
                ]);
            }

            $application->directors()->delete();
            foreach ($validated['director_name'] ?? [] as $i => $name) {
                $application->directors()->create([
                    'name' => $name ?? null,
                    'ic_no' => $validated['director_ic_no'][$i] ?? null,
                ]);
            }

            $application->beneficialOwners()->delete();
            foreach ($validated['beneficial_name'] ?? [] as $i => $name) {
                $application->beneficialOwners()->create([
                    'name' => $name ?? null,
                    'ic_no' => $validated['beneficial_ic_no'][$i] ?? null,
                ]);
            }

            $application->registeredVessels()->delete();
            foreach ($validated['vessel_no'] ?? [] as $i => $regNo) {
                $application->registeredVessels()->create([
                    'vessel_reg_no' => $regNo ?? null,
                    'zone' => $validated['vessel_zone'][$i] ?? null,
                ]);
            }

            $application->assets()->delete();
            foreach ($validated['aset_tahun'] ?? [] as $i => $year) {
                $application->assets()->create([
                    'year' => $year,
                    'asset_type' => $validated['aset_jenis'][$i] ?? null,
                    'asset_amount' => $validated['aset_jumlah'][$i] ?? null,
                ]);
            }

            $application->financialStatements()->delete();
            foreach ($validated['penyata_tahun'] ?? [] as $i => $year) {
                $application->financialStatements()->create([
                    'year' => $year,
                    'profit_loss_amount' => $validated['penyata_untung_rugi'][$i] ?? null,
                ]);
            }

            $application->banks()->delete();
            foreach ($validated['bank_name'] ?? [] as $bIndex => $bankName) {
                $bank = $application->banks()->create([
                    'bank_name' => $bankName ?? null,
                ]);

                foreach ($validated['month'][$bIndex] ?? [] as $sIndex => $month) {
                    $bank->statements()->create([
                        'month' => $month ?? null,
                        'debit' => $validated['debit'][$bIndex][$sIndex] ?? 0,
                        'credit' => $validated['credit'][$bIndex][$sIndex] ?? 0,
                        'closing_balance' => $validated['closing_balance'][$bIndex][$sIndex] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('kpv0102.permohonanLesenVesel.step2', ['id' => $application->id])
                ->with('success', 'Maklumat permohonan berjaya dikemaskini.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return redirect()->back()->with('error', 'Ralat berlaku semasa mengemaskini maklumat permohonan.');
        }
    }

    public function editApplicationStage2(Request $request)
    {
        Log::info($request->all());
        $id = $request->query('id');
        $application = VesselLicenseApplication::find($id);

        if (! in_array($application->status, [0, 3])) {
            return redirect()->back()->with('error', 'Permohonan tidak boleh diubah.');
        }
        try {
            $request->validate([
                'estimated_project_cost' => ['required', 'integer'],
                'total_registered_vessels' => ['required', 'integer', 'min:1'],
                'source_of_fund' => ['required'],
                'is_vessel_same_location' => ['required'],
                'vessels' => ['required', 'array'],
            ]);

            foreach ($request->input('vessels') as $index => $vessel) {
                $acqType = $vessel['acquisition_type'] ?? null;

                if (in_array($acqType, ['Bina baru dalam negara', 'Bina baru luar negara'])) {
                    $request->validate([
                        "vessels.$index.acquisition_type" => ['nullable', 'string'],
                        "vessels.$index.location" => ['nullable', 'string'],
                        "vessels.$index.request_equipment_group" => ['nullable', 'string'],
                        "vessels.$index.shipyard_state" => ['nullable', 'string'],
                        "vessels.$index.shipyard_name" => ['nullable', 'string'],
                        "vessels.$index.shipyard_district" => ['nullable', 'string'],
                        "vessels.$index.shipyard_address" => ['nullable', 'string'],
                        "vessels.$index.shipyard_postcode" => ['nullable', 'string'],
                        "vessels.$index.shipyard_country" => ['nullable', 'string'],
                        "vessels.$index.skin_type" => ['nullable', 'string'],
                        "vessels.$index.vessel_length" => ['nullable', 'numeric'],
                        "vessels.$index.vessel_width" => ['nullable', 'numeric'],
                        "vessels.$index.vessel_depth" => ['nullable', 'numeric'],
                        "vessels.$index.vessel_load" => ['nullable', 'numeric', 'min:70'],
                        "vessels.$index.vessel_load_gt" => ['nullable', 'numeric'],
                        "vessels.$index.engine_brand" => ['nullable', 'string'],
                        "vessels.$index.engine_type" => ['nullable', 'string'],
                        "vessels.$index.engine_model" => ['nullable', 'string'],
                        "vessels.$index.engine_power" => ['nullable', 'numeric'],
                        "vessels.$index.engine_no" => ['nullable', 'string'],
                        "vessels.$index.vessel_base_name" => ['nullable', 'string'],
                        "vessels.$index.vessel_base_district" => ['nullable', 'string'],
                        "vessels.$index.vessel_base_city" => ['nullable', 'string'],
                        "vessels.$index.fishing_area" => ['nullable', 'string'],
                    ]);
                }

                if (in_array($acqType, ['Terpakai tempatan', 'Terpakai luar negara'])) {
                    $request->validate([
                        "vessels.$index.acquisition_type" => ['nullable', 'string'],
                        "vessels.$index.location" => ['nullable', 'string'],
                        "vessels.$index.is_registered" => ['nullable', 'boolean'],
                        "vessels.$index.vessel_reg_no" => ['nullable', 'string'],
                        "vessels.$index.vessel_state_reg" => ['nullable', 'string'],
                        "vessels.$index.vessel_location" => ['nullable', 'string'],
                        "vessels.$index.vessel_state" => ['nullable', 'string'],
                        "vessels.$index.vessel_country" => ['nullable', 'string'],
                        "vessels.$index.request_equipment_group" => ['nullable', 'string'],
                        "vessels.$index.skin_type" => ['nullable', 'string'],
                        "vessels.$index.vessel_length" => ['nullable', 'numeric'],
                        "vessels.$index.vessel_width" => ['nullable', 'numeric'],
                        "vessels.$index.vessel_depth" => ['nullable', 'numeric'],
                        "vessels.$index.vessel_load" => ['nullable', 'numeric', 'min:70'],
                        "vessels.$index.vessel_load_gt" => ['nullable', 'numeric'],
                        "vessels.$index.engine_brand" => ['nullable', 'string'],
                        "vessels.$index.engine_type" => ['nullable', 'string'],
                        "vessels.$index.engine_model" => ['nullable', 'string'],
                        "vessels.$index.engine_power" => ['nullable', 'numeric'],
                        "vessels.$index.engine_no" => ['nullable', 'string'],
                        "vessels.$index.vessel_base_name" => ['nullable', 'string'],
                        "vessels.$index.vessel_base_district" => ['nullable', 'string'],
                        "vessels.$index.vessel_base_city" => ['nullable', 'string'],
                        "vessels.$index.fishing_area" => ['nullable', 'string'],
                    ]);
                }
            }
        } catch (ValidationException $e) {
            Log::error('Validation failed in editApplicationStage2:', $e->errors());

            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $vesselLicense = VesselLicenseApplication::find($id);
            $vesselLicense->estimated_project_cost = $request->input('estimated_project_cost');
            $vesselLicense->source_of_fund = $request->input('source_of_fund');
            $vesselLicense->is_vessel_same_location = $request->input('is_vessel_same_location');
            $vesselLicense->total_registered_vessels = $request->input('total_registered_vessels');
            $vesselLicense->stage = 3;
            $vesselLicense->type_zone = $request->input('type_zone');
            $vesselLicense->save();

            VesselLicenseVessel::where('vessel_license_app_id', $vesselLicense->id)->delete();

            foreach ($request->input('vessels') as $vessel) {
                Log::info('Creating vessel with data:', $vessel);
                try {
                    $created = VesselLicenseVessel::create([
                    'vessel_license_app_id' => $vesselLicense->id,
                    'acquisition_type' => $vessel['acquisition_type'] ?? null,
                    'location' => $vessel['location'] ?? null,
                    'shipyard_state' => $vessel['shipyard_state'] ?? null,
                    'shipyard_name' => $vessel['shipyard_name'] ?? null,
                    'shipyard_address' => $vessel['shipyard_address'] ?? null,
                    'shipyard_district' => $vessel['shipyard_district'] ?? null,
                    'shipyard_postcode' => $vessel['shipyard_postcode'] ?? null,
                    'shipyard_country' => $vessel['shipyard_country'] ?? null,
                    'is_registered' => $vessel['is_registered'] ?? null,
                    'vessel_reg_no' => $vessel['vessel_reg_no'] ?? null,
                    'vessel_state_reg' => $vessel['vessel_state_reg'] ?? null,
                    'vessel_location' => $vessel['vessel_location'] ?? null,
                    'vessel_state' => $vessel['vessel_state'] ?? null,
                    'vessel_country' => $vessel['vessel_country'] ?? null,
                    'request_equipment_group' => $vessel['request_equipment_group'] ?? null,
                    'skin_type' => $vessel['skin_type'] ?? null,
                    'vessel_length' => isset($vessel['vessel_length']) ? (float) $vessel['vessel_length'] : null,
                    'vessel_width' => isset($vessel['vessel_width']) ? (float) $vessel['vessel_width'] : null,
                    'vessel_depth' => isset($vessel['vessel_depth']) ? (float) $vessel['vessel_depth'] : null,
                    'vessel_load' => isset($vessel['vessel_load']) ? (float) $vessel['vessel_load'] : null,
                    'vessel_load_gt' => isset($vessel['vessel_load_gt']) ? (float) $vessel['vessel_load_gt'] : null,
                    'engine_brand' => $vessel['engine_brand'] ?? null,
                    'engine_type' => $vessel['engine_type'] ?? null,
                    'engine_model' => $vessel['engine_model'] ?? null,
                    'engine_power' => isset($vessel['engine_power']) ? (float) $vessel['engine_power'] : null,
                    'engine_no' => $vessel['engine_no'] ?? null,
                    'vessel_base_name' => $vessel['vessel_base_name'] ?? null,
                    'vessel_base_district' => $vessel['vessel_base_district'] ?? null,
                    'vessel_base_city' => $vessel['vessel_base_city'] ?? null,
                    'fishing_area' => $vessel['fishing_area'] ?? null,
                ]);
                Log::info('Vessel created successfully with ID:', ['id' => $created->id]);
                } catch (Exception $vesselException) {
                    Log::error('Failed to create vessel:', [
                        'error' => $vesselException->getMessage(),
                        'vessel_data' => $vessel
                    ]);
                    throw $vesselException;
                }
            }

            DB::commit();

            return redirect()->route('kpv0102.permohonanLesenVesel.step3', ['id' => $id])
                ->with('success', 'Maklumat permohonan berjaya dikemaskini.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Failed to update application stage 2: '.$e->getMessage());

            return redirect()->back()->with('error', 'Ralat berlaku semasa mengemaskini maklumat permohonan.');
        }
    }

    public function submitDocument(Request $request)
    {
        $id = $request->query('id');
        $application = VesselLicenseApplication::with([
            'documents.latestBankStatements',
            'documents.auditedStatements',
            'documents.supportingDocs',
            'documents.icPassports',
            'documents.assetCompanies',
        ])->find($id);

        $document = $application->documents;

        return view('app.vessel_license_applicant.edit-stage-3', compact(['document', 'application']));
    }

    public function storeDocument(Request $request)
    {
        $id = $request->query('id');
        $applicationMain = VesselLicenseApplication::find($id);

        if (! in_array($applicationMain->status, [0, 3])) {
            return redirect()->back()->with('error', 'Permohonan tidak boleh diubah.');
        }

        $userId = Auth::id();

        $validatedData = $request->validate([
            'project_paper_work' => 'nullable|file|max:5120',
            'e_form' => 'nullable|file|max:5120',
            'business_profile' => 'nullable|file|max:5120',
            'form_9' => 'nullable|file|max:5120',
            'form_24' => 'nullable|file|max:5120',
            'form_49' => 'nullable|file|max:5120',
            'form_44' => 'nullable|file|max:5120',
            'associated_docs' => 'nullable|file|max:5120',
            'associated_profit' => 'nullable|file|max:5120',
            'registered_coop' => 'nullable|file|max:5120',
            'coop_profit' => 'nullable|file|max:5120',
            'maa' => 'nullable|file|max:5120',
            'beneficial_doc' => 'nullable|file|max:5120',
        ]);

        $application = VesselLicenseDocument::firstOrNew(['vessel_license_app_id' => $id]);
        $baseDir = "{$userId}/vessel_license_application/{$id}";

        $fileFields = [
            'project_paper_work',
            'e_form',
            'business_profile',
            'form_9',
            'form_24',
            'form_49',
            'form_44',
            'associated_docs',
            'associated_profit',
            'registered_coop',
            'coop_profit',
            'maa',
            'beneficial_doc',
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                if (! empty($application->$field) && Storage::disk('public')->exists($application->$field)) {
                    Storage::disk('public')->delete($application->$field);
                }
                $file = $request->file($field);
                $filename = $file->getClientOriginalName();
                $path = $file->storeAs($baseDir, $filename, 'public');
                $application->$field = $path;
            }
        }

        $application->vessel_license_app_id = $id;
        $application->save();

        $dynamicFiles = [
            'latest_bank_statements' => 'latest_bank_statement',
            'audited_statements' => 'audited_statement',
            'supporting_docs' => 'supporting_doc',
            'ic_passport' => 'ic_passport',
            'asset_company' => 'asset_company',
        ];

        foreach ($dynamicFiles as $inputName => $type) {
            if ($request->hasFile($inputName)) {
                foreach ($request->file($inputName) as $file) {
                    $filename = $file->getClientOriginalName();
                    $path = $file->storeAs($baseDir, $filename, 'public');

                    $application->files()->create([
                        'type' => $type,
                        'file_path' => $path,
                    ]);
                }
            }
        }

        $applicationMain->stage = 4;
        $applicationMain->save();

        return redirect()->route('kpv0102.permohonanLesenVesel.step4', ['id' => $id])
            ->with('success', 'Maklumat permohonan berjaya dikemaskini.');
    }

    public function confirmation(Request $request)
    {
        $id = $request->query('id');
        //here
        $application = VesselLicenseApplication::select('status', 'app_entities_id')->findOrFail($id);

        return view('app.vessel_license_applicant.edit-stage-4', [
            'entities' => Entity::where('entity_level','4')->get(),
            'application' => $application,
        ]);
    }

    public function agreeTerms(Request $request)
    {
        $id = $request->query('id');
        $vesselLicenseApplication = VesselLicenseApplication::find($id);

        if (! in_array($vesselLicenseApplication->status, [0, 3])) {
            return redirect()->back()->with('error', 'Permohonan tidak boleh diubah.');
        }

        $vesselLicenseApplication->status = 1;
        $vesselLicenseApplication->stage = 5;
        $vesselLicenseApplication->ref_no = self::generateRefNo();
        $vesselLicenseApplication->application_date = Carbon::now();
        $vesselLicenseApplication->app_entities_id = $request->selEntity;
        $vesselLicenseApplication->save();

        $auditTrails = new VesselLicenseApplicationTrail;
        $auditTrails->vessel_license_app_id = $vesselLicenseApplication->id;
        $auditTrails->user_id = Auth::id();
        $auditTrails->action = 'submit';
        $auditTrails->save();

        return redirect()->route('kpv0102.permohonanLesenVesel.index')->with('success', 'Maklumat permohonan berjaya dihantar.');
    }

    public function getPartialForm(Request $request)
    {
        $jenisPerolehan = $request->input('jenis_perolehan');
        $vesselIndex = $request->input('vessel_index');

        $negeri = collect(['Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis', 'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'Kuala Lumpur', 'Labuan', 'Putrajaya']); // Or get from your model

        $data = [
            'vesselIndex' => $vesselIndex,
            'negeri' => $negeri,
            'jenisPerolehan' => $jenisPerolehan,
        ];

        $partialPath = '';
        if (str_contains(strtolower($jenisPerolehan), 'bina baru')) {
            $partialPath = 'app.vessel_license_applicant.partials.binabaru';
        } elseif (str_contains(strtolower($jenisPerolehan), 'terpakai')) {
            $partialPath = 'app.vessel_license_applicant.partials.terpakai';
        } else {
            return response('', 204);
        }

        try {
            $html = view($partialPath, $data)->render();

            return response($html);
        } catch (\Exception $e) {
            Log::error('Partial view not found: '.$partialPath, ['error' => $e->getMessage()]);

            return response('<div class="text-danger">Form template not found</div>', 404);
        }
    }

    protected function validateApplication(Request $request)
    {
        if ($request->has('involved_industries')) {
            $request->merge([
                'involved_industries' => array_filter($request->input('involved_industries'), fn ($v) => ! is_null($v) && $v !== ''),
            ]);
        }

        return $request->validate([
            'applicant_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'registered_address' => 'nullable|string',
            'business_address' => 'nullable|string',
           'is_business_address_same' => 'nullable|boolean',
            'postcode' => 'nullable|string|max:10',
            'district' => 'nullable|string',
            'city' => 'nullable|string',
            'ownership_category' => 'nullable|string',
            'is_bumiputera' => 'nullable|boolean',
            'mobile_no' => 'nullable|string|max:20',
            'office_no' => 'nullable|string|max:20',
            'fax_no' => 'nullable|string|max:20',
            'applicant_email' => 'nullable|email',
            'business_email' => 'nullable|email',
            'company_reg_no' => 'nullable|string|max:50',
            'company_reg_date' => 'nullable|date',
            'company_expiry_date' => 'nullable|date',
            'company_status' => 'nullable|boolean',
            'business_postcode' => 'nullable|string|max:10',
            'business_district' => 'nullable|string|max:100',
            'business_city' => 'nullable|string|max:100',
            'jenis_perniagaan' => 'nullable|string|max:255',

            'shareholder_name.*' => 'nullable|string|max:255',
            'shareholder_ic_no.*' => 'nullable|string|max:20',
            'shareholder_citizenship_status.*' => 'nullable|string|in:warganegara,bukan_warganegara',
            'shareholder_share_value_rm.*' => 'nullable|numeric|min:0',
            'shareholder_share_percentage_new.*' => 'nullable|numeric|min:0|max:100',

            'director_name.*' => 'nullable|string|max:255',
            'director_ic_no.*' => 'nullable|string|max:20',

            'beneficial_name.*' => 'nullable|string|max:255',
            'beneficial_ic_no.*' => 'nullable|string|max:20',

            'is_involve_in_industries' => 'nullable|boolean',
            'involved_industries.*' => 'nullable|string|max:255',
            'industry_other' => 'nullable|string|max:255',

            'vessel_no' => 'nullable|array',
            'vessel_no.*' => 'nullable|string',
            'vessel_zone' => 'nullable|array',
            'vessel_zone.*' => 'nullable|string',

            'bank_name.*' => 'nullable|string|max:255',
            'month.*.*' => 'nullable|string|max:20',
            'debit.*.*' => 'nullable|numeric|min:0',
            'credit.*.*' => 'nullable|numeric|min:0',
            'closing_balance.*.*' => 'nullable|numeric|min:0',

            'aset_tahun.*' => 'nullable|numeric',
            'aset_jenis.*' => 'nullable|string|max:255',
            'aset_jumlah.*' => 'nullable|numeric|min:0',

            'penyata_tahun.*' => 'nullable|numeric',
            'penyata_untung_rugi.*' => 'nullable|numeric|min:0',

            'transaction_status' => 'nullable|boolean',

            'accepted_modal' => 'nullable|numeric|min:0',
            'paid_modal' => 'nullable|numeric|min:0',
        ]);
    }

    public static function getPangkalan()
    {
        return Pangkalan::get();
    }

    public static function getState()
    {
        return CodeMaster::where('type', 'state')
            ->orderBy('name')
            ->pluck('name', 'id');
    }

    public static function getSkinType()
    {
        return CodeMaster::where('type', 'jenis_kulit')->pluck('name', 'id');
    }

    public static function getEngineBrand()
    {
        return CodeMaster::where('type', 'engine_brand')->pluck('name', 'name');
    }

    public static function generateRefNo(): string
    {
        $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        $yearMonth = now()->format('Y-m');

        return "PLV-{$randomNumber}-{$yearMonth}";
    }

    public function interview(string $id)
    {

        $interview = VesselLicenseInterview::where('vessel_license_app_id', $id)->first();

        return view('app.vessel_license_applicant.interview', compact(['id', 'interview']));
    }

    public function updateInterview(Request $request, string $id)
    {
        $application = VesselLicenseApplication::findOrFail($id);

        if ($application->status != 4) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }

        VesselLicenseInterview::where('vessel_license_app_id', $id)->update([
            'is_accept' => $request->is_accept,
            'reason' => $request->reason ?? null,
        ]);

        VesselLicenseApplicationTrail::create([
            'vessel_license_app_id' => $id,
            'user_id' => auth()->id(),
            'action' => $request->is_accept ? 'accept_interview' : 'reject_interview',
        ]);

        VesselLicenseApplication::where('id', $id)->update([
            'status' => $request->is_accept ? 5 : 6,
        ]);

        return redirect()->route('kpv0102.permohonanLesenVesel.index')->with('success', 'Maklumat permohonan berjaya dihantar.');
    }

    public static function getPeralatan()
    {
        return CodeMaster::where('type', 'peralatan')->pluck('name', 'id');
    }

    public function viewStage1(string $id)
    {
        $states = CodeMaster::where('type', 'state')
            ->orderBy('name')
            ->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')
            ->orderBy('name')
            ->pluck('name', 'id');
        $application = VesselLicenseApplication::with([
            'vessels',
        ])->findOrFail($id);

        return view('app.vessel_license_applicant.view-stage-1', compact(['application', 'states', 'districts', 'id']));
    }

    public function viewStage2(string $id)
    {
        $application = VesselLicenseApplication::with([
            'vessels',
        ])->findOrFail($id);

        return view('app.vessel_license_applicant.view-stage-2', compact(['application', 'id']));
    }

    public function viewStage3(string $id)
    {
        $application = VesselLicenseApplication::select('status')->findOrFail($id);
        $document = VesselLicenseDocument::where('vessel_license_app_id', $id)
            ->first();

        return view('app.vessel_license_applicant.view-stage-3', compact(['document', 'id', 'application']));
    }

    public function viewStage4(string $id)
    {
        $application = VesselLicenseApplication::select('status', 'app_entities_id')->findOrFail($id);
        $entities = Entity::where('entity_level','4')->get();

        return view('app.vessel_license_applicant.view-stage-4', compact(['id', 'application', 'entities']));
    }

    public function viewInterviewResult(string $id)
    {
        $application = VesselLicenseApplication::with([
            'vessels' => function ($query) {
                $query->where('is_passed', 1);
            },
        ])->findOrFail($id);
        $result = VesselLicenseVessel::where('vessel_license_app_id', $id)->get();
        $appResult = $result->contains('is_passed', 1);

        $reviewKCT = VesselLicenseApplicationTrail::where('vessel_license_app_id', $id)
        ->where('action', 'reject_support_kct')
        ->latest()
        ->first();

        $reviewKCT2 = VesselLicenseApplicationTrail::where('vessel_license_app_id', $id)
        ->where('action', 'invalid_information')
        ->latest()
        ->first();

        return view('app.vessel_license_applicant.view-interview-result', compact(['id', 'application', 'appResult', 'reviewKCT', 'reviewKCT2']));
    }

    public function updateInterviewResult(Request $request, string $id)
    {
        $application = VesselLicenseApplication::findOrFail($id);
        if (! in_array($application->status, [11, 19, 15, 17, 18])) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }

        try {
            DB::beginTransaction();

            VesselLicenseApplication::where('id', $id)->update([
                'status' => $request->check_is_accepted ? 12 : 13,
                'is_accepted' => $request->check_is_accepted,
            ]);

            //I THINK HERE UPDATE Tawaran Diterima START
            if($request->check_is_accepted == '1'){
                $codeMastersID1 = Helper::getCodeMasterIdByTypeName('procurement_type', 'BARU DALAM NEGARA');  // BARU DALAM NEGARA
                $codeMastersID2 = Helper::getCodeMasterIdByTypeName('procurement_type', 'BINA LUAR NEGARA');  // BINA LUAR NEGARA
                $codeMastersID3 = Helper::getCodeMasterIdByTypeName('procurement_type', 'TERPAKAI LUAR NEGARA');  // TERPAKAI LUAR NEGARA
                $codeMastersID4 = Helper::getCodeMasterIdByTypeName('procurement_type', 'TERPAKAI DALAM NEGARA');  // TERPAKAI DALAM NEGARA

                $vessels = VesselLicenseVessel::where('vessel_license_app_id', $application->id)
                ->where('is_passed', 1)
                ->get();
                foreach($vessels as $vessel){
                    $procurementSave = new Procurement;
                    $procurementSave->id = Helper::uuid();
                    $procurementSave->application_id = $application->id;    // ID VesselLicenseApplication
                    if($application->type_zone == 'C2'){
                        $procurementSave->zone = 'C2';  // 'SAMPAN','A','B','C','C2','C3','SKL','MPPI','KHAS'
                    }elseif($application->type_zone == 'C3/Angkut'){
                        $procurementSave->zone = 'C3';  // 'SAMPAN','A','B','C','C2','C3','SKL','MPPI','KHAS'
                    }else{
                        $procurementSave->zone = '';  // 'SAMPAN','A','B','C','C2','C3','SKL','MPPI','KHAS'
                    }
                    if($vessel->acquisition_type == 'Bina baru dalam negara'){  // id VesselLicenseVessel (boleh ada bnyk ID di sini) sbb satu ID VesselLicenseApplication boleh ada banyak ID VesselLicenseVessel
                        $procurementSave->procurement_type_id = $codeMastersID1;

                    }elseif($vessel->acquisition_type == 'Bina baru luar negara'){
                        $procurementSave->procurement_type_id = $codeMastersID2;

                    }elseif($vessel->acquisition_type == 'Terpakai luar negara'){
                        $procurementSave->procurement_type_id = $codeMastersID3;

                    }elseif($vessel->acquisition_type == 'Terpakai tempatan'){
                        $procurementSave->procurement_type_id = $codeMastersID4;

                    }
                    $procurementSave->procurement_reference_no = $application->ref_no;  // ref_no dari VesselLicenseApplication
                    $procurementSave->entity_id = $application->app_entities_id;  // app_entities_id dari VesselLicenseApplication
                    $procurementSave->is_active = '1';
                    $procurementSave->created_by = Auth::id();
                    $procurementSave->updated_by = Auth::id();
                    $procurementSave->save();
                }
            }
            //I THINK HERE UPDATE Tawaran Diterima END

            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $id,
                'user_id' => auth()->id(),
                'action' => $request->check_is_accepted ? 'accept_offer' : 'reject_offer',
            ]);

            foreach ($request->vessels as $vesselData) {
                $vessel = VesselLicenseVessel::find($vesselData['id']);
                if (! $vessel) {
                    continue;
                }

                $updateData = [];
                if (! isset($vesselData['change_option'])) {
                    continue;
                }
                switch ($vesselData['change_option']) {
                    case 'acq':
                        $updateData['change_condition_type'] = 'acq';
                        $updateData['new_acquisition_type'] = $vesselData['new_acquisition_type'] ?? null;
                        $updateData['reason_new_acquisition'] = $vesselData['ulasan_acquisition'] ?? null;
                        break;

                    case 'base':
                        $updateData['change_condition_type'] = 'base';
                        $updateData['new_location'] = $vesselData['new_location'] ?? null;
                        $updateData['new_location_reason'] = $vesselData['ulasan_location'] ?? null;
                        break;

                    case 'eqp':
                        $updateData['change_condition_type'] = 'eqp';
                        $updateData['new_equipment'] = $vesselData['new_request_equipment_group'] ?? null;
                        $updateData['new_equipment_reason'] = $vesselData['ulasan_equipment'] ?? null;
                        break;
                }

                $vessel->update($updateData);
            }

            DB::commit();

            return redirect()->route('kpv0102.permohonanLesenVesel.index')->with('success', 'Maklumat permohonan berjaya dikemaskini.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return redirect()->back()->with('error', 'Maklumat permohonan tidak berjaya dikemaskini.');
        }
    }

    public function viewInterview(string $id)
    {
        $application = VesselLicenseApplication::select('status')->findOrFail($id);

        $interview = VesselLicenseInterview::where('vessel_license_app_id', $id)->first();

        return view('app.vessel_license_applicant.view-interview', compact(['id', 'interview', 'application']));
    }

    public function viewInterviewResultUpdated(string $id)
    {
        $application = VesselLicenseApplication::with([
            'vessels' => function ($query) {
                $query->where('is_passed', 1);
            },
        ])->findOrFail($id);
        $result = VesselLicenseVessel::where('vessel_license_app_id', $id)->get();
        $appResult = $result->contains('is_passed', 1);

        return view('app.vessel_license_applicant.view-interview-result-updated', compact(['id', 'application', 'appResult']));
    }

    public function getDistrictsByState(string $state)
    {
        // This is a placeholder implementation
        // In a real application, you would have a districts table with state relationships
        $districts = CodeMaster::where('type', 'district')
            ->where('name', 'LIKE', '%'.$state.'%')
            ->orderBy('name')
            ->pluck('name', 'id');

        return response()->json($districts);
    }

    public function suratKelulusanKPV0102($id, Request $request) 
    {
        $application = VesselLicenseApplication::with(['vessels'])->findOrFail($id);

        $vessels = VesselLicenseVessel::where('vessel_license_app_id', $id)
        ->where('is_passed', 1)
        ->get();

        if (!empty($application->updated_at)) {
        $date = Carbon::parse($application->updated_at)->translatedFormat('d F Y');
      }
        
        $data = [
          'application'  => $application,
          'vessels' => $vessels,
          'date' => $date,
        ];

        $pdf = PDF::loadView('app.vessel_license_applicant.SuratKelulusanKPV0102', $data);
        $pdf->setPaper('A4', 'portrait');
        $pdf->getDomPDF()->set_option('enable_php', true);

        // View on page
        return $pdf->stream('Surat Kelulusan KPV0102.pdf');
    }
}
