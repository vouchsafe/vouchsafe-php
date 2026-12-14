<?php

namespace Vouchsafe\OpenAPI\Model;

class SupportingDocumentDetailsApi
{
    /**
     * First name, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $firstName;
    /**
     * Last name, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * Date of birth, if birth certificate was used.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * First line of address, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $firstLineOfAddress;
    /**
     * Postcode, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $postcode;
    /**
     * Structured address, or null when only inline fields are available.
     *
     * @var SupportingDocumentDetailsApiAddress|null
     */
    public ?SupportingDocumentDetailsApiAddress $address;
    /**
     * What the uploaded document was categorised as.
     *
     * @var string|null
     */
    public ?string $documentCategory;
    /**
     * The date of the document.
     *
     * @var string|null
     */
    public ?string $documentDate;
    /**
     * The issuer of the document.
     *
     * @var string|null
     */
    public ?string $issuer;
}