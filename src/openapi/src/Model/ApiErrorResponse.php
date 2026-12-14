<?php

namespace Vouchsafe\OpenAPI\Model;

class ApiErrorResponse
{
    /**
     * @var float
     */
    public float $statusCode;
    /**
     * @var string
     */
    public string $message;
    /**
     * @var mixed
     */
    public $errorDetail;
    /**
     * @var string
     */
    public string $failedReason;
    /**
     * @var string
     */
    public string $errorCode;
    /**
     * @var float
     */
    public float $retryAfterSeconds;
}