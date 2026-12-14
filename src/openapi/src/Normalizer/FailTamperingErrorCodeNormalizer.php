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
class FailTamperingErrorCodeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\FailTamperingErrorCode();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('failed_reasons', $data)) {
            $values = [];
            foreach ($data['failed_reasons'] as $value) {
                $value_1 = $value;
                if (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                }
                $values[] = $value_1;
            }
            $object->failedReasons = $values;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (!array_key_exists('failedReasons', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class, 'failedReasons');
        }
        $values = null;
        if (null !== $data->failedReasons) {
            $values = [];
            foreach ($data->failedReasons as $value) {
                $value_1 = $value;
                if (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                } elseif (is_string($value)) {
                    $value_1 = $value;
                }
                $values[] = $value_1;
            }
        }
        $dataArray['failed_reasons'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\FailTamperingErrorCode::class => false];
    }
}