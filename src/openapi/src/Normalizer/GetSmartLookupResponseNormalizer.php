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
class GetSmartLookupResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\GetSmartLookupResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('team_id', $data)) {
            $object->teamId = $data['team_id'];
        }
        if (\array_key_exists('checks', $data)) {
            $values = [];
            foreach ($data['checks'] as $value) {
                $values[] = $value;
            }
            $object->checks = $values;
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
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Vouchsafe\OpenAPI\Model\PublicAddress::class, 'json', $context);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        if (\array_key_exists('email', $data)) {
            $object->email = $data['email'];
        }
        if (\array_key_exists('phone', $data)) {
            $object->phone = $data['phone'];
        }
        if (\array_key_exists('credit_bureau_verification_report', $data)) {
            $object->creditBureauVerificationReport = $this->denormalizer->denormalize($data['credit_bureau_verification_report'], \Vouchsafe\OpenAPI\Model\CreditBureauVerificationReport::class, 'json', $context);
        }
        if (\array_key_exists('online_footprint_verification_report', $data)) {
            $object->onlineFootprintVerificationReport = $this->denormalizer->denormalize($data['online_footprint_verification_report'], \Vouchsafe\OpenAPI\Model\OnlineFootprintVerificationReport::class, 'json', $context);
        }
        if (\array_key_exists('aml_verification_report', $data)) {
            $object->amlVerificationReport = $this->denormalizer->denormalize($data['aml_verification_report'], \Vouchsafe\OpenAPI\Model\AmlVerificationReport::class, 'json', $context);
        }
        if (\array_key_exists('billable', $data)) {
            $object->billable = $data['billable'];
        }
        if (\array_key_exists('metadata', $data)) {
            $object->metadata = $this->denormalizer->denormalize($data['metadata'], \Vouchsafe\OpenAPI\Model\SmartLookupMetadataApi::class, 'json', $context);
        }
        if (\array_key_exists('alerts_enabled_at', $data) && $data['alerts_enabled_at'] !== null) {
            $object->alertsEnabledAt = $data['alerts_enabled_at'];
        }
        elseif (\array_key_exists('alerts_enabled_at', $data)) {
            $object->alertsEnabledAt = null;
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('teamId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'teamId');
        }
        $dataArray['team_id'] = $data->teamId;
        if (!array_key_exists('checks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'checks');
        }
        $values = null;
        if (null !== $data->checks) {
            $values = [];
            foreach ($data->checks as $value) {
                $values[] = $value;
            }
        }
        $dataArray['checks'] = $values;
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('firstLineOfAddress', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'firstLineOfAddress');
        }
        $dataArray['first_line_of_address'] = $data->firstLineOfAddress;
        if (!array_key_exists('postcode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'postcode');
        }
        $dataArray['postcode'] = $data->postcode;
        if (!array_key_exists('address', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'address');
        }
        $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['address'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('dateOfBirth', get_object_vars($data)) && null !== ($data->dateOfBirth ?? null)) {
            $dataArray['date_of_birth'] = $data->dateOfBirth;
        }
        if (array_key_exists('email', get_object_vars($data)) && null !== ($data->email ?? null)) {
            $dataArray['email'] = $data->email;
        }
        if (array_key_exists('phone', get_object_vars($data)) && null !== ($data->phone ?? null)) {
            $dataArray['phone'] = $data->phone;
        }
        if (array_key_exists('creditBureauVerificationReport', get_object_vars($data)) && null !== ($data->creditBureauVerificationReport ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->creditBureauVerificationReport, 'json', $context);
            $dataArray['credit_bureau_verification_report'] = \is_iterable($normalized_1) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('onlineFootprintVerificationReport', get_object_vars($data)) && null !== ($data->onlineFootprintVerificationReport ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->onlineFootprintVerificationReport, 'json', $context);
            $dataArray['online_footprint_verification_report'] = \is_iterable($normalized_2) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('amlVerificationReport', get_object_vars($data)) && null !== ($data->amlVerificationReport ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->amlVerificationReport, 'json', $context);
            $dataArray['aml_verification_report'] = \is_iterable($normalized_3) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (!array_key_exists('billable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'billable');
        }
        $dataArray['billable'] = $data->billable;
        if (!array_key_exists('metadata', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'metadata');
        }
        $normalized_4 = $data->metadata === null ? null : $this->normalizer->normalize($data->metadata, 'json', $context);
        $dataArray['metadata'] = \is_iterable($normalized_4) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (!array_key_exists('alertsEnabledAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'alertsEnabledAt');
        }
        $dataArray['alerts_enabled_at'] = $data->alertsEnabledAt;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\GetSmartLookupResponse::class => false];
    }
}