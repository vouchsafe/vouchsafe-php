<?php

namespace Vouchsafe\OpenAPI\V2\Model;

class EnrichmentReports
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
     * @var OfficialRecordsReport
     */
    protected $officialRecords;
    /**
     * @var OfficialRecordsReport
     */
    protected $creditBureau;
    /**
     * @var OnlineFootprintVerificationReport
     */
    protected $onlineFootprint;
    /**
     * @var AmlVerificationReport
     */
    protected $aml;
    /**
     * @var AdverseMediaRiskReport
     */
    protected $adverseMedia;
    /**
     * @return OfficialRecordsReport
     */
    public function getOfficialRecords(): OfficialRecordsReport
    {
        return $this->officialRecords;
    }
    /**
     * @param OfficialRecordsReport $officialRecords
     *
     * @return self
     */
    public function setOfficialRecords(OfficialRecordsReport $officialRecords): self
    {
        $this->initialized['officialRecords'] = true;
        $this->officialRecords = $officialRecords;
        return $this;
    }
    /**
     * @return OfficialRecordsReport
     */
    public function getCreditBureau(): OfficialRecordsReport
    {
        return $this->creditBureau;
    }
    /**
     * @param OfficialRecordsReport $creditBureau
     *
     * @return self
     */
    public function setCreditBureau(OfficialRecordsReport $creditBureau): self
    {
        $this->initialized['creditBureau'] = true;
        $this->creditBureau = $creditBureau;
        return $this;
    }
    /**
     * @return OnlineFootprintVerificationReport
     */
    public function getOnlineFootprint(): OnlineFootprintVerificationReport
    {
        return $this->onlineFootprint;
    }
    /**
     * @param OnlineFootprintVerificationReport $onlineFootprint
     *
     * @return self
     */
    public function setOnlineFootprint(OnlineFootprintVerificationReport $onlineFootprint): self
    {
        $this->initialized['onlineFootprint'] = true;
        $this->onlineFootprint = $onlineFootprint;
        return $this;
    }
    /**
     * @return AmlVerificationReport
     */
    public function getAml(): AmlVerificationReport
    {
        return $this->aml;
    }
    /**
     * @param AmlVerificationReport $aml
     *
     * @return self
     */
    public function setAml(AmlVerificationReport $aml): self
    {
        $this->initialized['aml'] = true;
        $this->aml = $aml;
        return $this;
    }
    /**
     * @return AdverseMediaRiskReport
     */
    public function getAdverseMedia(): AdverseMediaRiskReport
    {
        return $this->adverseMedia;
    }
    /**
     * @param AdverseMediaRiskReport $adverseMedia
     *
     * @return self
     */
    public function setAdverseMedia(AdverseMediaRiskReport $adverseMedia): self
    {
        $this->initialized['adverseMedia'] = true;
        $this->adverseMedia = $adverseMedia;
        return $this;
    }
}