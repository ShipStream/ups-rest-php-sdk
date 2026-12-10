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
class FreightShipmentServiceOptionsDeliveryOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsDeliveryOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsDeliveryOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsDeliveryOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('CallBeforeDeliveryIndicator', $data)) {
            $object->callBeforeDeliveryIndicator = $data['CallBeforeDeliveryIndicator'];
            unset($data['CallBeforeDeliveryIndicator']);
        }
        if (\array_key_exists('HolidayDeliveryIndicator', $data)) {
            $object->holidayDeliveryIndicator = $data['HolidayDeliveryIndicator'];
            unset($data['HolidayDeliveryIndicator']);
        }
        if (\array_key_exists('InsideDeliveryIndicator', $data)) {
            $object->insideDeliveryIndicator = $data['InsideDeliveryIndicator'];
            unset($data['InsideDeliveryIndicator']);
        }
        if (\array_key_exists('ResidentialDeliveryIndicator', $data)) {
            $object->residentialDeliveryIndicator = $data['ResidentialDeliveryIndicator'];
            unset($data['ResidentialDeliveryIndicator']);
        }
        if (\array_key_exists('WeekendDeliveryIndicator', $data)) {
            $object->weekendDeliveryIndicator = $data['WeekendDeliveryIndicator'];
            unset($data['WeekendDeliveryIndicator']);
        }
        if (\array_key_exists('LiftGateRequiredIndicator', $data)) {
            $object->liftGateRequiredIndicator = $data['LiftGateRequiredIndicator'];
            unset($data['LiftGateRequiredIndicator']);
        }
        if (\array_key_exists('LimitedAccessDeliveryIndicator', $data)) {
            $object->limitedAccessDeliveryIndicator = $data['LimitedAccessDeliveryIndicator'];
            unset($data['LimitedAccessDeliveryIndicator']);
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
        if (array_key_exists('callBeforeDeliveryIndicator', get_object_vars($data)) && null !== ($data->callBeforeDeliveryIndicator ?? null)) {
            $dataArray['CallBeforeDeliveryIndicator'] = $data->callBeforeDeliveryIndicator;
        }
        if (array_key_exists('holidayDeliveryIndicator', get_object_vars($data)) && null !== ($data->holidayDeliveryIndicator ?? null)) {
            $dataArray['HolidayDeliveryIndicator'] = $data->holidayDeliveryIndicator;
        }
        if (array_key_exists('insideDeliveryIndicator', get_object_vars($data)) && null !== ($data->insideDeliveryIndicator ?? null)) {
            $dataArray['InsideDeliveryIndicator'] = $data->insideDeliveryIndicator;
        }
        if (array_key_exists('residentialDeliveryIndicator', get_object_vars($data)) && null !== ($data->residentialDeliveryIndicator ?? null)) {
            $dataArray['ResidentialDeliveryIndicator'] = $data->residentialDeliveryIndicator;
        }
        if (array_key_exists('weekendDeliveryIndicator', get_object_vars($data)) && null !== ($data->weekendDeliveryIndicator ?? null)) {
            $dataArray['WeekendDeliveryIndicator'] = $data->weekendDeliveryIndicator;
        }
        if (array_key_exists('liftGateRequiredIndicator', get_object_vars($data)) && null !== ($data->liftGateRequiredIndicator ?? null)) {
            $dataArray['LiftGateRequiredIndicator'] = $data->liftGateRequiredIndicator;
        }
        if (array_key_exists('limitedAccessDeliveryIndicator', get_object_vars($data)) && null !== ($data->limitedAccessDeliveryIndicator ?? null)) {
            $dataArray['LimitedAccessDeliveryIndicator'] = $data->limitedAccessDeliveryIndicator;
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
        return [\ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsDeliveryOptions::class => false];
    }
}