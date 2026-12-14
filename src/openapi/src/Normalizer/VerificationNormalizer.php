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
class VerificationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\Verification::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\Verification::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\Verification();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\Verification::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('erased_at', $data) && $data['erased_at'] !== null) {
            $object->erasedAt = $data['erased_at'];
        }
        elseif (\array_key_exists('erased_at', $data)) {
            $object->erasedAt = null;
        }
        if (\array_key_exists('erased_by', $data) && $data['erased_by'] !== null) {
            $object->erasedBy = $data['erased_by'];
        }
        elseif (\array_key_exists('erased_by', $data)) {
            $object->erasedBy = null;
        }
        if (\array_key_exists('expires_at', $data)) {
            $object->expiresAt = $data['expires_at'];
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
        }
        if (\array_key_exists('redirect_url', $data) && $data['redirect_url'] !== null) {
            $object->redirectUrl = $data['redirect_url'];
        }
        elseif (\array_key_exists('redirect_url', $data)) {
            $object->redirectUrl = null;
        }
        if (\array_key_exists('pending_redirect_url', $data) && $data['pending_redirect_url'] !== null) {
            $object->pendingRedirectUrl = $data['pending_redirect_url'];
        }
        elseif (\array_key_exists('pending_redirect_url', $data)) {
            $object->pendingRedirectUrl = null;
        }
        if (\array_key_exists('failure_redirect_url', $data) && $data['failure_redirect_url'] !== null) {
            $object->failureRedirectUrl = $data['failure_redirect_url'];
        }
        elseif (\array_key_exists('failure_redirect_url', $data)) {
            $object->failureRedirectUrl = null;
        }
        if (\array_key_exists('flow_id', $data) && $data['flow_id'] !== null) {
            $object->flowId = $data['flow_id'];
        }
        elseif (\array_key_exists('flow_id', $data)) {
            $object->flowId = null;
        }
        if (\array_key_exists('workflow_id', $data) && $data['workflow_id'] !== null) {
            $object->workflowId = $data['workflow_id'];
        }
        elseif (\array_key_exists('workflow_id', $data)) {
            $object->workflowId = null;
        }
        if (\array_key_exists('external_id', $data) && $data['external_id'] !== null) {
            $object->externalId = $data['external_id'];
        }
        elseif (\array_key_exists('external_id', $data)) {
            $object->externalId = null;
        }
        if (\array_key_exists('identity_profile', $data)) {
            $object->identityProfile = $data['identity_profile'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (array_key_exists('erasedAt', get_object_vars($data)) && null !== ($data->erasedAt ?? null)) {
            $dataArray['erased_at'] = $data->erasedAt;
        }
        if (array_key_exists('erasedBy', get_object_vars($data)) && null !== ($data->erasedBy ?? null)) {
            $dataArray['erased_by'] = $data->erasedBy;
        }
        if (!array_key_exists('expiresAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'expiresAt');
        }
        $dataArray['expires_at'] = $data->expiresAt;
        if (!array_key_exists('email', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'email');
        }
        $dataArray['email'] = $data->email;
        if (!array_key_exists('redirectUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'redirectUrl');
        }
        $dataArray['redirect_url'] = $data->redirectUrl;
        if (!array_key_exists('pendingRedirectUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'pendingRedirectUrl');
        }
        $dataArray['pending_redirect_url'] = $data->pendingRedirectUrl;
        if (!array_key_exists('failureRedirectUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'failureRedirectUrl');
        }
        $dataArray['failure_redirect_url'] = $data->failureRedirectUrl;
        if (array_key_exists('flowId', get_object_vars($data)) && null !== ($data->flowId ?? null)) {
            $dataArray['flow_id'] = $data->flowId;
        }
        if (array_key_exists('workflowId', get_object_vars($data)) && null !== ($data->workflowId ?? null)) {
            $dataArray['workflow_id'] = $data->workflowId;
        }
        if (!array_key_exists('externalId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\Verification::class, 'externalId');
        }
        $dataArray['external_id'] = $data->externalId;
        if (array_key_exists('identityProfile', get_object_vars($data)) && null !== ($data->identityProfile ?? null)) {
            $dataArray['identity_profile'] = $data->identityProfile;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\Verification::class => false];
    }
}