<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOf implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadata
     */
    public CompoundIdentifiersCheckMrzPhotoIdFailedReasonAnyOfMetadata $metadata;
    /**
     * @var list<string>|list<string>|list<string>|list<string>|list<string>|list<string>
     */
    public array $failedReasons;
    /**
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['metadata' => 'metadata', 'failedReasons' => 'failed_reasons', 'status' => 'status'];
    }
}