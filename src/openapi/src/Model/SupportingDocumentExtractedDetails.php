<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentExtractedDetails
{
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
    /**
     * @var string|null
     */
    public ?string $firstLineOfAddress;
    /**
     * @var string|null
     */
    public ?string $postcode;
    /**
     * Structured addresses, named and shaped as in GET /smart-lookups/postcode.
     * Extraction produces at most one address; empty when no address fields
     * were extracted.
     *
     * @var list<SupportingDocumentExtractedAddress>
     */
    public array $addressesFormatted;
    /**
     * @var string|null
     */
    public ?string $documentDate;
    /**
     * @var string|null
     */
    public ?string $documentCategory;
    /**
     * @var string|null
     */
    public ?string $uniqueIdentifier;
    /**
     * @var string|null
     */
    public ?string $issuer;
}