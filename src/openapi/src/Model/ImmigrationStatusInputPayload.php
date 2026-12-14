<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ImmigrationStatusInputPayload implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Reason for the verification (max 50 characters)
     *
     * @var string
     */
    public string $reason;
    /**
     * Job title of the person conducting or responsible for the verification
     *
     * @var string
     */
    public string $jobTitle;
    /**
     * Name of the company requesting the verification
     *
     * @var string
     */
    public string $companyName;
    /**
     * Date of birth in YYYY-MM-DD or ISO 8601 format
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * The 9-character share code from the UK Home Office
     *
     * @var string
     */
    public string $shareCode;
    public function definedProperties(): array
    {
        return ['reason' => 'reason', 'jobTitle' => 'job_title', 'companyName' => 'company_name', 'dateOfBirth' => 'date_of_birth', 'shareCode' => 'share_code'];
    }
}