<?php

namespace Vouchsafe\OpenAPI\Model;

class AlertAccountDetailResponse
{
    /**
     * @var string
     */
    public string $id;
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
    public ?string $email;
    /**
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * @var string|null
     */
    public ?string $alertsEnabledAt;
    /**
     * @var string|null
     */
    public ?string $lastScreenedAt;
    /**
     * @var string
     */
    public string $createdAt;
    /**
     * @var list<AMLAlertResponse>|list<FraudBlocklistAlertResponse>
     */
    public array $alerts;
}