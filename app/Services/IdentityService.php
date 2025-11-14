<?php

namespace App\Services;

use App\DataTransferObjects\CitizenDataResponse;
use App\Models\CodeMaster;
use SoapFault;
use SoapClient;
use SoapVar;
use SoapHeader;

class IdentityService
{
    private $_auditTrailService;

    public function __construct(IdentityAuditTrailService $auditTrailService)
    {
        $this->_auditTrailService = $auditTrailService;
    }

    /**
     * Retrieves identity information for the given identity value and IC number.
     *
     * @param string $identityValue The identity of requester. It can an IP address or an IC Number
     * @param string $icNumber The IC number to retrieve information for.
     * @return CitizenDataResponse The retrieved identity information.
     */

public function retrieveIdentity(string $identityValue, string $icNumber): CitizenDataResponse
{
    $dateTime = date('Y-m-d\TH:i:s');

    $wsdlPath = storage_path('app/wsdl/crswsdev2.wsdl');

    /*$options = [
        'trace' => 1,
        'exceptions' => true,
        'cache_wsdl' => WSDL_CACHE_NONE,
        'stream_context' => stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ]
        ])
    ];*/

    //$client = new \SoapClient($wsdlPath, $options);
	
	$client = new \SoapClient($wsdlPath);

    // Create the request parameters
    $requestData = [
        'AgencyCode'       => 'ELESENDOF',
        'BranchCode'       => 'ELESEN',
        'UserId'           => $identityValue,
        'TransactionCode'  => 'DOF96497',
        'RequestDateTime'  => $dateTime,
        'ICNumber'         => $icNumber,
        'RequestIndicator' => 'A',
    ];

    // Wrap the array in a SoapVar to define the correct XML node
    $soapVar = new \SoapVar(
        $requestData,
        SOAP_ENC_OBJECT,
        null,
        null,
        'retrieveDataCDReq', // The exact wrapper element name
        'http://schemas.xmlsoap.org' // OR correct namespace from WSDL
    );

    try {
        //$this->_auditTrailService->logRequest('A', $identityValue, $icNumber, 'Identity Request', $dateTime);

        // Call the SOAP method using __soapCall
        $response = $client->__soapCall('retrieveDataCD', [$soapVar]);

        \Log::info("SOAP Request:\n" . $client->__getLastRequest());
        \Log::info("SOAP Response:\n" . $client->__getLastResponse());

        return (new CitizenDataResponse())->fromArray(
            json_decode(json_encode($response), true)
        );

    } catch (\SoapFault $e) {
        \Log::error('SOAP Fault: ' . $e->getMessage());
        \Log::error("SOAP Request:\n" . $client->__getLastRequest());
        \Log::error("SOAP Response:\n" . $client->__getLastResponse());
        throw new \Exception("SOAP Error: " . $e->getMessage());
    }
}

    public function retrieveIdentityPeminjam(string $icNumber): CitizenDataResponse
    {

        // dd($icNumber);
        $result = [];
        $dateTime = date('Y-m-d\TH:i:s');
        $identityValue = '103.245.88.0';
        $params = array(
            'AgencyCode' => 'JPNMYSPP',
            'BranchCode' => 'MYSPP',
            'UserId' => $identityValue,
            'TransactionCode' => 'JSP59278',
            'RequestDateTime' => $dateTime,
            'ICNumber' => $icNumber,
            'RequestIndicator' => 'A',
        );


        try {
            $this->_auditTrailService->logRequest('A', $identityValue, $icNumber, 'Identity Request', $dateTime);
            $client = new \SoapClient(env('SOAP_URL'));
            $result = $client->retrieveDataCD($params);
            $this->_auditTrailService->logResponse($result->ReplyIndicator, $identityValue, $icNumber, 'Identity Response', $result->ReplyDateTime);
        } catch (SoapFault $e) {
            throw new SoapFault($e->faultcode, $e->getMessage());
        }

        $result =  (new CitizenDataResponse())->fromArray(json_decode(json_encode($result), true));

        // dd($result);

        if ($result->getPermanentAddressStateCode()) {
            $cities = ltCity::where('state_id', $result->getPermanentAddressStateCode());
            $cityCode = $result->getPermanentAddressCityCode() ? trim($result->getPermanentAddressCityCode()) : null;
            $city = $cities->whereRaw("RIGHT(district_id, 4) = ?", [$cityCode])->first();
            $cityName = $city ? $city->name : null;

            if ($cityName) {
                $result->setPermanentCityCode($cityName);
            }

            $states = CodeMaster::where('type', 'state');
            $stateName = $states->where('code', $result->getPermanentAddressStateCode())->first()->name;

            if ($stateName) {
                $result->setPermanentStateCode($stateName);
            };
        }

        return $result;
    }
}
