<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RightToWorkInputPayload implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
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
        return ['companyName' => 'company_name', 'dateOfBirth' => 'date_of_birth', 'shareCode' => 'share_code'];
    }
}