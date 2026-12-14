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
class CreateTeamInputNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\CreateTeamInput::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\CreateTeamInput::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\CreateTeamInput();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\CreateTeamInput::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        if (\array_key_exists('public_name', $data)) {
            $object->publicName = $data['public_name'];
        }
        if (\array_key_exists('logo_url', $data)) {
            $object->logoUrl = $data['logo_url'];
        }
        if (\array_key_exists('team_admin_emails', $data)) {
            $values = [];
            foreach ($data['team_admin_emails'] as $value) {
                $values[] = $value;
            }
            $object->teamAdminEmails = $values;
        }
        if (\array_key_exists('flow_template', $data)) {
            $object->flowTemplate = $data['flow_template'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\CreateTeamInput::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (array_key_exists('publicName', get_object_vars($data)) && null !== ($data->publicName ?? null)) {
            $dataArray['public_name'] = $data->publicName;
        }
        if (array_key_exists('logoUrl', get_object_vars($data)) && null !== ($data->logoUrl ?? null)) {
            $dataArray['logo_url'] = $data->logoUrl;
        }
        if (!array_key_exists('teamAdminEmails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\CreateTeamInput::class, 'teamAdminEmails');
        }
        $values = null;
        if (null !== $data->teamAdminEmails) {
            $values = [];
            foreach ($data->teamAdminEmails as $value) {
                $values[] = $value;
            }
        }
        $dataArray['team_admin_emails'] = $values;
        if (array_key_exists('flowTemplate', get_object_vars($data)) && null !== ($data->flowTemplate ?? null)) {
            $dataArray['flow_template'] = $data->flowTemplate;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\CreateTeamInput::class => false];
    }
}