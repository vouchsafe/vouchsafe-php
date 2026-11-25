<?php

namespace Vouchsafe\OpenAPI\V2\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Psr\Http\Message\ResponseInterface;
}