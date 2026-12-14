<?php

namespace Vouchsafe\OpenAPI\Model;

class AmlMatchApi
{
    /**
     * Unique identifier for the matched entity.
     *
     * @var string
     */
    public string $id;
    /**
     * Display name of the matched entity.
     *
     * @var string
     */
    public string $caption;
    /**
     * Similarity score for this match.
     *
     * @var float
     */
    public float $score;
    /**
     * ISO 8601 date when the entity was first seen in the sanctions list.
     *
     * @var string
     */
    public string $firstSeen;
    /**
     * ISO 8601 date when the entity was last seen in the sanctions list.
     *
     * @var string
     */
    public string $lastSeen;
    /**
     * @var AmlMatchApiProperties
     */
    public AmlMatchApiProperties $properties;
}