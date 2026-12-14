<?php

namespace Vouchsafe\OpenAPI\Model;

class Team
{
    /**
     * The client ID of the team, as shown in the dashboard
     *
     * @var string
     */
    public string $id;
    /**
     * The name of the team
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
     * Which plan is the team on?
     *
     * @var string
     */
    public string $plan;
    /**
     * Path to the team's logo image
     *
     * @var string
     */
    public string $logoUrl;
    /**
     * When the team's details were last changed, formatted as an ISO 8601 string
     *
     * @var string
     */
    public string $updatedAt;
    /**
     * When the team was created, formatted as an ISO 8601 string
     *
     * @var string
     */
    public string $createdAt;
}