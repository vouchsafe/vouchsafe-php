<?php

namespace Vouchsafe\OpenAPI\Model;

class SmartLookupInput
{
    /**
     * (required) — Given name(s)
     *
     * @var string
     */
    public string $firstName;
    /**
     * (required) — Family name
     *
     * @var string
     */
    public string $lastName;
    /**
     * (required)
     *
     * @var list<string>
     */
    public array $checks;
    /**
     * @var AddressInput
     */
    public AddressInput $address;
    /**
     * To be deprecated. Use `address` instead.
     *
     * @var string
     */
    public string $firstLineOfAddress;
    /**
     * To be deprecated. Use `address` instead.
     *
     * @var string
     */
    public string $postcode;
    /**
     * (conditionally required) — Email address. Either email or phone is required when checks includes OnlineFootprint; otherwise optional.
     *
     * @var string
     */
    public string $email;
    /**
     * (conditionally required) — Phone number in E.164 format. Either email or phone is required when checks includes OnlineFootprint; otherwise optional.
     * For CreditBureau checks, providing a UK phone number can improve match rates by enabling matching against mobile data.
     *
     * @var string
     */
    public string $phone;
    /**
     * (conditionally required) — Required when checks includes CreditBureau or AML; otherwise optional. Format as YYYY-MM-DD or ISO 8601
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * (conditionally required) — Used to set a threshold for OnlineFootprint and AML checks, otherwise defaulting to 50 and 96 for OnlineFootprint and AML respectively
     *
     * @var SmartLookupInputThresholds
     */
    public SmartLookupInputThresholds $thresholds;
    /**
     * (optional) When true, enables ongoing AML monitoring for this lookup.
     * Requires the Alerts feature entitlement.
     *
     * @var bool
     */
    public bool $alertsEnabled;
}