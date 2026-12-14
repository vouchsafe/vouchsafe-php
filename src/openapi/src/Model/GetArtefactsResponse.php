<?php

namespace Vouchsafe\OpenAPI\Model;

class GetArtefactsResponse
{
    /**
     * The requested artefact key
     *
     * @var string
     */
    public string $artefactKey;
    /**
     * Time-limited pre-signed URL to download the file
     *
     * @var string
     */
    public string $downloadUrl;
    /**
     * Expiry time of the download URL (ISO 8601 UTC)
     *
     * @var string
     */
    public string $expiresAt;
    /**
     * Number of seconds until the download URL expires
     *
     * @var float
     */
    public float $expiresInSeconds;
}