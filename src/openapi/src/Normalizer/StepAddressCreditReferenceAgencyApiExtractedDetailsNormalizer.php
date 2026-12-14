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
class StepAddressCreditReferenceAgencyApiExtractedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetails();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('address_source', $data) && $data['address_source'] !== null) {
            $object->addressSource = $data['address_source'];
            unset($data['address_source']);
        }
        elseif (\array_key_exists('address_source', $data)) {
            $object->addressSource = null;
            unset($data['address_source']);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetailsAddress::class, 'json', $context);
            unset($data['address']);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
            unset($data['address']);
        }
        if (\array_key_exists('postcode', $data) && $data['postcode'] !== null) {
            $object->postcode = $data['postcode'];
            unset($data['postcode']);
        }
        elseif (\array_key_exists('postcode', $data)) {
            $object->postcode = null;
            unset($data['postcode']);
        }
        if (\array_key_exists('first_line_of_address', $data) && $data['first_line_of_address'] !== null) {
            $object->firstLineOfAddress = $data['first_line_of_address'];
            unset($data['first_line_of_address']);
        }
        elseif (\array_key_exists('first_line_of_address', $data)) {
            $object->firstLineOfAddress = null;
            unset($data['first_line_of_address']);
        }
        if (\array_key_exists('last_name', $data) && $data['last_name'] !== null) {
            $object->lastName = $data['last_name'];
            unset($data['last_name']);
        }
        elseif (\array_key_exists('last_name', $data)) {
            $object->lastName = null;
            unset($data['last_name']);
        }
        if (\array_key_exists('first_name', $data) && $data['first_name'] !== null) {
            $object->firstName = $data['first_name'];
            unset($data['first_name']);
        }
        elseif (\array_key_exists('first_name', $data)) {
            $object->firstName = null;
            unset($data['first_name']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('addressSource', get_object_vars($data)) && null !== ($data->addressSource ?? null)) {
            $dataArray['address_source'] = $data->addressSource;
        }
        $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['address'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['postcode'] = $data->postcode;
        $dataArray['first_line_of_address'] = $data->firstLineOfAddress;
        $dataArray['last_name'] = $data->lastName;
        $dataArray['first_name'] = $data->firstName;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\StepAddressCreditReferenceAgencyApiExtractedDetails::class => false];
    }
}