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
class SmartLookupMetadataApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('billable', $data) && \is_int($data['billable'])) {
            $data['billable'] = (bool) $data['billable'];
        }
        if (\array_key_exists('thresholds', $data)) {
            $object->thresholds = $this->denormalizer->denormalize($data['thresholds'], \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApiThresholds::class, 'json', $context);
        }
        if (\array_key_exists('billable', $data)) {
            $object->billable = $data['billable'];
        }
        if (\array_key_exists('creditBureauVerification', $data)) {
            $object->creditBureauVerification = $this->denormalizer->denormalize($data['creditBureauVerification'], \Vouchsafe\OpenAPI\Model\RecordStringUnknown::class, 'json', $context);
        }
        if (\array_key_exists('onlineFootprintVerification', $data)) {
            $object->onlineFootprintVerification = $this->denormalizer->denormalize($data['onlineFootprintVerification'], \Vouchsafe\OpenAPI\Model\RecordStringUnknown::class, 'json', $context);
        }
        if (\array_key_exists('amlVerification', $data)) {
            $object->amlVerification = $this->denormalizer->denormalize($data['amlVerification'], \Vouchsafe\OpenAPI\Model\RecordStringUnknown::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('thresholds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class, 'thresholds');
        }
        $normalized = $data->thresholds === null ? null : $this->normalizer->normalize($data->thresholds, 'json', $context);
        $dataArray['thresholds'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('billable', get_object_vars($data)) && null !== ($data->billable ?? null)) {
            $dataArray['billable'] = $data->billable;
        }
        if (array_key_exists('creditBureauVerification', get_object_vars($data)) && null !== ($data->creditBureauVerification ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->creditBureauVerification, 'json', $context);
            $dataArray['creditBureauVerification'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('onlineFootprintVerification', get_object_vars($data)) && null !== ($data->onlineFootprintVerification ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->onlineFootprintVerification, 'json', $context);
            $dataArray['onlineFootprintVerification'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('amlVerification', get_object_vars($data)) && null !== ($data->amlVerification ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->amlVerification, 'json', $context);
            $dataArray['amlVerification'] = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class => false];
    }
}