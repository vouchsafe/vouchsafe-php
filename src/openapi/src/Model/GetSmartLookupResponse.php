<?php

namespace Vouchsafe\OpenAPI\Model;

class GetSmartLookupResponse
{
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $teamId;
    /**
     * @var list<string>
     */
    public array $checks;
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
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
    /**
     * Structured address.
     *
     * @var GetSmartLookupResponseAddress|null
     */
    public ?GetSmartLookupResponseAddress $address;
    /**
     * @var string
     */
    public string $dateOfBirth;
    /**
     * @var string
     */
    public string $email;
    /**
     * @var string
     */
    public string $phone;
    /**
     * @var CreditBureauVerificationReport
     */
    public CreditBureauVerificationReport $creditBureauVerificationReport;
    /**
     * @var OnlineFootprintVerificationReport
     */
    public OnlineFootprintVerificationReport $onlineFootprintVerificationReport;
    /**
     * @var AmlVerificationReport
     */
    public AmlVerificationReport $amlVerificationReport;
    /**
     * Whether tokens were charged for this lookup. `false` when the result was served from the four-hour cache.
     *
     * @var bool
     */
    public bool $billable;
    /**
     * @var SmartLookupMetadataApi
     */
    public SmartLookupMetadataApi $metadata;
    /**
     * When ongoing AML monitoring was turned on for this person (ISO 8601), or `null` if monitoring isn't active. See the [Alerts API](https://docs.vouchsafe.id/api/v1/toggle-alerts).
     *
     * @var string|null
     */
    public ?string $alertsEnabledAt;
    /**
     * When the lookup was run (ISO 8601).
     *
     * @var string
     */
    public string $createdAt;
}