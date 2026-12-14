<?php

namespace Vouchsafe\OpenAPI\Model;

class ValidationOutcomeApi
{
    /**
     * @var string
     */
    public string $status;
    /**
     * A short, machine-readable code for why the check failed, such as `EXPIRY_DATE_PASSED`.
     *
     * @var string
     */
    public string $failedReason;
}