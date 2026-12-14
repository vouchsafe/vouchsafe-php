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
class RequestVerificationInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\RequestVerificationInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\RequestVerificationInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\RequestVerificationInput();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\RequestVerificationInput::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('email', $data)) {
            $object->email = $data['email'];
        }
        if (\array_key_exists('first_name', $data)) {
            $object->firstName = $data['first_name'];
        }
        if (\array_key_exists('last_name', $data)) {
            $object->lastName = $data['last_name'];
        }
        if (\array_key_exists('address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Vouchsafe\OpenAPI\Model\AddressClaimInput::class, 'json', $context);
        }
        if (\array_key_exists('street_address', $data)) {
            $object->streetAddress = $data['street_address'];
        }
        if (\array_key_exists('postcode', $data)) {
            $object->postcode = $data['postcode'];
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        if (\array_key_exists('flow_id', $data)) {
            $object->flowId = $data['flow_id'];
        }
        if (\array_key_exists('workflow_id', $data)) {
            $object->workflowId = $data['workflow_id'];
        }
        if (\array_key_exists('external_id', $data)) {
            $object->externalId = $data['external_id'];
        }
        if (\array_key_exists('redirect_url', $data)) {
            $object->redirectUrl = $data['redirect_url'];
        }
        if (\array_key_exists('pending_redirect_url', $data)) {
            $object->pendingRedirectUrl = $data['pending_redirect_url'];
        }
        if (\array_key_exists('failure_redirect_url', $data)) {
            $object->failureRedirectUrl = $data['failure_redirect_url'];
        }
        if (\array_key_exists('expires_at', $data)) {
            $object->expiresAt = $data['expires_at'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('email', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\RequestVerificationInput::class, 'email');
        }
        $dataArray['email'] = $data->email;
        if (array_key_exists('firstName', get_object_vars($data)) && null !== ($data->firstName ?? null)) {
            $dataArray['first_name'] = $data->firstName;
        }
        if (array_key_exists('lastName', get_object_vars($data)) && null !== ($data->lastName ?? null)) {
            $dataArray['last_name'] = $data->lastName;
        }
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $normalized = $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['address'] = \is_iterable($normalized) ? new \Vouchsafe\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('streetAddress', get_object_vars($data)) && null !== ($data->streetAddress ?? null)) {
            $dataArray['street_address'] = $data->streetAddress;
        }
        if (array_key_exists('postcode', get_object_vars($data)) && null !== ($data->postcode ?? null)) {
            $dataArray['postcode'] = $data->postcode;
        }
        if (array_key_exists('dateOfBirth', get_object_vars($data)) && null !== ($data->dateOfBirth ?? null)) {
            $dataArray['date_of_birth'] = $data->dateOfBirth;
        }
        if (array_key_exists('flowId', get_object_vars($data)) && null !== ($data->flowId ?? null)) {
            $dataArray['flow_id'] = $data->flowId;
        }
        if (array_key_exists('workflowId', get_object_vars($data)) && null !== ($data->workflowId ?? null)) {
            $dataArray['workflow_id'] = $data->workflowId;
        }
        if (array_key_exists('externalId', get_object_vars($data)) && null !== ($data->externalId ?? null)) {
            $dataArray['external_id'] = $data->externalId;
        }
        if (array_key_exists('redirectUrl', get_object_vars($data)) && null !== ($data->redirectUrl ?? null)) {
            $dataArray['redirect_url'] = $data->redirectUrl;
        }
        if (array_key_exists('pendingRedirectUrl', get_object_vars($data)) && null !== ($data->pendingRedirectUrl ?? null)) {
            $dataArray['pending_redirect_url'] = $data->pendingRedirectUrl;
        }
        if (array_key_exists('failureRedirectUrl', get_object_vars($data)) && null !== ($data->failureRedirectUrl ?? null)) {
            $dataArray['failure_redirect_url'] = $data->failureRedirectUrl;
        }
        if (array_key_exists('expiresAt', get_object_vars($data)) && null !== ($data->expiresAt ?? null)) {
            $dataArray['expires_at'] = $data->expiresAt;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\RequestVerificationInput::class => false];
    }
}