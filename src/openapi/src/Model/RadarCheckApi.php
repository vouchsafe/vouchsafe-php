<?php

namespace Vouchsafe\OpenAPI\Model;

class RadarCheckApi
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
     * @var RadarCheckApiDetails
     */
    public RadarCheckApiDetails $details;
}