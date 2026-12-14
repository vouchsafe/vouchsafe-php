<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class CompoundIdentifiersCheckPASSCardFailedReasonAnyOf implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CompoundIdentifiersCheckPASSCardFailedReasonAnyOfMetadata
     */
    public CompoundIdentifiersCheckPASSCardFailedReasonAnyOfMetadata $metadata;
    /**
     * @var list<string>|list<string>|list<string>|list<string>|list<string>|list<string>|list<string>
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