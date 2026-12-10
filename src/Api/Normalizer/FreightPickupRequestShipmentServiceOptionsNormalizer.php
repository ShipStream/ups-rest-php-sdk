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
class FreightPickupRequestShipmentServiceOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentServiceOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentServiceOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentServiceOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('FreezableProtectionIndicator', $data)) {
            $object->freezableProtectionIndicator = $data['FreezableProtectionIndicator'];
            unset($data['FreezableProtectionIndicator']);
        }
        if (\array_key_exists('LimitedAccessPickupIndicator', $data)) {
            $object->limitedAccessPickupIndicator = $data['LimitedAccessPickupIndicator'];
            unset($data['LimitedAccessPickupIndicator']);
        }
        if (\array_key_exists('LimitedAccessDeliveryIndicator', $data)) {
            $object->limitedAccessDeliveryIndicator = $data['LimitedAccessDeliveryIndicator'];
            unset($data['LimitedAccessDeliveryIndicator']);
        }
        if (\array_key_exists('ExtremeLengthIndicator', $data)) {
            $object->extremeLengthIndicator = $data['ExtremeLengthIndicator'];
            unset($data['ExtremeLengthIndicator']);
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
        if (array_key_exists('freezableProtectionIndicator', get_object_vars($data)) && null !== ($data->freezableProtectionIndicator ?? null)) {
            $dataArray['FreezableProtectionIndicator'] = $data->freezableProtectionIndicator;
        }
        if (array_key_exists('limitedAccessPickupIndicator', get_object_vars($data)) && null !== ($data->limitedAccessPickupIndicator ?? null)) {
            $dataArray['LimitedAccessPickupIndicator'] = $data->limitedAccessPickupIndicator;
        }
        if (array_key_exists('limitedAccessDeliveryIndicator', get_object_vars($data)) && null !== ($data->limitedAccessDeliveryIndicator ?? null)) {
            $dataArray['LimitedAccessDeliveryIndicator'] = $data->limitedAccessDeliveryIndicator;
        }
        if (array_key_exists('extremeLengthIndicator', get_object_vars($data)) && null !== ($data->extremeLengthIndicator ?? null)) {
            $dataArray['ExtremeLengthIndicator'] = $data->extremeLengthIndicator;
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
        return [\ShipStream\Ups\Api\Model\FreightPickupRequestShipmentServiceOptions::class => false];
    }
}