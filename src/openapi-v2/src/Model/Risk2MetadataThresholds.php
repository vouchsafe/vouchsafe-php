<?php

namespace Vouchsafe\OpenAPI\V2\Model;

use Vouchsafe\OpenAPI\V2\Runtime\AdditionalAndPatternProperties;
use Vouchsafe\OpenAPI\V2\Runtime\AdditionalPropertiesInterface;
class Risk2MetadataThresholds implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * AML pass/fail threshold (0–100). Default: 96.
     *
     * @var float
     */
    protected $aml;
    /**
     * Online footprint pass/fail threshold (0–100). Default: 50.
     *
     * @var float
     */
    protected $onlineFootprint;
    /**
     * AML pass/fail threshold (0–100). Default: 96.
     *
     * @return float
     */
    public function getAml(): float
    {
        return $this->aml;
    }
    /**
     * AML pass/fail threshold (0–100). Default: 96.
     *
     * @param float $aml
     *
     * @return self
     */
    public function setAml(float $aml): self
    {
        $this->initialized['aml'] = true;
        $this->aml = $aml;
        return $this;
    }
    /**
     * Online footprint pass/fail threshold (0–100). Default: 50.
     *
     * @return float
     */
    public function getOnlineFootprint(): float
    {
        return $this->onlineFootprint;
    }
    /**
     * Online footprint pass/fail threshold (0–100). Default: 50.
     *
     * @param float $onlineFootprint
     *
     * @return self
     */
    public function setOnlineFootprint(float $onlineFootprint): self
    {
        $this->initialized['onlineFootprint'] = true;
        $this->onlineFootprint = $onlineFootprint;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['aml' => ['aml', 'getAml', 'setAml'], 'onlineFootprint' => ['online_footprint', 'getOnlineFootprint', 'setOnlineFootprint']];
    }
}