<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class Risk2Metadata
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
     * @var Risk2MetadataThresholds
     */
    protected $thresholds;
    /**
     * Effective score thresholds used for the optional enrichment checks.
     *
     * @return Risk2MetadataThresholds
     */
    public function getThresholds(): Risk2MetadataThresholds
    {
        return $this->thresholds;
    }
    /**
     * Effective score thresholds used for the optional enrichment checks.
     *
     * @param Risk2MetadataThresholds $thresholds
     *
     * @return self
     */
    public function setThresholds(Risk2MetadataThresholds $thresholds): self
    {
        $this->initialized['thresholds'] = true;
        $this->thresholds = $thresholds;
        return $this;
    }
}