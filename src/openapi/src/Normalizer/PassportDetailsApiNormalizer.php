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
class PassportDetailsApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\PassportDetailsApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\PassportDetailsApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\PassportDetailsApi();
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
        if (\array_key_exists('document_number', $data) && $data['document_number'] !== null) {
            $object->documentNumber = $data['document_number'];
        }
        elseif (\array_key_exists('document_number', $data)) {
            $object->documentNumber = null;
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
        if (\array_key_exists('issuing_country', $data) && $data['issuing_country'] !== null) {
            $object->issuingCountry = $data['issuing_country'];
        }
        elseif (\array_key_exists('issuing_country', $data)) {
            $object->issuingCountry = null;
        }
        if (\array_key_exists('mrz_code', $data) && $data['mrz_code'] !== null) {
            $object->mrzCode = $data['mrz_code'];
        }
        elseif (\array_key_exists('mrz_code', $data)) {
            $object->mrzCode = null;
        }
        if (\array_key_exists('icao_format', $data) && $data['icao_format'] !== null) {
            $object->icaoFormat = $data['icao_format'];
        }
        elseif (\array_key_exists('icao_format', $data)) {
            $object->icaoFormat = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['first_name'] = $data->firstName;
        $dataArray['last_name'] = $data->lastName;
        $dataArray['date_of_birth'] = $data->dateOfBirth;
        $dataArray['document_number'] = $data->documentNumber;
        $dataArray['expiration_date'] = $data->expirationDate;
        if (array_key_exists('issueDate', get_object_vars($data)) && null !== ($data->issueDate ?? null)) {
            $dataArray['issue_date'] = $data->issueDate;
        }
        $dataArray['issuing_country'] = $data->issuingCountry;
        $dataArray['mrz_code'] = $data->mrzCode;
        $dataArray['icao_format'] = $data->icaoFormat;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\PassportDetailsApi::class => false];
    }
}