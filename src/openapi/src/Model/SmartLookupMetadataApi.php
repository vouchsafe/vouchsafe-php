<?php

namespace Vouchsafe\OpenAPI\Model;

class SmartLookupMetadataApi
{
    /**
     * The thresholds used for aml and onlineFootprint checks. Defaults to aml: 96, onlineFootprint: 50
     *
     * @var SmartLookupMetadataApiThresholds
     */
    public SmartLookupMetadataApiThresholds $thresholds;
    /**
     * Whether tokens were charged for this lookup. False when served entirely from the 4-hour cache. Defaults to true for lookups predating this field.
     *
     * @var bool
     */
    public bool $billable;
    /**
     * Construct a type with a set of properties K of type T
     *
     * @var RecordStringUnknown
     */
    public RecordStringUnknown $creditBureauVerification;
    /**
     * Construct a type with a set of properties K of type T
     *
     * @var RecordStringUnknown
     */
    public RecordStringUnknown $onlineFootprintVerification;
    /**
     * Construct a type with a set of properties K of type T
     *
     * @var RecordStringUnknown
     */
    public RecordStringUnknown $amlVerification;
}