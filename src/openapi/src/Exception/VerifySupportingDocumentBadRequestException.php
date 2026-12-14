<?php

namespace Vouchsafe\OpenAPI\Exception;

class VerifySupportingDocumentBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Vouchsafe\OpenAPI\Model\ApiErrorResponse
         */
        private readonly \Vouchsafe\OpenAPI\Model\ApiErrorResponse $apiErrorResponse,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Bad request - invalid payload, missing fields, or unsupported file type');
    }
    public function getApiErrorResponse(): \Vouchsafe\OpenAPI\Model\ApiErrorResponse
    {
        return $this->apiErrorResponse;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}