<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class OnlineFootprintChecksAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $eMAILSCORE;
    /**
     * @var CheckResult
     */
    public CheckResult $pHONESCORE;
    public function definedProperties(): array
    {
        return ['eMAILSCORE' => 'EMAIL_SCORE', 'pHONESCORE' => 'PHONE_SCORE'];
    }
}