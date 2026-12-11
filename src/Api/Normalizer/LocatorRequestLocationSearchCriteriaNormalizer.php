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
class LocatorRequestLocationSearchCriteriaNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocatorRequestLocationSearchCriteria::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocatorRequestLocationSearchCriteria::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocatorRequestLocationSearchCriteria();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('SearchOption', $data)) {
            $values = [];
            foreach ($data['SearchOption'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\LocationSearchCriteriaSearchOption::class, 'json', $context);
            }
            $object->searchOption = $values;
            unset($data['SearchOption']);
        }
        if (\array_key_exists('MaximumListSize', $data)) {
            $object->maximumListSize = $data['MaximumListSize'];
            unset($data['MaximumListSize']);
        }
        if (\array_key_exists('SearchRadius', $data)) {
            $object->searchRadius = $data['SearchRadius'];
            unset($data['SearchRadius']);
        }
        if (\array_key_exists('ServiceSearch', $data)) {
            $object->serviceSearch = $this->denormalizer->denormalize($data['ServiceSearch'], \ShipStream\Ups\Api\Model\LocationSearchCriteriaServiceSearch::class, 'json', $context);
            unset($data['ServiceSearch']);
        }
        if (\array_key_exists('FreightWillCallSearch', $data)) {
            $object->freightWillCallSearch = $this->denormalizer->denormalize($data['FreightWillCallSearch'], \ShipStream\Ups\Api\Model\LocationSearchCriteriaFreightWillCallSearch::class, 'json', $context);
            unset($data['FreightWillCallSearch']);
        }
        if (\array_key_exists('AccessPointSearch', $data)) {
            $object->accessPointSearch = $this->denormalizer->denormalize($data['AccessPointSearch'], \ShipStream\Ups\Api\Model\LocationSearchCriteriaAccessPointSearch::class, 'json', $context);
            unset($data['AccessPointSearch']);
        }
        if (\array_key_exists('OpenTimeCriteria', $data)) {
            $object->openTimeCriteria = $this->denormalizer->denormalize($data['OpenTimeCriteria'], \ShipStream\Ups\Api\Model\LocationSearchCriteriaOpenTimeCriteria::class, 'json', $context);
            unset($data['OpenTimeCriteria']);
        }
        if (\array_key_exists('BrexitFilter', $data)) {
            $object->brexitFilter = $data['BrexitFilter'];
            unset($data['BrexitFilter']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('searchOption', get_object_vars($data)) && null !== ($data->searchOption ?? null)) {
            $values = [];
            foreach ($data->searchOption as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['SearchOption'] = $values;
        }
        if (array_key_exists('maximumListSize', get_object_vars($data)) && null !== ($data->maximumListSize ?? null)) {
            $dataArray['MaximumListSize'] = $data->maximumListSize;
        }
        if (array_key_exists('searchRadius', get_object_vars($data)) && null !== ($data->searchRadius ?? null)) {
            $dataArray['SearchRadius'] = $data->searchRadius;
        }
        if (array_key_exists('serviceSearch', get_object_vars($data)) && null !== ($data->serviceSearch ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->serviceSearch, 'json', $context);
            $dataArray['ServiceSearch'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('freightWillCallSearch', get_object_vars($data)) && null !== ($data->freightWillCallSearch ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->freightWillCallSearch, 'json', $context);
            $dataArray['FreightWillCallSearch'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('accessPointSearch', get_object_vars($data)) && null !== ($data->accessPointSearch ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->accessPointSearch, 'json', $context);
            $dataArray['AccessPointSearch'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('openTimeCriteria', get_object_vars($data)) && null !== ($data->openTimeCriteria ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->openTimeCriteria, 'json', $context);
            $dataArray['OpenTimeCriteria'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('brexitFilter', get_object_vars($data)) && null !== ($data->brexitFilter ?? null)) {
            $dataArray['BrexitFilter'] = $data->brexitFilter;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\LocatorRequestLocationSearchCriteria::class => false];
    }
}