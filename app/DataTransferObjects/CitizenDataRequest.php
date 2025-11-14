<?php

namespace App\DataTransferObjects;

class CitizenDataRequest
{
    private string $AgencyCode;
    private string $BranchCode;
    private string $UserId;
    private string $TransactionCode;
    private string $RequestDateTime;
    private string $ICNumber;
    private string $RequestIndicator;

    public function __construct(
        string $agencyCode,
        string $branchCode,
        string $userId,
        string $transactionCode,
        string $icNumber,
        string $requestIndicator
    ) {
        $this->AgencyCode = $agencyCode;
        $this->BranchCode = $branchCode;
        $this->UserId = $userId;
        $this->TransactionCode = $transactionCode;
        $this->RequestDateTime = date('c');
        $this->ICNumber = $icNumber;
        $this->RequestIndicator = $requestIndicator;
    }

    public function toArray(): array
    {
        return [
            'retrieveDataCDReq' => [
                'AgencyCode' => $this->AgencyCode,
                'BranchCode' => $this->BranchCode,
                'UserId' => $this->UserId,
                'TransactionCode' => $this->TransactionCode,
                'RequestDateTime' => $this->RequestDateTime,
                'ICNumber' => $this->ICNumber,
                'RequestIndicator' => $this->RequestIndicator
            ]
        ];
    }
}
