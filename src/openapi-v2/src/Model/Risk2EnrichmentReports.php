<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class Risk2EnrichmentReports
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
     * @var Risk2OfficialRecordsReport
     */
    protected $officialRecords;
    /**
     * @var Risk2AmlReport
     */
    protected $aml;
    /**
     * @var Risk2OnlineFootprintReport
     */
    protected $onlineFootprint;
    /**
     * @var Risk2AdverseMediaReport
     */
    protected $adverseMedia;
    /**
     * @return Risk2OfficialRecordsReport
     */
    public function getOfficialRecords(): Risk2OfficialRecordsReport
    {
        return $this->officialRecords;
    }
    /**
     * @param Risk2OfficialRecordsReport $officialRecords
     *
     * @return self
     */
    public function setOfficialRecords(Risk2OfficialRecordsReport $officialRecords): self
    {
        $this->initialized['officialRecords'] = true;
        $this->officialRecords = $officialRecords;
        return $this;
    }
    /**
     * @return Risk2AmlReport
     */
    public function getAml(): Risk2AmlReport
    {
        return $this->aml;
    }
    /**
     * @param Risk2AmlReport $aml
     *
     * @return self
     */
    public function setAml(Risk2AmlReport $aml): self
    {
        $this->initialized['aml'] = true;
        $this->aml = $aml;
        return $this;
    }
    /**
     * @return Risk2OnlineFootprintReport
     */
    public function getOnlineFootprint(): Risk2OnlineFootprintReport
    {
        return $this->onlineFootprint;
    }
    /**
     * @param Risk2OnlineFootprintReport $onlineFootprint
     *
     * @return self
     */
    public function setOnlineFootprint(Risk2OnlineFootprintReport $onlineFootprint): self
    {
        $this->initialized['onlineFootprint'] = true;
        $this->onlineFootprint = $onlineFootprint;
        return $this;
    }
    /**
     * @return Risk2AdverseMediaReport
     */
    public function getAdverseMedia(): Risk2AdverseMediaReport
    {
        return $this->adverseMedia;
    }
    /**
     * @param Risk2AdverseMediaReport $adverseMedia
     *
     * @return self
     */
    public function setAdverseMedia(Risk2AdverseMediaReport $adverseMedia): self
    {
        $this->initialized['adverseMedia'] = true;
        $this->adverseMedia = $adverseMedia;
        return $this;
    }
}