<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadata implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var mixed
     */
    public $mismatches;
    public function definedProperties(): array
    {
        return ['mismatches' => 'mismatches'];
    }
}