<?php

namespace Vouchsafe\OpenAPI\Model;

class FailDocumentFaceErrorCode
{
    /**
     * @var string
     */
    public string $status;
    /**
     * @var list<string>
     */
    public array $failedReasons;
}