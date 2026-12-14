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
class ImmigrationStatusDetailsApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\ImmigrationStatusDetailsApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\ImmigrationStatusDetailsApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\ImmigrationStatusDetailsApi();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('date_of_birth', $data) && $data['date_of_birth'] !== null) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        elseif (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = null;
        }
        if (\array_key_exists('share_code', $data) && $data['share_code'] !== null) {
            $object->shareCode = $data['share_code'];
        }
        elseif (\array_key_exists('share_code', $data)) {
            $object->shareCode = null;
        }
        if (\array_key_exists('reference_number', $data) && $data['reference_number'] !== null) {
            $object->referenceNumber = $data['reference_number'];
        }
        elseif (\array_key_exists('reference_number', $data)) {
            $object->referenceNumber = null;
        }
        if (\array_key_exists('immigration_status', $data) && $data['immigration_status'] !== null) {
            $object->immigrationStatus = $data['immigration_status'];
        }
        elseif (\array_key_exists('immigration_status', $data)) {
            $object->immigrationStatus = null;
        }
        if (\array_key_exists('nationality', $data) && $data['nationality'] !== null) {
            $object->nationality = $data['nationality'];
        }
        elseif (\array_key_exists('nationality', $data)) {
            $object->nationality = null;
        }
        if (\array_key_exists('expiration_date', $data) && $data['expiration_date'] !== null) {
            $object->expirationDate = $data['expiration_date'];
        }
        elseif (\array_key_exists('expiration_date', $data)) {
            $object->expirationDate = null;
        }
        if (\array_key_exists('issue_date', $data) && $data['issue_date'] !== null) {
            $object->issueDate = $data['issue_date'];
        }
        elseif (\array_key_exists('issue_date', $data)) {
            $object->issueDate = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['first_name'] = $data->firstName;
        $dataArray['last_name'] = $data->lastName;
        $dataArray['date_of_birth'] = $data->dateOfBirth;
        $dataArray['share_code'] = $data->shareCode;
        $dataArray['reference_number'] = $data->referenceNumber;
        $dataArray['immigration_status'] = $data->immigrationStatus;
        $dataArray['nationality'] = $data->nationality;
        $dataArray['expiration_date'] = $data->expirationDate;
        $dataArray['issue_date'] = $data->issueDate;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\ImmigrationStatusDetailsApi::class => false];
    }
}