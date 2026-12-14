<?php

namespace Vouchsafe\OpenAPI\Model;

class CreateTeamInput
{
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
     * Path to the team's logo image.
     *
     * @var string
     */
    public string $logoUrl;
    /**
     * Email addresses of users to add as team administrators.
     *
     * @var list<string>
     */
    public array $teamAdminEmails;
    /**
     * @var string
     */
    public string $flowTemplate;
}