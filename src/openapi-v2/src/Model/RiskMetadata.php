<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class RiskMetadata
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * Effective score thresholds used for the optional enrichment checks.
     *
     * @var RiskMetadataThresholds
     */
    protected $thresholds;
    /**
     * Effective score thresholds used for the optional enrichment checks.
     *
     * @return RiskMetadataThresholds
     */
    public function getThresholds(): RiskMetadataThresholds
    {
        return $this->thresholds;
    }
    /**
     * Effective score thresholds used for the optional enrichment checks.
     *
     * @param RiskMetadataThresholds $thresholds
     *
     * @return self
     */
    public function setThresholds(RiskMetadataThresholds $thresholds): self
    {
        $this->initialized['thresholds'] = true;
        $this->thresholds = $thresholds;
        return $this;
    }
}