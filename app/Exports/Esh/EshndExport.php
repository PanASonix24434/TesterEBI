<?php

namespace App\Exports\Esh;

use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\SubsistencePayment\SubPayment;
use App\Models\SubsistencePayment\SubPaymentHq;
use App\Models\SubsistencePayment\SubPaymentPayee;
use App\Models\SubsistencePayment\SubPaymentState;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

class EshndExport implements FromCollection, ShouldAutoSize, WithTitle, WithEvents, WithMapping//WithHeadings,
{
    protected $subPayHqId;
    protected $primaryDebitAccount;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(string $subPayHqId,string $primaryDebitAccount)
    {
        $this->subPayHqId = $subPayHqId;
        $this->primaryDebitAccount = $primaryDebitAccount;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // $helper = new Helper();
        // $statusDisimpanId = $helper->getCodeMasterIdByTypeName('landing_status','DISIMPAN');

        $subPayHqId = $this->subPayHqId;
        $primaryDebitAccount = $this->primaryDebitAccount;
        
        $applications = SubPaymentHq::find($subPayHqId);
        $stateIds = SubPaymentState::where('subsistence_payment_hq_id',$applications->id)->pluck('id')->toArray();
        $districtIds = SubPayment::whereIn('subsistence_payment_states_id',$stateIds)->pluck('id')->toArray();
        $payeesCount = SubPaymentPayee::whereIn('subsistence_payment_id', $districtIds)->count();

        $date = Carbon::create($applications->year, $applications->month, 1);
        $year = $applications->year;
        $monthText = strtoupper($date->isoFormat('MMMM'));
        $text = 'ELAUN NELAYAN'.' '.$monthText.' '.$year;

        $payees = SubPaymentPayee::whereIn('subsistence_payment_id', $districtIds)->get();
        // $landingDeclarations = LandingDeclaration::
        // leftJoin('landing_infos','landing_declarations.id','landing_infos.landing_declaration_id')
        // ->leftJoin('landing_info_activities','landing_infos.id','landing_info_activities.landing_info_id')
        // ->leftJoin('landing_activity_types','landing_info_activities.landing_activity_type_id','landing_activity_types.id')
        // ->leftJoin('landing_water_types','landing_info_activities.landing_water_type_id','landing_water_types.id')
        // ->leftJoin('code_masters as state','landing_info_activities.state_id','state.id')
        // ->leftJoin('code_masters as district','landing_info_activities.district_id','district.id')
        // ->leftJoin('landing_activity_species','landing_activity_species.landing_info_activity_id','landing_info_activities.id')
        // ->leftJoin('species','landing_activity_species.species_id','species.id')
        // ->where('landing_declarations.user_id',$userId)
        // ->where('year',$year)
        // ->where('month',$month)
        // // ->whereNot('landing_declarations.landing_status_id',$statusDisimpanId)
        // ->orderBy('landing_date')
        // ->orderBy('time')
        // ->select(
        //     'landing_declarations.week',
        //     'landing_infos.landing_date',
        //     'landing_info_activities.time',
        //     'landing_activity_types.name as activity',
        //     'landing_info_activities.equipment',
        //     'state.name as state',
        //     'district.name as district',
        //     'landing_info_activities.location_name',
        //     'landing_water_types.name as water',
        //     'species.common_name',
        //     'landing_activity_species.weight',
        //     'landing_activity_species.price_per_weight',
        //     DB::raw('landing_activity_species.weight * landing_activity_species.price_per_weight AS product')
        //     )->get();

        $eshndData = new Collection();

        if (!empty($payees)) {
            $count = 0;
            foreach ($payees as $p) {
                $approvedESH = SubApplication::leftJoin('code_masters','subsistence_application.bank_id','code_masters.id')
                ->leftJoin('users','users.id','subsistence_application.user_id')
                // ->where('subsistence_application.sub_application_status','Permohonan Diluluskan Peringkat HQ')
                ->where('subsistence_application.user_id',$p->user_id)
                // ->latest('subsistence_application.created_at')
                ->latest('application_expired_date')
                ->select('code_masters.name as bank','fullname','icno','email','no_account')
                ->first();
                $count++;
                $eshndData->push([
                    'type' => 'data', // Flag for data row
                    'debit_acct' => $primaryDebitAccount,
                    'debit_ref' => $count,
                    'debit_desc' => '',
                    'amount' => 250,
                    'receiving_bank' => $approvedESH->bank,
                    'purpose' => '',
                    'bene_name' => $approvedESH->fullname,
                    'bene_acct' => (string) $approvedESH->no_account,
                    '2nd_id' => '',
                    'id_type' => '',
                    'bene_id' => $approvedESH->icno,
                    'bene_email' => $approvedESH->email,
                    'payment_details' => $text,
                    'other_payment_details' => '',
                ]);
            }
        }

        // $user = User::find($userId);

        // 1. Prepare your custom header rows as collections or arrays
        $customRows = collect([
            // Row 1: Report Title (spanning multiple columns)
            // Use an array with empty strings for columns you don't want text in
            [
                'type' => 'header',
                'v1' => 'Identifier',
                'v2' => 'Job_type',
                'v3' => 'Primary_Debit_Account',
                'v4' => 'Company_Code',
                'v5' => 'Company_Name',
                'v6' => 'Crediting_Date',
                'v7' => 'Arahan_Patriot_No',
                'v8' => 'Customer_Transaction_Ref',
                'v9' => 'Additional_Reference',
                'v10' => 'Occupation_Code',
                'v11' => 'Source_Of_Funds',
                'v12' => 'Payment_Type',
                'v13' => 'Total_Batch_Records',
                'v14' => 'Total_Batch_Amount',
            ], // Assuming 13 columns in your actual data

            [
                'type' => 'header',
                'v1' => '',
                'v2' => '01',
                'v3' => (string)$primaryDebitAccount,
                'v4' => '',
                'v5' => 'ELAUN SARA HIDUP NELAYAN DARAT',
                'v6' => '',
                'v7' => '',
                'v8' => 'ELAUN NELAYAN '.strtoupper($date->isoFormat('MMMM')).' '.$date->year,
                'v9' => '','v10' => '', 'v11' => '', 'v12' => '',
                'v13' => $payeesCount,
                'v14' => $payeesCount * 250,
            ],

            // Row 4: Empty row for spacing
            [
                'type' => 'header',
                'v1' => '',
                'v2' => '',
                'v3' => '', 'v4' => '', 'v5' => '', 'v6' => '', 'v7' => '',
                'v8' => '', 'v9' => '', 'v10' => '', 'v11' => '', 'v12' => '', 'v13' => '', 'v14' => ''
            ],

            // Row 5: data header
            [
                'type' => 'header',
                'v1' => 'Debit_Acct',
                'v2' => 'Debit_Ref',
                'v3' => 'Debit_Desc',
                'v4' => 'Amount',
                'v5' => 'Receiving_Bank',
                'v6' => 'Purpose',
                'v7' => 'Bene_Name',
                'v8' => 'Bene_Acct',
                'v9' => '2nd_id',
                'v10' => 'id_type',
                'v11' => 'Bene_ID',
                'v12' => 'Bene_Email',
                'v13' => 'Payment_Details',
                'v14' => 'Other_Payment_Details'
            ],
        ]);

        // Merge custom rows with actual data rows
        return $customRows->merge($eshndData);
        // return $collection;
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        // Maatwebsite/Excel will call `map` for *every* row in the collection,
        // including your custom header rows.
        // You need to detect if it's a custom row or actual data.

        // check the 'type' key to differentiate
        if (isset($row['type']) && $row['type'] === 'data') {
            // This is a data row
            return [
                $row['debit_acct'],
                $row['debit_ref'],
                $row['debit_desc'],
                $row['amount'],
                $row['receiving_bank'],
                $row['purpose'],
                $row['bene_name'],
                $row['bene_acct'],
                $row['2nd_id'],
                $row['id_type'],
                $row['bene_id'],
                $row['bene_email'],
                $row['payment_details'],
                $row['other_payment_details'],
            ];
        } elseif (isset($row['type']) && $row['type'] === 'header') {
            // This is a custom header row
            // Remove the 'type' key before returning to Excel
            unset($row['type']);
            return array_values($row); // Return values to ensure correct column order
        }

        // Fallback for any unexpected rows (shouldn't happen with this setup)
        return [];
    }

    // public function headings() : array
    // {
    //     return [
    //         'Minggu',
    //         'Tarikh',
    //         'Masa',
    //         'Aktiviti',
    //         'Peralatan',
    //         'Negeri',
    //         'Daerah',
    //         'Lokasi',
    //         'Jenis Perairan',
    //         'Spesis',
    //         'Berat(Kg)',
    //         'Harga(RM/Kg)',
    //         'Jumlah(RM)',
    //     ];
    // }

    public function title() : string
    {
        return 'ESHND';
    }

    public function registerEvents() : array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange = 'A1:N1';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setBold(true);
                $cellRange = 'A4:N4';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setBold(true);
            },
        ];
    }
}
