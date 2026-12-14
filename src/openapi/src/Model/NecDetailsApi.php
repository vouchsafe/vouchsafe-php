<?php

namespace Vouchsafe\OpenAPI\Model;

class NecDetailsApi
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
     * Card number (16 digits), if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $documentNumber;
    /**
     * ITSO Shell Reference Number (18 digits), if extracted. Otherwise null.
     *
     * @var string|null
     */
    public ?string $smartCardNumber;
}