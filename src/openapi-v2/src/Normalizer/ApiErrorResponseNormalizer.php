<?php

namespace Vouchsafe\OpenAPI\V2\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ApiErrorResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status_code', $data) && \is_int($data['status_code'])) {
            $data['status_code'] = (float) $data['status_code'];
        }
        if (\array_key_exists('retry_after_seconds', $data) && \is_int($data['retry_after_seconds'])) {
            $data['retry_after_seconds'] = (float) $data['retry_after_seconds'];
        }
        if (\array_key_exists('status_code', $data)) {
            $object->setStatusCode($data['status_code']);
        }
        if (\array_key_exists('message', $data)) {
            $object->setMessage($data['message']);
        }
        if (\array_key_exists('error_detail', $data)) {
            $object->setErrorDetail($data['error_detail']);
        }
        if (\array_key_exists('failedReason', $data)) {
            $object->setFailedReason($data['failedReason']);
        }
        if (\array_key_exists('error_code', $data)) {
            $object->setErrorCode($data['error_code']);
        }
        if (\array_key_exists('retry_after_seconds', $data)) {
            $object->setRetryAfterSeconds($data['retry_after_seconds']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['status_code'] = $data->getStatusCode();
        $dataArray['message'] = $data->getMessage();
        if ($data->isInitialized('errorDetail') && null !== $data->getErrorDetail()) {
            $dataArray['error_detail'] = $data->getErrorDetail();
        }
        if ($data->isInitialized('failedReason') && null !== $data->getFailedReason()) {
            $dataArray['failedReason'] = $data->getFailedReason();
        }
        if ($data->isInitialized('errorCode') && null !== $data->getErrorCode()) {
            $dataArray['error_code'] = $data->getErrorCode();
        }
        if ($data->isInitialized('retryAfterSeconds') && null !== $data->getRetryAfterSeconds()) {
            $dataArray['retry_after_seconds'] = $data->getRetryAfterSeconds();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\V2\Model\ApiErrorResponse::class => false];
    }
}