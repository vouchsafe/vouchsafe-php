<?php

namespace Vouchsafe\OpenAPI\Model;

class RequestVerificationResponse
{
    /**
     * A unique URL to redirect the user to or embed in an iframe.
     *
     * @var string
     */
    public string $url;
    /**
     * A unique ID for the verification session, for you to track progress.
     *
     * @var string
     */
    public string $id;
    /**
     * The flow it belongs to.
     *
     * @var string
     */
    public string $flowId;
    /**
     * To be deprecated - use flow_id instead.
     *
     * @var string
     */
    public string $workflowId;
    /**
     * When the user will stop getting reminders.
     *
     * @var string
     */
    public string $expiresAt;
}