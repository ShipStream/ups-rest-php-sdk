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
class LocationSearchCriteriaFreightWillCallSearchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LocationSearchCriteriaFreightWillCallSearch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LocationSearchCriteriaFreightWillCallSearch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LocationSearchCriteriaFreightWillCallSearch();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('FreightWillCallRequestType', $data)) {
            $object->freightWillCallRequestType = $data['FreightWillCallRequestType'];
            unset($data['FreightWillCallRequestType']);
        }
        if (\array_key_exists('FacilityAddress', $data)) {
            $values = [];
            foreach ($data['FacilityAddress'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\FreightWillCallSearchFacilityAddress::class, 'json', $context);
            }
            $object->facilityAddress = $values;
            unset($data['FacilityAddress']);
        }
        if (\array_key_exists('OriginOrDestination', $data)) {
            $object->originOrDestination = $data['OriginOrDestination'];
            unset($data['OriginOrDestination']);
        }
        if (\array_key_exists('FormatPostalCode', $data)) {
            $object->formatPostalCode = $data['FormatPostalCode'];
            unset($data['FormatPostalCode']);
        }
        if (\array_key_exists('DayOfWeekCode', $data)) {
            $object->dayOfWeekCode = $data['DayOfWeekCode'];
            unset($data['DayOfWeekCode']);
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
        $dataArray['FreightWillCallRequestType'] = $data->freightWillCallRequestType;
        $values = null;
        if (null !== $data->facilityAddress) {
            $values = [];
            foreach ($data->facilityAddress as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['FacilityAddress'] = $values;
        $dataArray['OriginOrDestination'] = $data->originOrDestination;
        $dataArray['FormatPostalCode'] = $data->formatPostalCode;
        if (array_key_exists('dayOfWeekCode', get_object_vars($data)) && null !== ($data->dayOfWeekCode ?? null)) {
            $dataArray['DayOfWeekCode'] = $data->dayOfWeekCode;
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
        return [\ShipStream\Ups\Api\Model\LocationSearchCriteriaFreightWillCallSearch::class => false];
    }
}