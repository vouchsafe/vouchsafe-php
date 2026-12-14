<?php

namespace Vouchsafe\OpenAPI\Model;

class AlertAccountResponse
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
     * @var string
     */
    public string $status;
    /**
     * @var string|null
     */
    public ?string $riskType;
}