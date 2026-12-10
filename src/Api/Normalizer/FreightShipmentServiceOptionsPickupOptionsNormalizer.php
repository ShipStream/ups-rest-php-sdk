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
class FreightShipmentServiceOptionsPickupOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsPickupOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsPickupOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsPickupOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('HolidayPickupIndicator', $data)) {
            $object->holidayPickupIndicator = $data['HolidayPickupIndicator'];
            unset($data['HolidayPickupIndicator']);
        }
        if (\array_key_exists('InsidePickupIndicator', $data)) {
            $object->insidePickupIndicator = $data['InsidePickupIndicator'];
            unset($data['InsidePickupIndicator']);
        }
        if (\array_key_exists('ResidentialPickupIndicator', $data)) {
            $object->residentialPickupIndicator = $data['ResidentialPickupIndicator'];
            unset($data['ResidentialPickupIndicator']);
        }
        if (\array_key_exists('WeekendPickupIndicator', $data)) {
            $object->weekendPickupIndicator = $data['WeekendPickupIndicator'];
            unset($data['WeekendPickupIndicator']);
        }
        if (\array_key_exists('LiftGateRequiredIndicator', $data)) {
            $object->liftGateRequiredIndicator = $data['LiftGateRequiredIndicator'];
            unset($data['LiftGateRequiredIndicator']);
        }
        if (\array_key_exists('LimitedAccessPickupIndicator', $data)) {
            $object->limitedAccessPickupIndicator = $data['LimitedAccessPickupIndicator'];
            unset($data['LimitedAccessPickupIndicator']);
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
        if (array_key_exists('holidayPickupIndicator', get_object_vars($data)) && null !== ($data->holidayPickupIndicator ?? null)) {
            $dataArray['HolidayPickupIndicator'] = $data->holidayPickupIndicator;
        }
        if (array_key_exists('insidePickupIndicator', get_object_vars($data)) && null !== ($data->insidePickupIndicator ?? null)) {
            $dataArray['InsidePickupIndicator'] = $data->insidePickupIndicator;
        }
        if (array_key_exists('residentialPickupIndicator', get_object_vars($data)) && null !== ($data->residentialPickupIndicator ?? null)) {
            $dataArray['ResidentialPickupIndicator'] = $data->residentialPickupIndicator;
        }
        if (array_key_exists('weekendPickupIndicator', get_object_vars($data)) && null !== ($data->weekendPickupIndicator ?? null)) {
            $dataArray['WeekendPickupIndicator'] = $data->weekendPickupIndicator;
        }
        if (array_key_exists('liftGateRequiredIndicator', get_object_vars($data)) && null !== ($data->liftGateRequiredIndicator ?? null)) {
            $dataArray['LiftGateRequiredIndicator'] = $data->liftGateRequiredIndicator;
        }
        if (array_key_exists('limitedAccessPickupIndicator', get_object_vars($data)) && null !== ($data->limitedAccessPickupIndicator ?? null)) {
            $dataArray['LimitedAccessPickupIndicator'] = $data->limitedAccessPickupIndicator;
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
        return [\ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsPickupOptions::class => false];
    }
}