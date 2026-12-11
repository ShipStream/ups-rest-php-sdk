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
class ServiceSummaryEstimatedArrivalNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ServiceSummaryEstimatedArrival::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ServiceSummaryEstimatedArrival::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ServiceSummaryEstimatedArrival();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Arrival', $data)) {
            $object->arrival = $this->denormalizer->denormalize($data['Arrival'], \ShipStream\Ups\Api\Model\EstimatedArrivalArrival::class, 'json', $context);
            unset($data['Arrival']);
        }
        if (\array_key_exists('BusinessDaysInTransit', $data)) {
            $object->businessDaysInTransit = $data['BusinessDaysInTransit'];
            unset($data['BusinessDaysInTransit']);
        }
        if (\array_key_exists('Pickup', $data)) {
            $object->pickup = $this->denormalizer->denormalize($data['Pickup'], \ShipStream\Ups\Api\Model\EstimatedArrivalPickup::class, 'json', $context);
            unset($data['Pickup']);
        }
        if (\array_key_exists('DayOfWeek', $data)) {
            $object->dayOfWeek = $data['DayOfWeek'];
            unset($data['DayOfWeek']);
        }
        if (\array_key_exists('CustomerCenterCutoff', $data)) {
            $object->customerCenterCutoff = $data['CustomerCenterCutoff'];
            unset($data['CustomerCenterCutoff']);
        }
        if (\array_key_exists('DelayCount', $data)) {
            $object->delayCount = $data['DelayCount'];
            unset($data['DelayCount']);
        }
        if (\array_key_exists('HolidayCount', $data)) {
            $object->holidayCount = $data['HolidayCount'];
            unset($data['HolidayCount']);
        }
        if (\array_key_exists('RestDays', $data)) {
            $object->restDays = $data['RestDays'];
            unset($data['RestDays']);
        }
        if (\array_key_exists('TotalTransitDays', $data)) {
            $object->totalTransitDays = $data['TotalTransitDays'];
            unset($data['TotalTransitDays']);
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
        $normalized = $data->arrival === null ? null : $this->normalizer->normalize($data->arrival, 'json', $context);
        $dataArray['Arrival'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $dataArray['BusinessDaysInTransit'] = $data->businessDaysInTransit;
        $normalized_1 = $data->pickup === null ? null : $this->normalizer->normalize($data->pickup, 'json', $context);
        $dataArray['Pickup'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $dataArray['DayOfWeek'] = $data->dayOfWeek;
        if (array_key_exists('customerCenterCutoff', get_object_vars($data)) && null !== ($data->customerCenterCutoff ?? null)) {
            $dataArray['CustomerCenterCutoff'] = $data->customerCenterCutoff;
        }
        if (array_key_exists('delayCount', get_object_vars($data)) && null !== ($data->delayCount ?? null)) {
            $dataArray['DelayCount'] = $data->delayCount;
        }
        if (array_key_exists('holidayCount', get_object_vars($data)) && null !== ($data->holidayCount ?? null)) {
            $dataArray['HolidayCount'] = $data->holidayCount;
        }
        if (array_key_exists('restDays', get_object_vars($data)) && null !== ($data->restDays ?? null)) {
            $dataArray['RestDays'] = $data->restDays;
        }
        if (array_key_exists('totalTransitDays', get_object_vars($data)) && null !== ($data->totalTransitDays ?? null)) {
            $dataArray['TotalTransitDays'] = $data->totalTransitDays;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ServiceSummaryEstimatedArrival::class => false];
    }
}