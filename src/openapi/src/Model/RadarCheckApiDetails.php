<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RadarCheckApiDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var RadarCheckApiDetailsValidations
     */
    public RadarCheckApiDetailsValidations $validations;
    public function definedProperties(): array
    {
        return ['validations' => 'validations'];
    }
}