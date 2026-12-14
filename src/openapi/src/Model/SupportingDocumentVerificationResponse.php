<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentVerificationResponse
{
    /**
     * @var string
     */
    public string $verificationMethod;
    /**
     * @var string
     */
    public string $evidenceType;
    /**
     * @var bool
     */
    public bool $billable;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * @var SupportingDocumentExtractedDetails|RecordStringNever
     */
    public $extractedDetails;
    /**
     * @var SupportingDocumentValidations|RecordStringNever
     */
    public $validations;
}