<?php

namespace Vouchsafe\OpenAPI\Model;

class PhotoIdVerificationResponse
{
    /**
     * @var string
     */
    public string $verificationMethod;
    /**
     * @var bool
     */
    public bool $billable;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * @var PassportExtractedDetails|NationalIdExtractedDetails|DrivingLicenceExtractedDetails|PASSCardExtractedDetails|UnfamiliarPhotoIdExtractedDetails
     */
    public $extractedDetails;
    /**
     * @var PassportValidation|NationalIdValidation|DrivingLicenceValidation|PASSCardValidation|UnfamiliarPhotoIdValidation
     */
    public $validations;
}