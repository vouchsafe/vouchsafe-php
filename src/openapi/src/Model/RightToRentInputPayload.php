<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RightToRentInputPayload implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Role of the person requesting the verification
     *
     * @var string
     */
    public string $role;
    /**
     * Name of the company or agency requesting the verification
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
        return ['role' => 'role', 'companyName' => 'company_name', 'dateOfBirth' => 'date_of_birth', 'shareCode' => 'share_code'];
    }
}