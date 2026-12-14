<?php

namespace Vouchsafe\OpenAPI\Model;

class AmlCheckApi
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
     * @var AmlCheckApiDetails
     */
    public AmlCheckApiDetails $details;
}