<?php

namespace Vouchsafe\OpenAPI\Model;

class StepAddressCreditReferenceAgencyApi
{
    /**
     * Proof of address.
     *
     * @var string
     */
    public string $step;
    /**
     * Overall outcome of the address verification.
     *
     * @var string
     */
    public string $outcome;
    /**
     * When the user provided this evidence, in ISO 8601 format.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * How the user proved their address.
     *
     * @var string
     */
    public string $method;
    /**
     * The name and address checked with the official records.
     *
     * @var StepAddressCreditReferenceAgencyApiExtractedDetails
     */
    public StepAddressCreditReferenceAgencyApiExtractedDetails $extractedDetails;
}