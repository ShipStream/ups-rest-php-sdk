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
class PickupCreationRequestFreightOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupCreationRequestFreightOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupCreationRequestFreightOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupCreationRequestFreightOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ShipmentServiceOptions', $data)) {
            $object->shipmentServiceOptions = $this->denormalizer->denormalize($data['ShipmentServiceOptions'], \ShipStream\Ups\Api\Model\FreightOptionsShipmentServiceOptions::class, 'json', $context);
            unset($data['ShipmentServiceOptions']);
        }
        if (\array_key_exists('OriginServiceCenterCode', $data)) {
            $object->originServiceCenterCode = $data['OriginServiceCenterCode'];
            unset($data['OriginServiceCenterCode']);
        }
        if (\array_key_exists('OriginServiceCountryCode', $data)) {
            $object->originServiceCountryCode = $data['OriginServiceCountryCode'];
            unset($data['OriginServiceCountryCode']);
        }
        if (\array_key_exists('DestinationAddress', $data)) {
            $object->destinationAddress = $this->denormalizer->denormalize($data['DestinationAddress'], \ShipStream\Ups\Api\Model\FreightOptionsDestinationAddress::class, 'json', $context);
            unset($data['DestinationAddress']);
        }
        if (\array_key_exists('ShipmentDetail', $data)) {
            $object->shipmentDetail = $this->denormalizer->denormalize($data['ShipmentDetail'], \ShipStream\Ups\Api\Model\FreightOptionsShipmentDetail::class, 'json', $context);
            unset($data['ShipmentDetail']);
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
        if (array_key_exists('shipmentServiceOptions', get_object_vars($data)) && null !== ($data->shipmentServiceOptions ?? null)) {
            $normalized = $this->normalizer->normalize($data->shipmentServiceOptions, 'json', $context);
            $dataArray['ShipmentServiceOptions'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('originServiceCenterCode', get_object_vars($data)) && null !== ($data->originServiceCenterCode ?? null)) {
            $dataArray['OriginServiceCenterCode'] = $data->originServiceCenterCode;
        }
        if (array_key_exists('originServiceCountryCode', get_object_vars($data)) && null !== ($data->originServiceCountryCode ?? null)) {
            $dataArray['OriginServiceCountryCode'] = $data->originServiceCountryCode;
        }
        if (array_key_exists('destinationAddress', get_object_vars($data)) && null !== ($data->destinationAddress ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->destinationAddress, 'json', $context);
            $dataArray['DestinationAddress'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $normalized_2 = $data->shipmentDetail === null ? null : $this->normalizer->normalize($data->shipmentDetail, 'json', $context);
        $dataArray['ShipmentDetail'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\PickupCreationRequestFreightOptions::class => false];
    }
}