<?php

namespace Vouchsafe\OpenAPI\Model;

class OfaCheckApi
{
    /**
     * @var string
     */
    public string $check;
    /**
     * @var string
     */
    public string $outcome;
    /**
     * @var OfaCheckApiDetails
     */
    public OfaCheckApiDetails $details;
}