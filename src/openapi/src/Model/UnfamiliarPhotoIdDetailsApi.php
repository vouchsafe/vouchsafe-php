<?php

namespace Vouchsafe\OpenAPI\Model;

class UnfamiliarPhotoIdDetailsApi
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
     * Date of birth, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * Document number, if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $documentNumber;
    /**
     * Expiry date, if present and extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $expirationDate;
}