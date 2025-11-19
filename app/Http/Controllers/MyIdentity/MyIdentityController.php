<?php

namespace App\Http\Controllers\MyIdentity;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\IdentityService;
use App\Http\Controllers\API\IdentityController;

class MyIdentityController extends Controller
{

    private $_service = null;

    public function __construct(IdentityService $service)
    {
        $this->middleware(['auth']);
        $this->_service = $service;
    }

    public function semakan()
    {

        $ic_no = null;

        return view('app.myidentity.semakan', [
            'ic_no' => $ic_no,
        ]);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'ic_no' => 'required',
        ]);

        /*$is_admin = auth()->user()->is_admin;
        // call the verify identity method
        if (!$is_admin) {
            return view('app.semakan.myidentity.semakan', [
                'message' => "You are not authorized to access this page",
                'status' => "error",
                'data' => [],
            ]);
        }*/

        try {
            $userID = auth()->user()->username;
	    //$userID = "111111111111";
            $icNumber = $request->ic_no;
            $result = [];
            $result = $this->_service->retrieveIdentity($userID, $icNumber);
            //dd($result);
            $errMsg = "";

            return view('app.myidentity.semakan', [
                'message' => $result->getMessage(),
                'status' => "success",
                'data' => $result,
                'ic_no' => $icNumber,
                'current_user' => $userID
            ]);
        } catch (\SoapFault $e) {
            $errMsg = $e->getMessage();
        }

        return view('app.myidentity.semakan', [
            //'message' => "An error occurred while processing your request",
            'message' => $errMsg,
            'status' => "error",
            'data' => [],
            'ic_no' => $icNumber,
            'current_user' => $userID
        ]);
    }

    //Asyraf
    public function myidentitycheck(Request $request, $icno)
    {

        try {
            $userID = auth()->user()->username;
            $icNumber = $icno;
            $result = [];
            $result = $this->_service->retrieveIdentity($userID, $icNumber);

            $errMsg = "";

	    //dd($result);

            /*return view('app.myidentity.semakan', [
                'message' => $result->getMessage(),
                'status' => "success",
                'data' => $result,
                'ic_no' => $icNumber,
                'current_user' => $userID
            ]);*/

	    return redirect()->back()->with([
    		'message' => $result->getMessage(),
                'status' => "success",
                'data' => $result,
                'ic_no' => $icNumber,
                'current_user' => $userID
	    ]);

        } catch (\SoapFault $e) {
            $errMsg = $e->getMessage();

	    return redirect()->back()->with([
    		'message' => $errMsg,
                'status' => "error",
                'data' => [],
                'ic_no' => $icNumber,
                'current_user' => $userID
	    ]);
        }

        /*return view('app.myidentity.semakan', [
            //'message' => "An error occurred while processing your request",
            'message' => $errMsg,
            'status' => "error",
            'data' => [],
            'ic_no' => $icNumber,
            'current_user' => $userID
        ]);*/
    }



    /**
     * Check identity using IC number and name.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkIdentity(Request $request)
    {
        $request->validate([
            'ic_no' => 'required',
            'name' => 'required',
        ]);

        $icNumber = $request->ic_no;
        $userID = $request->name;

        try {
            $result = $this->_service->retrieveIdentity($userID, $icNumber);

            // Guna toArray() yang baru
            return response()->json($result->toArray());
        } catch (\SoapFault $e) {
            return response()->json(['error' => 'An error occurred while processing your request: ' . $e->getMessage()], 500);
        }
    }
        /**
     * Check identity using IC number.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
     public function checkIdentityPeminjam(Request $request)
    {
        $request->validate([
            'ic_no' => 'required',
        ]);

        if (!$request->has('ic_no')) {
            return response()->json(['error' => 'IC number and name are required'], 400);
        }
        // Ambil nilai dari request

        $icNumber = $request->ic_no;
        // $userID = $request->name;

        try {
            $result = $this->_service->retrieveIdentityPeminjam($icNumber);
            // Guna toArray() yang baru
            return response()->json($result->toArray());
        } catch (\SoapFault $e) {
            return response()->json(['error' => 'An error occurred while processing your request: ' . $e->getMessage()], 500);
        }
    }
}
