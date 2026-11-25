<?php

namespace Vouchsafe\OpenAPI\V2\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\CheckArray;
use Vouchsafe\OpenAPI\V2\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AdverseMediaRiskReportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskReport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskReport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskReport();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('state', $data)) {
            $value = $data['state'];
            if (is_string($data['state'])) {
                $value = $data['state'];
            } elseif (is_string($data['state'])) {
                $value = $data['state'];
            }
            $object->setState($value);
        }
        if (\array_key_exists('articles', $data)) {
            $values = [];
            foreach ($data['articles'] as $value_1) {
                $values[] = $this->denormalizer->denormalize($value_1, \Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskArticle::class, 'json', $context);
            }
            $object->setArticles($values);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $value = $data->getState();
        if (is_string($data->getState())) {
            $value = $data->getState();
        } elseif (is_string($data->getState())) {
            $value = $data->getState();
        }
        $dataArray['state'] = $value;
        $values = [];
        foreach ($data->getArticles() as $value_1) {
            $values[] = $value_1 === null ? null : new \Vouchsafe\OpenAPI\V2\Runtime\JsonObject($this->normalizer->normalize($value_1, 'json', $context));
        }
        $dataArray['articles'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\V2\Model\AdverseMediaRiskReport::class => false];
    }
}