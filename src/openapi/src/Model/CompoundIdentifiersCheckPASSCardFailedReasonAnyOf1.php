<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class CompoundIdentifiersCheckPASSCardFailedReasonAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CompoundIdentifiersCheckPASSCardFailedReasonAnyOf1Metadata
     */
    public CompoundIdentifiersCheckPASSCardFailedReasonAnyOf1Metadata $metadata;
    /**
     * @var list<string>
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