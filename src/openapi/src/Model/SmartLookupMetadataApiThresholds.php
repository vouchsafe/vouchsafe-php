<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class SmartLookupMetadataApiThresholds implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var float
     */
    public float $onlineFootprint;
    /**
     * @var float
     */
    public float $aml;
    public function definedProperties(): array
    {
        return ['onlineFootprint' => 'onlineFootprint', 'aml' => 'aml'];
    }
}