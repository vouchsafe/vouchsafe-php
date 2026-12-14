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
class AmlMatchApiPropertiesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Vouchsafe\OpenAPI\Model\AmlMatchApiProperties::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Vouchsafe\OpenAPI\Model\AmlMatchApiProperties::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Vouchsafe\OpenAPI\Model\AmlMatchApiProperties();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Vouchsafe\OpenAPI\Model\AmlMatchApiProperties::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('birth_country', $data)) {
            $value = $data['birth_country'];
            if (is_array($data['birth_country']) && $this->isOnlyNumericKeys($data['birth_country'])) {
                $values = [];
                foreach ($data['birth_country'] as $value_1) {
                    $values[] = $value_1;
                }
                $value = $values;
            } elseif (is_string($data['birth_country'])) {
                $value = $data['birth_country'];
            }
            $object->birthCountry = $value;
            unset($data['birth_country']);
        }
        if (\array_key_exists('birth_place', $data)) {
            $value_2 = $data['birth_place'];
            if (is_array($data['birth_place']) && $this->isOnlyNumericKeys($data['birth_place'])) {
                $values_1 = [];
                foreach ($data['birth_place'] as $value_3) {
                    $values_1[] = $value_3;
                }
                $value_2 = $values_1;
            } elseif (is_string($data['birth_place'])) {
                $value_2 = $data['birth_place'];
            }
            $object->birthPlace = $value_2;
            unset($data['birth_place']);
        }
        if (\array_key_exists('birth_date', $data)) {
            $object->birthDate = $data['birth_date'];
            unset($data['birth_date']);
        }
        if (\array_key_exists('position', $data)) {
            $value_4 = $data['position'];
            if (is_array($data['position']) && $this->isOnlyNumericKeys($data['position'])) {
                $values_2 = [];
                foreach ($data['position'] as $value_5) {
                    $values_2[] = $value_5;
                }
                $value_4 = $values_2;
            } elseif (is_string($data['position'])) {
                $value_4 = $data['position'];
            }
            $object->position = $value_4;
            unset($data['position']);
        }
        if (\array_key_exists('country', $data)) {
            $value_6 = $data['country'];
            if (is_array($data['country']) && $this->isOnlyNumericKeys($data['country'])) {
                $values_3 = [];
                foreach ($data['country'] as $value_7) {
                    $values_3[] = $value_7;
                }
                $value_6 = $values_3;
            } elseif (is_string($data['country'])) {
                $value_6 = $data['country'];
            }
            $object->country = $value_6;
            unset($data['country']);
        }
        if (\array_key_exists('notes', $data)) {
            $value_8 = $data['notes'];
            if (is_array($data['notes']) && $this->isOnlyNumericKeys($data['notes'])) {
                $values_4 = [];
                foreach ($data['notes'] as $value_9) {
                    $values_4[] = $value_9;
                }
                $value_8 = $values_4;
            } elseif (is_string($data['notes'])) {
                $value_8 = $data['notes'];
            }
            $object->notes = $value_8;
            unset($data['notes']);
        }
        foreach ($data as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_10;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $value = $data->birthCountry;
        if (is_array($data->birthCountry)) {
            $values = [];
            foreach ($data->birthCountry as $value_1) {
                $values[] = $value_1;
            }
            $value = $values;
        } elseif (is_string($data->birthCountry)) {
            $value = $data->birthCountry;
        }
        $dataArray['birth_country'] = $value;
        $value_2 = $data->birthPlace;
        if (is_array($data->birthPlace)) {
            $values_1 = [];
            foreach ($data->birthPlace as $value_3) {
                $values_1[] = $value_3;
            }
            $value_2 = $values_1;
        } elseif (is_string($data->birthPlace)) {
            $value_2 = $data->birthPlace;
        }
        $dataArray['birth_place'] = $value_2;
        if (!array_key_exists('birthDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Vouchsafe\OpenAPI\Model\AmlMatchApiProperties::class, 'birthDate');
        }
        $dataArray['birth_date'] = $data->birthDate;
        $value_4 = $data->position;
        if (is_array($data->position)) {
            $values_2 = [];
            foreach ($data->position as $value_5) {
                $values_2[] = $value_5;
            }
            $value_4 = $values_2;
        } elseif (is_string($data->position)) {
            $value_4 = $data->position;
        }
        $dataArray['position'] = $value_4;
        $value_6 = $data->country;
        if (is_array($data->country)) {
            $values_3 = [];
            foreach ($data->country as $value_7) {
                $values_3[] = $value_7;
            }
            $value_6 = $values_3;
        } elseif (is_string($data->country)) {
            $value_6 = $data->country;
        }
        $dataArray['country'] = $value_6;
        $value_8 = $data->notes;
        if (is_array($data->notes)) {
            $values_4 = [];
            foreach ($data->notes as $value_9) {
                $values_4[] = $value_9;
            }
            $value_8 = $values_4;
        } elseif (is_string($data->notes)) {
            $value_8 = $data->notes;
        }
        $dataArray['notes'] = $value_8;
        foreach ($data->additionalPropertyEntries() as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_10;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Vouchsafe\OpenAPI\Model\AmlMatchApiProperties::class => false];
    }
}