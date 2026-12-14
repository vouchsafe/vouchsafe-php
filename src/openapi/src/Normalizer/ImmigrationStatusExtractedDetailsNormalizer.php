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
class ImmigrationStatusExtractedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('first_name', $data)) {
            $object->firstName = $data['first_name'];
        }
        if (\array_key_exists('last_name', $data)) {
            $object->lastName = $data['last_name'];
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        if (\array_key_exists('share_code', $data)) {
            $object->shareCode = $data['share_code'];
        }
        if (\array_key_exists('reference_number', $data)) {
            $object->referenceNumber = $data['reference_number'];
        }
        if (\array_key_exists('expiration_date', $data) && $data['expiration_date'] !== null) {
            $object->expirationDate = $data['expiration_date'];
        }
        elseif (\array_key_exists('expiration_date', $data)) {
            $object->expirationDate = null;
        }
        if (\array_key_exists('nationality', $data)) {
            $object->nationality = $data['nationality'];
        }
        if (\array_key_exists('immigration_status', $data)) {
            $object->immigrationStatus = $data['immigration_status'];
        }
        if (\array_key_exists('valid_from', $data) && $data['valid_from'] !== null) {
            $object->validFrom = $data['valid_from'];
        }
        elseif (\array_key_exists('valid_from', $data)) {
            $object->validFrom = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('firstName', get_object_vars($data)) && null !== ($data->firstName ?? null)) {
            $dataArray['first_name'] = $data->firstName;
        }
        if (array_key_exists('lastName', get_object_vars($data)) && null !== ($data->lastName ?? null)) {
            $dataArray['last_name'] = $data->lastName;
        }
        if (array_key_exists('dateOfBirth', get_object_vars($data)) && null !== ($data->dateOfBirth ?? null)) {
            $dataArray['date_of_birth'] = $data->dateOfBirth;
        }
        if (array_key_exists('shareCode', get_object_vars($data)) && null !== ($data->shareCode ?? null)) {
            $dataArray['share_code'] = $data->shareCode;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $dataArray['reference_number'] = $data->referenceNumber;
        }
        if (array_key_exists('expirationDate', get_object_vars($data)) && null !== ($data->expirationDate ?? null)) {
            $dataArray['expiration_date'] = $data->expirationDate;
        }
        if (array_key_exists('nationality', get_object_vars($data)) && null !== ($data->nationality ?? null)) {
            $dataArray['nationality'] = $data->nationality;
        }
        if (array_key_exists('immigrationStatus', get_object_vars($data)) && null !== ($data->immigrationStatus ?? null)) {
            $dataArray['immigration_status'] = $data->immigrationStatus;
        }
        if (array_key_exists('validFrom', get_object_vars($data)) && null !== ($data->validFrom ?? null)) {
            $dataArray['valid_from'] = $data->validFrom;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\ImmigrationStatusExtractedDetails::class => false];
    }
}