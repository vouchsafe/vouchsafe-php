<?php

namespace Vouchsafe\OpenAPI\Model;

class ArtefactApi
{
    /**
     * @var string
     */
    public string $role;
    /**
     * @var string
     */
    public string $key;
    /**
     * The file's media type, for artefacts uploaded as a document.
     *
     * @var string
     */
    public string $mimeType;
}