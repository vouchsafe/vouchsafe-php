<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class VerifySupportingDocumentsPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The document file (PDF, JPG, or PNG, max 10MB)
     *
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    public $document;
    /**
     * The type of document (e.g., BankStatement, UtilityBill)
     *
     * @var string
     */
    public string $subType;
    /**
     * Minimum document age in months (optional)
     *
     * @var string
     */
    public string $minimumDocumentLength;
    public function definedProperties(): array
    {
        return ['document' => 'document', 'subType' => 'sub_type', 'minimumDocumentLength' => 'minimum_document_length'];
    }
}