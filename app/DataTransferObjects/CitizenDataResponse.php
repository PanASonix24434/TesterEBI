<?php

namespace App\DataTransferObjects;

class CitizenDataResponse
{
    private ?string $AgencyCode = null;        // Max 10 chars
    private ?string $BranchCode = null;        // Max 10 chars
    private ?string $UserId = null;            // Max 100 chars
    private ?string $TransactionCode = null;   // Max 10 chars
    private ?string $ReplyDateTime = null;     // Format: YYYY-MM-DDTHH:MM:SS
    private ?string $ICNumber = null;          // Max 12 chars
    private ?string $ReplyIndicator = null;  // 0-Error, 1-Success, 2-Alert, Null-Service Not Ready
    private ?string $MessageCode = null;       // Max 7 chars
    private ?string $Message = null;           // Max 100 chars
    private ?string $Name = null;             // Max 80 chars
    private ?string $DateOfBirth = null;      // Format: YYYY-MM-DD
    private ?string $PermanentAddress1 = null;    // Max 30 chars
    private ?string $PermanentAddress2 = null;    // Max 30 chars
    private ?string $PermanentAddress3 = null;    // Max 30 chars
    private ?string $PermanentAddressPostcode = null;     // Max 10 chars
    private ?string $PermanentAddressCityCode = null;     // Max 6 chars
    private ?string $PermanentAddressStateCode = null;    // Max 2 chars
    private ?string $RecordStatus = null;     // A,1,F,5 – Aktif, 2,B,H – Meninggal Dunia
    private ?string $ResidentialStatus = null;    // B,C – Warganegara, M,P – Pemastautin Tetap, H,Q,X – Bukan Warganegara
    private ?string $DateOfDeath = null;      // Format: YYYY-MM-DD
    //Asyraf
    private ?string $PermanentAddressCityDesc = null;
	private ?string $Gender = null;


    public function fromArray(array $data): self
    {
        foreach ($data as $property => $value) {
            if (property_exists($this, $property)) {
                $this->$property = $value;
            }
        }
        return $this;
    }

    public function toArray(): array
    {
        return [
            'AgencyCode' => $this->AgencyCode,
            'BranchCode' => $this->BranchCode,
            'UserId' => $this->UserId,
            'TransactionCode' => $this->TransactionCode,
            'ReplyDateTime' => $this->ReplyDateTime,
            'ICNumber' => $this->ICNumber,
            'ReplyIndicator' => $this->ReplyIndicator,
            'MessageCode' => $this->MessageCode,
            'Message' => $this->Message,
            'Name' => $this->Name,
            'DateOfBirth' => $this->DateOfBirth,
            'PermanentAddress1' => $this->PermanentAddress1,
            'PermanentAddress2' => $this->PermanentAddress2,
            'PermanentAddress3' => $this->PermanentAddress3,
            'PermanentAddressPostcode' => $this->PermanentAddressPostcode,
            'PermanentAddressCityCode' => $this->PermanentAddressCityCode,
            'PermanentAddressStateCode' => $this->PermanentAddressStateCode,
            'RecordStatus' => $this->RecordStatus,
            'ResidentialStatus' => $this->ResidentialStatus,
            'DateOfDeath' => $this->DateOfDeath,
            'PermanentAddressCityDesc' => $this->PermanentAddressCityDesc,
			'Gender' => $this->Gender,
        ];
    }

    // Getters
    public function getAgencyCode(): string
    {
        return $this->AgencyCode;
    }

    public function getBranchCode(): string
    {
        return $this->BranchCode;
    }

    public function getUserId(): string
    {
        return $this->UserId;
    }

    public function getTransactionCode(): string
    {
        return $this->TransactionCode;
    }

    public function getReplyDateTime(): string
    {
        return $this->ReplyDateTime;
    }

    public function getICNumber(): string
    {
        return $this->ICNumber;
    }

    public function getReplyIndicator(): string
    {
        return $this->ReplyIndicator;
    }

    public function getMessageCode(): string
    {
        return $this->MessageCode;
    }

    public function getMessage(): string
    {
        return $this->Message;
    }

    public function getName(): ?string
    {
        return $this->Name;
    }

    public function getDateOfBirth(): ?string
    {
        return $this->DateOfBirth;
    }

    public function getPermanentAddress1(): ?string
    {
        return $this->PermanentAddress1;
    }

    public function getPermanentAddress2(): ?string
    {
        return $this->PermanentAddress2;
    }

    public function getPermanentAddress3(): ?string
    {
        return $this->PermanentAddress3;
    }

    public function getPermanentAddressPostcode(): ?string
    {
        return $this->PermanentAddressPostcode;
    }

    public function getPermanentAddressCityCode(): ?string
    {
        return $this->PermanentAddressCityCode;
    }

    public function getPermanentAddressStateCode(): ?string
    {
        return $this->PermanentAddressStateCode;
    }

    public function getRecordStatus(): ?string
    {
        return $this->RecordStatus;
    }

    public function getResidentialStatus(): ?string
    {
        return $this->ResidentialStatus;
    }

    public function getDateOfDeath(): ?string
    {
        return $this->DateOfDeath;
    }

    //Asyraf
    public function getPermanentAddressCityDesc(): ?string
    {
        return $this->PermanentAddressCityDesc;
    }
	
	public function getGender(): ?string
    {
        return $this->getGender;
    }


    public function setPermanentStateCode(string $stateName): self
    {
        $this->PermanentAddressStateCode = $stateName;
        return $this;
    }

    public function setPermanentCityCode(string $cityName): self
    {
        $this->PermanentAddressCityCode = $cityName;
        return $this;
    }
}
