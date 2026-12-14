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
class SupportingDocumentExtractedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('addresses_formatted', $data)) {
            $values = [];
            foreach ($data['addresses_formatted'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedAddress::class, 'json', $context);
            }
            $object->addressesFormatted = $values;
        }
        if (\array_key_exists('document_date', $data) && $data['document_date'] !== null) {
            $object->documentDate = $data['document_date'];
        }
        elseif (\array_key_exists('document_date', $data)) {
            $object->documentDate = null;
        }
        if (\array_key_exists('document_category', $data) && $data['document_category'] !== null) {
            $object->documentCategory = $data['document_category'];
        }
        elseif (\array_key_exists('document_category', $data)) {
            $object->documentCategory = null;
        }
        if (\array_key_exists('unique_identifier', $data) && $data['unique_identifier'] !== null) {
            $object->uniqueIdentifier = $data['unique_identifier'];
        }
        elseif (\array_key_exists('unique_identifier', $data)) {
            $object->uniqueIdentifier = null;
        }
        if (\array_key_exists('issuer', $data) && $data['issuer'] !== null) {
            $object->issuer = $data['issuer'];
        }
        elseif (\array_key_exists('issuer', $data)) {
            $object->issuer = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('firstLineOfAddress', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'firstLineOfAddress');
        }
        $dataArray['first_line_of_address'] = $data->firstLineOfAddress;
        if (!array_key_exists('postcode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'postcode');
        }
        $dataArray['postcode'] = $data->postcode;
        if (!array_key_exists('addressesFormatted', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'addressesFormatted');
        }
        $values = null;
        if (null !== $data->addressesFormatted) {
            $values = [];
            foreach ($data->addressesFormatted as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['addresses_formatted'] = $values;
        if (!array_key_exists('documentDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'documentDate');
        }
        $dataArray['document_date'] = $data->documentDate;
        if (!array_key_exists('documentCategory', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'documentCategory');
        }
        $dataArray['document_category'] = $data->documentCategory;
        if (!array_key_exists('uniqueIdentifier', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'uniqueIdentifier');
        }
        $dataArray['unique_identifier'] = $data->uniqueIdentifier;
        if (!array_key_exists('issuer', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class, 'issuer');
        }
        $dataArray['issuer'] = $data->issuer;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\SupportingDocumentExtractedDetails::class => false];
    }
}