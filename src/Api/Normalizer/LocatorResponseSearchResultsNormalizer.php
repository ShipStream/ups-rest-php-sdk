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
class LocatorResponseSearchResultsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocatorResponseSearchResults::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocatorResponseSearchResults::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocatorResponseSearchResults();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('GeocodeCandidate', $data)) {
            $values = [];
            foreach ($data['GeocodeCandidate'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\SearchResultsGeocodeCandidate::class, 'json', $context);
            }
            $object->geocodeCandidate = $values;
            unset($data['GeocodeCandidate']);
        }
        if (\array_key_exists('Disclaimer', $data)) {
            $object->disclaimer = $data['Disclaimer'];
            unset($data['Disclaimer']);
        }
        if (\array_key_exists('DropLocation', $data)) {
            $values_1 = [];
            foreach ($data['DropLocation'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\SearchResultsDropLocation::class, 'json', $context);
            }
            $object->dropLocation = $values_1;
            unset($data['DropLocation']);
        }
        if (\array_key_exists('AvailableLocationAttributes', $data)) {
            $values_2 = [];
            foreach ($data['AvailableLocationAttributes'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\SearchResultsAvailableLocationAttributes::class, 'json', $context);
            }
            $object->availableLocationAttributes = $values_2;
            unset($data['AvailableLocationAttributes']);
        }
        if (\array_key_exists('ActiveAvailableAccessPointIndicator', $data)) {
            $object->activeAvailableAccessPointIndicator = $data['ActiveAvailableAccessPointIndicator'];
            unset($data['ActiveAvailableAccessPointIndicator']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('geocodeCandidate', get_object_vars($data)) && null !== ($data->geocodeCandidate ?? null)) {
            $values = [];
            foreach ($data->geocodeCandidate as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['GeocodeCandidate'] = $values;
        }
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $dataArray['Disclaimer'] = $data->disclaimer;
        }
        if (array_key_exists('dropLocation', get_object_vars($data)) && null !== ($data->dropLocation ?? null)) {
            $values_1 = [];
            foreach ($data->dropLocation as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['DropLocation'] = $values_1;
        }
        if (array_key_exists('availableLocationAttributes', get_object_vars($data)) && null !== ($data->availableLocationAttributes ?? null)) {
            $values_2 = [];
            foreach ($data->availableLocationAttributes as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['AvailableLocationAttributes'] = $values_2;
        }
        if (array_key_exists('activeAvailableAccessPointIndicator', get_object_vars($data)) && null !== ($data->activeAvailableAccessPointIndicator ?? null)) {
            $dataArray['ActiveAvailableAccessPointIndicator'] = $data->activeAvailableAccessPointIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\LocatorResponseSearchResults::class => false];
    }
}