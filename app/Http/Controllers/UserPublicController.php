<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Authorization\Role;
use App\Models\CodeMaster;

use Auth;
use Audit;
use Hash;
use DB;
use Exception;
use Carbon\Carbon;
use PDF;
use Storage;
use Image;
use Helper;

//Mail
use Mail;
use App\Mail\UserPublicVerification;
use App\Mail\CreateUser;

class UserPublicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate(
            [
                'name' => 'required|string|max:255',
                'username' => 'required|string|min:12|max:12|unique:users,username,NULL,NULL,deleted_at,NULL',
                'email' => 'required|string|email|max:50|unique:users,email,NULL,NULL,deleted_at,NULL',
                'password' => [
                    'required',
                    'string',
                    'confirmed',
                    'min:12', // Minimum length of 12 characters
                    //'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{12,}$/', // At least one uppercase, one number, one special character
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#,.])[A-Za-z\d@$!%*?&#,.]{12,}$/',
                ],
                'password_confirmation' => 'required|string',
            ],
            [
                'username.required' => 'No Kad Pengenalan diperlukan.',
                'username.min' => 'No Kad Pengenalan mestilah 12 digit.',
                'username.max' => 'No Kad Pengenalan mestilah 12 digit.',
                'name.required' => 'Nama Penuh diperlukan.',
                'email.required' => 'Emel diperlukan.',
                'email.email' => 'Format emel yang dimasukkan tidak sah.',
                'password.min' => 'Kata Laluan mesti sekurang-kurangnya 12 aksara.',
                'password.regex' => 'Minimum 1 huruf kecil, 1 huruf besar, 1 nombor dan 1 simbol.',
                'password.confirmed' => 'Kata Laluan dan Pengesahan Kata Laluan tidak sepadan.',
            ]);

        DB::beginTransaction();

        try {

            $role_nelayanlaut = Role::where('is_active', 1)
            ->where('name', 'PELESEN')
            ->first();

            $role_nelayandarat = Role::where('is_active', 1)
            ->where('name', 'PELESEN')
            ->first();

            $role_skl = Role::where('is_active', 1)
            ->where('name', 'PENGUSAHA SKL')
            ->first();

            $role_pentadbirharta = Role::where('is_active', 1)
            ->where('name', 'PENTADBIR HARTA')
            ->first();
            
            $user = new User;

            $aid = Helper::uuid();

            $user->id = $aid;

            $user->name = strtoupper($request->name);
            $user->username = $request->username;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->user_type = $request->selUserType;
            $user->is_active = true;

            //$user->created_by = $aid;
            //$user->updated_by = $aid;
            $user->save();

            //Assign role
            if($request->selUserType == 1){
                $user->roles()->attach($role_nelayanlaut->id);

            }elseif($request->selUserType == 2){
                $user->roles()->attach($role_nelayandarat->id);

            }elseif($request->selUserType == 3){
                $user->roles()->attach($role_skl->id);

            }elseif($request->selUserType == 4){
                $user->roles()->attach($role_pentadbirharta->id);
            }
            
            $audit_details = json_encode([ 
                'Nama Penuh' => strtoupper($request->name),
                'No Kad Pengenalan' => $request->username, 
                'Emel' => $request->email,
                'Jenis Pengguna' => $request->selUserType,
                'Status' => 'Aktif',
            ]);
            Audit::log('Pendaftaran Pengguna', 'Simpan', $audit_details);

            DB::commit();

            //Hantar emel verifikasi
            $mailDataArr = array(
                'user_id' => $aid,
            );

            //Send email to penerima hebahan
            Mail::to('chickpoksen@gmail.com')->queue(new UserPublicVerification($mailDataArr));

            dd('Test emel');

            /*$mailDataArr = array(
                'user_id' => $aid,
                'name' => strtoupper($request->name),
                'icno' => $request->username,
                'entity_name' => 'Test',
                'start_date' => 'Test',
            );

            //Send email to penerima hebahan
            Mail::to($request->email)->queue(new CreateUser($mailDataArr));*/
        }
        catch (Exception $e) {
            DB::rollback();

            $audit_details = json_encode([ 
                'Nama Penuh' => strtoupper($request->name),
                'No Kad Pengenalan' => $request->username, 
                'Emel' => $request->email,
                'Jenis Pengguna' => $request->selUserType,
                'Status' => 'Aktif',
            ]);
            Audit::log('Pendaftaran Pengguna', 'Simpan', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Pengguna gagal dicipta !!');
        }

        //Redirect to login page
        //return redirect()->action('AuthenticatedSessionController@create')->with('success', 'Pendaftaran Pengguna Berjaya !! Sila semak emel untuk membuat verifikasi pengguna.');
        return redirect()->route('login')->with('success', 'Pendaftaran Pengguna Berjaya !! Sila semak emel untuk membuat verifikasi pengguna.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
