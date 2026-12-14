<?php

namespace Vouchsafe\OpenAPI\Model;

class RightToRentVerificationResponse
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
     * @var string
     */
    public string $outcome;
    /**
     * Whether this API call is billable. `true` when the eVisa was found on GOV.UK, `false` when the share code or date of birth was invalid.
     *
     * @var bool
     */
    public bool $billable;
    /**
     * @var RightToRentExtractedDetails|RecordStringNever
     */
    public $extractedDetails;
    /**
     * @var list<EvisaArtefact>
     */
    public array $artefacts;
    /**
     * @var EvisaValidations|RecordStringNever
     */
    public $validations;
}