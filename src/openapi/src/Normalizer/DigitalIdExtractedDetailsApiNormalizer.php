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
class DigitalIdExtractedDetailsApiNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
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
        if (\array_key_exists('first_line_of_address', $data) && $data['first_line_of_address'] !== null) {
            $object->firstLineOfAddress = $data['first_line_of_address'];
        }
        elseif (\array_key_exists('first_line_of_address', $data)) {
            $object->firstLineOfAddress = null;
        }
        if (\array_key_exists('postcode', $data) && $data['postcode'] !== null) {
            $object->postcode = $data['postcode'];
        }
        elseif (\array_key_exists('postcode', $data)) {
            $object->postcode = null;
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Vouchsafe\OpenAPI\Model\AddressDetailsApi::class, 'json', $context);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
        }
        if (\array_key_exists('phone_number', $data)) {
            $object->phoneNumber = $data['phone_number'];
        }
        if (\array_key_exists('nationality', $data)) {
            $object->nationality = $data['nationality'];
        }
        if (\array_key_exists('document_number', $data)) {
            $object->documentNumber = $data['document_number'];
        }
        if (\array_key_exists('document_type', $data)) {
            $object->documentType = $data['document_type'];
        }
        if (\array_key_exists('issue_date', $data)) {
            $object->issueDate = $data['issue_date'];
        }
        if (\array_key_exists('expiration_date', $data)) {
            $object->expirationDate = $data['expiration_date'];
        }
        if (\array_key_exists('issuing_country', $data)) {
            $object->issuingCountry = $data['issuing_country'];
        }
        if (\array_key_exists('immigration_status', $data)) {
            $object->immigrationStatus = $data['immigration_status'];
        }
        if (\array_key_exists('share_code', $data)) {
            $object->shareCode = $data['share_code'];
        }
        if (\array_key_exists('reference_number', $data)) {
            $object->referenceNumber = $data['reference_number'];
        }
        if (\array_key_exists('valid_from', $data)) {
            $object->validFrom = $data['valid_from'];
        }
        if (\array_key_exists('evisa_conditions', $data)) {
            $value = $data['evisa_conditions'];
            if ((is_array($data['evisa_conditions']) and (\array_key_exists('extraction_success', $data['evisa_conditions']) and $data['evisa_conditions']['extraction_success'] == '1') and \array_key_exists('max_weekly_hours', $data['evisa_conditions']) and \array_key_exists('no_self_employment', $data['evisa_conditions'])) && [] !== \array_intersect_key($data['evisa_conditions'], ['max_weekly_hours' => true, 'no_self_employment' => true])) {
                $value = $this->denormalizer->denormalize($data['evisa_conditions'], \Vouchsafe\OpenAPI\Model\EvisaConditionsSuccessApi::class, 'json', $context);
            } elseif ((is_array($data['evisa_conditions']) and (\array_key_exists('extraction_success', $data['evisa_conditions']) and $data['evisa_conditions']['extraction_success'] == '')) && [] === \array_intersect_key($data['evisa_conditions'], ['max_weekly_hours' => true, 'no_self_employment' => true])) {
                $value = $this->denormalizer->denormalize($data['evisa_conditions'], \Vouchsafe\OpenAPI\Model\EvisaConditionsFailedApi::class, 'json', $context);
            }
            $object->evisaConditions = $value;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('dateOfBirth', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class, 'dateOfBirth');
        }
        $dataArray['date_of_birth'] = $data->dateOfBirth;
        if (!array_key_exists('firstLineOfAddress', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class, 'firstLineOfAddress');
        }
        $dataArray['first_line_of_address'] = $data->firstLineOfAddress;
        if (!array_key_exists('postcode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class, 'postcode');
        }
        $dataArray['postcode'] = $data->postcode;
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $normalized = $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['address'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('phoneNumber', get_object_vars($data)) && null !== ($data->phoneNumber ?? null)) {
            $dataArray['phone_number'] = $data->phoneNumber;
        }
        if (array_key_exists('nationality', get_object_vars($data)) && null !== ($data->nationality ?? null)) {
            $dataArray['nationality'] = $data->nationality;
        }
        if (array_key_exists('documentNumber', get_object_vars($data)) && null !== ($data->documentNumber ?? null)) {
            $dataArray['document_number'] = $data->documentNumber;
        }
        if (array_key_exists('documentType', get_object_vars($data)) && null !== ($data->documentType ?? null)) {
            $dataArray['document_type'] = $data->documentType;
        }
        if (array_key_exists('issueDate', get_object_vars($data)) && null !== ($data->issueDate ?? null)) {
            $dataArray['issue_date'] = $data->issueDate;
        }
        if (array_key_exists('expirationDate', get_object_vars($data)) && null !== ($data->expirationDate ?? null)) {
            $dataArray['expiration_date'] = $data->expirationDate;
        }
        if (array_key_exists('issuingCountry', get_object_vars($data)) && null !== ($data->issuingCountry ?? null)) {
            $dataArray['issuing_country'] = $data->issuingCountry;
        }
        if (array_key_exists('immigrationStatus', get_object_vars($data)) && null !== ($data->immigrationStatus ?? null)) {
            $dataArray['immigration_status'] = $data->immigrationStatus;
        }
        if (array_key_exists('shareCode', get_object_vars($data)) && null !== ($data->shareCode ?? null)) {
            $dataArray['share_code'] = $data->shareCode;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $dataArray['reference_number'] = $data->referenceNumber;
        }
        if (array_key_exists('validFrom', get_object_vars($data)) && null !== ($data->validFrom ?? null)) {
            $dataArray['valid_from'] = $data->validFrom;
        }
        if (array_key_exists('evisaConditions', get_object_vars($data)) && null !== ($data->evisaConditions ?? null)) {
            $value = $data->evisaConditions;
            if (is_object($data->evisaConditions)) {
                $normalized_1 = $this->normalizer->normalize($data->evisaConditions, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_object($data->evisaConditions)) {
                $normalized_2 = $this->normalizer->normalize($data->evisaConditions, 'json', $context);
                $value = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['evisa_conditions'] = $value;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\DigitalIdExtractedDetailsApi::class => false];
    }
}