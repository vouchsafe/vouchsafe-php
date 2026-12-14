<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class SmartLookupInputThresholds implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Minimum score required to pass AML check (0-100)
     *
     * @var float
     */
    public float $aml;
    /**
     * Minimum score required to pass online footprint check (0-100)
     *
     * @var float
     */
    public float $onlineFootprint;
    public function definedProperties(): array
    {
        return ['aml' => 'aml', 'onlineFootprint' => 'onlineFootprint'];
    }
}