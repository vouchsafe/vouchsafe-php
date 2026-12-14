<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RecordAmlVerificationChecksCheckResult implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $aMLSANCTIONSCHECK;
    public function definedProperties(): array
    {
        return ['aMLSANCTIONSCHECK' => 'AML_SANCTIONS_CHECK'];
    }
}