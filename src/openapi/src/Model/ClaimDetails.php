<?php

namespace Vouchsafe\OpenAPI\Model;

use Vouchsafe\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ClaimDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $phoneNumber;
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
    public ?string $dateOfBirth;
    /**
     * Structured address, or `null` for verifications with only the flat address fields.
     *
     * @var ClaimDetailsAddress|null
     */
    public ?ClaimDetailsAddress $address;
    /**
     * To be deprecated. Use `address` instead.
     *
     * @var string|null
     */
    public ?string $firstLineOfAddress;
    /**
     * To be deprecated. Use `address` instead.
     *
     * @var string|null
     */
    public ?string $postcode;
    public function definedProperties(): array
    {
        return ['email' => 'email', 'phoneNumber' => 'phone_number', 'firstName' => 'first_name', 'lastName' => 'last_name', 'dateOfBirth' => 'date_of_birth', 'address' => 'address', 'firstLineOfAddress' => 'first_line_of_address', 'postcode' => 'postcode'];
    }
}