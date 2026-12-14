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
class SmartLookupInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\SmartLookupInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\SmartLookupInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\SmartLookupInput();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\SmartLookupInput::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('alerts_enabled', $data) && \is_int($data['alerts_enabled'])) {
            $data['alerts_enabled'] = (bool) $data['alerts_enabled'];
        }
        if (\array_key_exists('first_name', $data)) {
            $object->firstName = $data['first_name'];
        }
        if (\array_key_exists('last_name', $data)) {
            $object->lastName = $data['last_name'];
        }
        if (\array_key_exists('checks', $data)) {
            $values = [];
            foreach ($data['checks'] as $value) {
                $values[] = $value;
            }
            $object->checks = $values;
        }
        if (\array_key_exists('address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Vouchsafe\OpenAPI\Model\AddressInput::class, 'json', $context);
        }
        if (\array_key_exists('first_line_of_address', $data)) {
            $object->firstLineOfAddress = $data['first_line_of_address'];
        }
        if (\array_key_exists('postcode', $data)) {
            $object->postcode = $data['postcode'];
        }
        if (\array_key_exists('email', $data)) {
            $object->email = $data['email'];
        }
        if (\array_key_exists('phone', $data)) {
            $object->phone = $data['phone'];
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        if (\array_key_exists('thresholds', $data)) {
            $object->thresholds = $this->denormalizer->denormalize($data['thresholds'], \Vouchsafe\OpenAPI\Model\SmartLookupInputThresholds::class, 'json', $context);
        }
        if (\array_key_exists('alerts_enabled', $data)) {
            $object->alertsEnabled = $data['alerts_enabled'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SmartLookupInput::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SmartLookupInput::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('checks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SmartLookupInput::class, 'checks');
        }
        $values = null;
        if (null !== $data->checks) {
            $values = [];
            foreach ($data->checks as $value) {
                $values[] = $value;
            }
        }
        $dataArray['checks'] = $values;
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $normalized = $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['address'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('firstLineOfAddress', get_object_vars($data)) && null !== ($data->firstLineOfAddress ?? null)) {
            $dataArray['first_line_of_address'] = $data->firstLineOfAddress;
        }
        if (array_key_exists('postcode', get_object_vars($data)) && null !== ($data->postcode ?? null)) {
            $dataArray['postcode'] = $data->postcode;
        }
        if (array_key_exists('email', get_object_vars($data)) && null !== ($data->email ?? null)) {
            $dataArray['email'] = $data->email;
        }
        if (array_key_exists('phone', get_object_vars($data)) && null !== ($data->phone ?? null)) {
            $dataArray['phone'] = $data->phone;
        }
        if (array_key_exists('dateOfBirth', get_object_vars($data)) && null !== ($data->dateOfBirth ?? null)) {
            $dataArray['date_of_birth'] = $data->dateOfBirth;
        }
        if (array_key_exists('thresholds', get_object_vars($data)) && null !== ($data->thresholds ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->thresholds, 'json', $context);
            $dataArray['thresholds'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('alertsEnabled', get_object_vars($data)) && null !== ($data->alertsEnabled ?? null)) {
            $dataArray['alerts_enabled'] = $data->alertsEnabled;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\SmartLookupInput::class => false];
    }
}