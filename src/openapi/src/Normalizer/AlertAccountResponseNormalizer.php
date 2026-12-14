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
class AlertAccountResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\AlertAccountResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\AlertAccountResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\AlertAccountResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('first_name', $data) && $data['first_name'] !== null) {
            $object->firstName = $data['first_name'];
        }
        elseif (\array_key_exists('first_name', $data)) {
            $object->firstName = null;
        }
        if (\array_key_exists('last_name', $data) && $data['last_name'] !== null) {
            $object->lastName = $data['last_name'];
        }
        elseif (\array_key_exists('last_name', $data)) {
            $object->lastName = null;
        }
        if (\array_key_exists('alerts_enabled_at', $data) && $data['alerts_enabled_at'] !== null) {
            $object->alertsEnabledAt = $data['alerts_enabled_at'];
        }
        elseif (\array_key_exists('alerts_enabled_at', $data)) {
            $object->alertsEnabledAt = null;
        }
        if (\array_key_exists('last_screened_at', $data) && $data['last_screened_at'] !== null) {
            $object->lastScreenedAt = $data['last_screened_at'];
        }
        elseif (\array_key_exists('last_screened_at', $data)) {
            $object->lastScreenedAt = null;
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('risk_type', $data) && $data['risk_type'] !== null) {
            $object->riskType = $data['risk_type'];
        }
        elseif (\array_key_exists('risk_type', $data)) {
            $object->riskType = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('alertsEnabledAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'alertsEnabledAt');
        }
        $dataArray['alerts_enabled_at'] = $data->alertsEnabledAt;
        if (!array_key_exists('lastScreenedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'lastScreenedAt');
        }
        $dataArray['last_screened_at'] = $data->lastScreenedAt;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (!array_key_exists('riskType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class, 'riskType');
        }
        $dataArray['risk_type'] = $data->riskType;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\AlertAccountResponse::class => false];
    }
}