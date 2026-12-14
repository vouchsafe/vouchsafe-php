<?php

namespace Vouchsafe\OpenAPI\Model;

class Flow
{
    /**
     * The ID of the flow, useful when requesting verifications
     *
     * @var string
     */
    public string $id;
    /**
     * The human-readable name of the flow
     *
     * @var string
     */
    public string $name;
    /**
     * When the flow was last modified, formatted as an ISO 8601 string
     *
     * @var string
     */
    public string $updatedAt;
    /**
     * When the flow was created, formatted as an ISO 8601 string
     *
     * @var string
     */
    public string $createdAt;
    /**
     * When the flow was archived, formatted as an ISO 8601 string. Defaults to null if the flow is active
     *
     * @var string|null
     */
    public ?string $archivedAt;
    /**
     * How many tokens the flow uses per completed verification. [What are tokens?](https://help.vouchsafe.id/en/articles/11075413-what-are-tokens)
     *
     * @var float
     */
    public float $tokensPerVerification;
}