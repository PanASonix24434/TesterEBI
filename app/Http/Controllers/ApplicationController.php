<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\ApplicationEspp;
use App\Models\User;
use Auth;
use Audit;
use Hash;
use Exception;
use Carbon\Carbon;
use Storage;
use Module;
use Helper;
use DB;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('app.application.form', [		

		]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function form()
    {
        return view('app.application.form', [		
			
		]);
    }

    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
    }

    

    public function formlist()
    {
        //Senarai Permohonan
        $auth_user = User::find(Auth::id());

        if($auth_user->username == 'admin'){

            $applications = ApplicationEspp::whereNotNull('application_espps.applicant_name')
            ->leftJoin('users', 'application_espps.applicant_icno', '=', 'users.username')
            ->select('application_espps.*')
            ->orderBy('application_espps.applicant_name','ASC')
            ->paginate(10);

        }else{

            $applications = ApplicationEspp::whereNotNull('application_espps.applicant_name')
            ->leftJoin('users', 'application_espps.applicant_icno', '=', 'users.username')
            ->where('application_espps.applicant_icno', '=' , $auth_user->username)
            ->select('application_espps.*')
            ->orderBy('application_espps.applicant_name','ASC')
            ->paginate(10);
        }

        return view('app.application.applist', [		
			'applications' => $applications,
		]);       
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
