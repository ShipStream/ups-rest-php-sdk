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
class LocatorRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocatorRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocatorRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocatorRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Request', $data)) {
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\LocatorRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('OriginAddress', $data)) {
            $object->originAddress = $this->denormalizer->denormalize($data['OriginAddress'], \ShipStream\Ups\Api\Model\LocatorRequestOriginAddress::class, 'json', $context);
            unset($data['OriginAddress']);
        }
        if (\array_key_exists('Translate', $data)) {
            $object->translate = $this->denormalizer->denormalize($data['Translate'], \ShipStream\Ups\Api\Model\LocatorRequestTranslate::class, 'json', $context);
            unset($data['Translate']);
        }
        if (\array_key_exists('UnitOfMeasurement', $data)) {
            $object->unitOfMeasurement = $this->denormalizer->denormalize($data['UnitOfMeasurement'], \ShipStream\Ups\Api\Model\LocatorRequestUnitOfMeasurement::class, 'json', $context);
            unset($data['UnitOfMeasurement']);
        }
        if (\array_key_exists('LocationID', $data)) {
            $values = [];
            foreach ($data['LocationID'] as $value) {
                $values[] = $value;
            }
            $object->locationID = $values;
            unset($data['LocationID']);
        }
        if (\array_key_exists('LocationSearchCriteria', $data)) {
            $object->locationSearchCriteria = $this->denormalizer->denormalize($data['LocationSearchCriteria'], \ShipStream\Ups\Api\Model\LocatorRequestLocationSearchCriteria::class, 'json', $context);
            unset($data['LocationSearchCriteria']);
        }
        if (\array_key_exists('SortCriteria', $data)) {
            $object->sortCriteria = $this->denormalizer->denormalize($data['SortCriteria'], \ShipStream\Ups\Api\Model\LocatorRequestSortCriteria::class, 'json', $context);
            unset($data['SortCriteria']);
        }
        if (\array_key_exists('AllowAllConfidenceLevels', $data)) {
            $object->allowAllConfidenceLevels = $data['AllowAllConfidenceLevels'];
            unset($data['AllowAllConfidenceLevels']);
        }
        if (\array_key_exists('SearchOptionCode', $data)) {
            $object->searchOptionCode = $data['SearchOptionCode'];
            unset($data['SearchOptionCode']);
        }
        if (\array_key_exists('ServiceGeoUnit', $data)) {
            $object->serviceGeoUnit = $this->denormalizer->denormalize($data['ServiceGeoUnit'], \ShipStream\Ups\Api\Model\LocatorRequestServiceGeoUnit::class, 'json', $context);
            unset($data['ServiceGeoUnit']);
        }
        if (\array_key_exists('FreightIndicator', $data)) {
            $object->freightIndicator = $data['FreightIndicator'];
            unset($data['FreightIndicator']);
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
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->originAddress === null ? null : $this->normalizer->normalize($data->originAddress, 'json', $context);
        $dataArray['OriginAddress'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $normalized_2 = $data->translate === null ? null : $this->normalizer->normalize($data->translate, 'json', $context);
        $dataArray['Translate'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (array_key_exists('unitOfMeasurement', get_object_vars($data)) && null !== ($data->unitOfMeasurement ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->unitOfMeasurement, 'json', $context);
            $dataArray['UnitOfMeasurement'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('locationID', get_object_vars($data)) && null !== ($data->locationID ?? null)) {
            $values = [];
            foreach ($data->locationID as $value) {
                $values[] = $value;
            }
            $dataArray['LocationID'] = $values;
        }
        if (array_key_exists('locationSearchCriteria', get_object_vars($data)) && null !== ($data->locationSearchCriteria ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->locationSearchCriteria, 'json', $context);
            $dataArray['LocationSearchCriteria'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('sortCriteria', get_object_vars($data)) && null !== ($data->sortCriteria ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->sortCriteria, 'json', $context);
            $dataArray['SortCriteria'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('allowAllConfidenceLevels', get_object_vars($data)) && null !== ($data->allowAllConfidenceLevels ?? null)) {
            $dataArray['AllowAllConfidenceLevels'] = $data->allowAllConfidenceLevels;
        }
        if (array_key_exists('searchOptionCode', get_object_vars($data)) && null !== ($data->searchOptionCode ?? null)) {
            $dataArray['SearchOptionCode'] = $data->searchOptionCode;
        }
        if (array_key_exists('serviceGeoUnit', get_object_vars($data)) && null !== ($data->serviceGeoUnit ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->serviceGeoUnit, 'json', $context);
            $dataArray['ServiceGeoUnit'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('freightIndicator', get_object_vars($data)) && null !== ($data->freightIndicator ?? null)) {
            $dataArray['FreightIndicator'] = $data->freightIndicator;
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
        return [\ShipStream\Ups\Api\Model\LocatorRequest::class => false];
    }
}