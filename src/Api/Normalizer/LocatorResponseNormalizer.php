<?php

namespace ShipStream\Ups\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use ShipStream\Ups\Api\Runtime\Normalizer\CheckArray;
use ShipStream\Ups\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class LocatorResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocatorResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocatorResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocatorResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Response', $data)) {
            $object->response = $this->denormalizer->denormalize($data['Response'], \ShipStream\Ups\Api\Model\LocatorResponseResponse::class, 'json', $context);
            unset($data['Response']);
        }
        if (\array_key_exists('Geocode', $data)) {
            $object->geocode = $this->denormalizer->denormalize($data['Geocode'], \ShipStream\Ups\Api\Model\LocatorResponseGeocode::class, 'json', $context);
            unset($data['Geocode']);
        }
        if (\array_key_exists('SearchResults', $data)) {
            $object->searchResults = $this->denormalizer->denormalize($data['SearchResults'], \ShipStream\Ups\Api\Model\LocatorResponseSearchResults::class, 'json', $context);
            unset($data['SearchResults']);
        }
        if (\array_key_exists('AllowAllConfidenceLevels', $data)) {
            $object->allowAllConfidenceLevels = $data['AllowAllConfidenceLevels'];
            unset($data['AllowAllConfidenceLevels']);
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
        $normalized = $data->response === null ? null : $this->normalizer->normalize($data->response, 'json', $context);
        $dataArray['Response'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('geocode', get_object_vars($data)) && null !== ($data->geocode ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->geocode, 'json', $context);
            $dataArray['Geocode'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $normalized_2 = $data->searchResults === null ? null : $this->normalizer->normalize($data->searchResults, 'json', $context);
        $dataArray['SearchResults'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $dataArray['AllowAllConfidenceLevels'] = $data->allowAllConfidenceLevels;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\LocatorResponse::class => false];
    }
}