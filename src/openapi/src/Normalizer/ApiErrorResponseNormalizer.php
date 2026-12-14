<?php

namespace Vouchsafe\OpenAPI\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Vouchsafe\OpenAPI\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Vouchsafe\OpenAPI\Model\ApiErrorResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\ApiErrorResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\ApiErrorResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\ApiErrorResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status_code', $data) && \is_int($data['status_code'])) {
            $data['status_code'] = (float) $data['status_code'];
        }
        if (\array_key_exists('retry_after_seconds', $data) && \is_int($data['retry_after_seconds'])) {
            $data['retry_after_seconds'] = (float) $data['retry_after_seconds'];
        }
        if (\array_key_exists('status_code', $data)) {
            $object->statusCode = $data['status_code'];
        }
        if (\array_key_exists('message', $data)) {
            $object->message = $data['message'];
        }
        if (\array_key_exists('error_detail', $data)) {
            $object->errorDetail = $data['error_detail'];
        }
        if (\array_key_exists('failedReason', $data)) {
            $object->failedReason = $data['failedReason'];
        }
        if (\array_key_exists('error_code', $data)) {
            $object->errorCode = $data['error_code'];
        }
        if (\array_key_exists('retry_after_seconds', $data)) {
            $object->retryAfterSeconds = $data['retry_after_seconds'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('statusCode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\ApiErrorResponse::class, 'statusCode');
        }
        $dataArray['status_code'] = $data->statusCode;
        if (!array_key_exists('message', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\ApiErrorResponse::class, 'message');
        }
        $dataArray['message'] = $data->message;
        if (array_key_exists('errorDetail', get_object_vars($data)) && null !== ($data->errorDetail ?? null)) {
            $dataArray['error_detail'] = $data->errorDetail;
        }
        if (array_key_exists('failedReason', get_object_vars($data)) && null !== ($data->failedReason ?? null)) {
            $dataArray['failedReason'] = $data->failedReason;
        }
        if (array_key_exists('errorCode', get_object_vars($data)) && null !== ($data->errorCode ?? null)) {
            $dataArray['error_code'] = $data->errorCode;
        }
        if (array_key_exists('retryAfterSeconds', get_object_vars($data)) && null !== ($data->retryAfterSeconds ?? null)) {
            $dataArray['retry_after_seconds'] = $data->retryAfterSeconds;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\ApiErrorResponse::class => false];
    }
}