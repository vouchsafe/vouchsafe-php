<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class OnlineFootprintChecksAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $pHONESCORE;
    /**
     * @var CheckResult
     */
    public CheckResult $eMAILSCORE;
    public function definedProperties(): array
    {
        return ['pHONESCORE' => 'PHONE_SCORE', 'eMAILSCORE' => 'EMAIL_SCORE'];
    }
}