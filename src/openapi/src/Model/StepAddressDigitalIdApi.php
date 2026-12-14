<?php

namespace Vouchsafe\OpenAPI\Model;

class StepAddressDigitalIdApi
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
     * @var string
     */
    public string $evidenceType;
    /**
     * The address returned by the provider.
     *
     * @var StepAddressDigitalIdApiExtractedDetails
     */
    public StepAddressDigitalIdApiExtractedDetails $extractedDetails;
}