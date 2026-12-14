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
class DrivingLicenceExtractedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\DrivingLicenceExtractedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\DrivingLicenceExtractedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\DrivingLicenceExtractedDetails();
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
        if (\array_key_exists('document_number', $data) && $data['document_number'] !== null) {
            $object->documentNumber = $data['document_number'];
        }
        elseif (\array_key_exists('document_number', $data)) {
            $object->documentNumber = null;
        }
        if (\array_key_exists('date_of_birth', $data) && $data['date_of_birth'] !== null) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        elseif (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = null;
        }
        if (\array_key_exists('expiration_date', $data) && $data['expiration_date'] !== null) {
            $object->expirationDate = $data['expiration_date'];
        }
        elseif (\array_key_exists('expiration_date', $data)) {
            $object->expirationDate = null;
        }
        if (\array_key_exists('issuing_authority', $data) && $data['issuing_authority'] !== null) {
            $object->issuingAuthority = $data['issuing_authority'];
        }
        elseif (\array_key_exists('issuing_authority', $data)) {
            $object->issuingAuthority = null;
        }
        if (\array_key_exists('date_of_issue', $data) && $data['date_of_issue'] !== null) {
            $object->dateOfIssue = $data['date_of_issue'];
        }
        elseif (\array_key_exists('date_of_issue', $data)) {
            $object->dateOfIssue = null;
        }
        if (\array_key_exists('issuing_country', $data) && $data['issuing_country'] !== null) {
            $object->issuingCountry = $data['issuing_country'];
        }
        elseif (\array_key_exists('issuing_country', $data)) {
            $object->issuingCountry = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['first_name'] = $data->firstName;
        $dataArray['last_name'] = $data->lastName;
        $dataArray['document_number'] = $data->documentNumber;
        $dataArray['date_of_birth'] = $data->dateOfBirth;
        $dataArray['expiration_date'] = $data->expirationDate;
        $dataArray['issuing_authority'] = $data->issuingAuthority;
        $dataArray['date_of_issue'] = $data->dateOfIssue;
        $dataArray['issuing_country'] = $data->issuingCountry;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\DrivingLicenceExtractedDetails::class => false];
    }
}