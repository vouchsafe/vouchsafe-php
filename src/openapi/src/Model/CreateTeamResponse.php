<?php

namespace Vouchsafe\OpenAPI\Model;

class CreateTeamResponse
{
    /**
     * Unique identifier for the created team
     *
     * @var string
     */
    public string $id;
    /**
     * The name of the team.
     *
     * @var string
     */
    public string $name;
    /**
     * The public name of the team, shown in end-user facing screens and communications. If set, overrides the name.
     *
     * @var string
     */
    public string $publicName;
    /**
     * ISO 8601 timestamp of team creation
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Production API credentials for this team
     *
     * @var CreateTeamResponseCredentials
     */
    public CreateTeamResponseCredentials $credentials;
}