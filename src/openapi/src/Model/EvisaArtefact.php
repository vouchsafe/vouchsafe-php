<?php

namespace Vouchsafe\OpenAPI\Model;

class EvisaArtefact
{
    /**
     * @var string
     */
    public string $role;
    /**
     * Pre-signed download URL. Expires after `expires_in_seconds`.
     *
     * @var string
     */
    public string $downloadUrl;
    /**
     * ISO 8601 timestamp when the download URL expires.
     *
     * @var string
     */
    public string $expiresAt;
    /**
     * Time in seconds until the download URL expires (1800 seconds / 30 minutes).
     *
     * @var float
     */
    public float $expiresInSeconds;
}