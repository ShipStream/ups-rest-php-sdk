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
class PreNotificationRequestShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PreNotificationRequestShipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PreNotificationRequestShipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PreNotificationRequestShipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ShipperNumber', $data)) {
            $object->shipperNumber = $data['ShipperNumber'];
            unset($data['ShipperNumber']);
        }
        if (\array_key_exists('ShipmentIdentificationNumber', $data)) {
            $object->shipmentIdentificationNumber = $data['ShipmentIdentificationNumber'];
            unset($data['ShipmentIdentificationNumber']);
        }
        if (\array_key_exists('ShipToAddress', $data)) {
            $object->shipToAddress = $this->denormalizer->denormalize($data['ShipToAddress'], \ShipStream\Ups\Api\Model\PreNotificationShipmentShipToAddress::class, 'json', $context);
            unset($data['ShipToAddress']);
        }
        if (\array_key_exists('ShipFromAddress', $data)) {
            $object->shipFromAddress = $this->denormalizer->denormalize($data['ShipFromAddress'], \ShipStream\Ups\Api\Model\PreNotificationShipmentShipFromAddress::class, 'json', $context);
            unset($data['ShipFromAddress']);
        }
        if (\array_key_exists('PickupDate', $data)) {
            $object->pickupDate = $data['PickupDate'];
            unset($data['PickupDate']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\ShipmentService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('RegulationSet', $data)) {
            $object->regulationSet = $data['RegulationSet'];
            unset($data['RegulationSet']);
        }
        if (\array_key_exists('Package', $data)) {
            $values = [];
            foreach ($data['Package'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PreNotificationShipmentPackage::class, 'json', $context);
            }
            $object->package = $values;
            unset($data['Package']);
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
        $dataArray['ShipperNumber'] = $data->shipperNumber;
        $dataArray['ShipmentIdentificationNumber'] = $data->shipmentIdentificationNumber;
        $normalized = $data->shipToAddress === null ? null : $this->normalizer->normalize($data->shipToAddress, 'json', $context);
        $dataArray['ShipToAddress'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->shipFromAddress === null ? null : $this->normalizer->normalize($data->shipFromAddress, 'json', $context);
        $dataArray['ShipFromAddress'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $dataArray['PickupDate'] = $data->pickupDate;
        $normalized_2 = $data->service === null ? null : $this->normalizer->normalize($data->service, 'json', $context);
        $dataArray['Service'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $dataArray['RegulationSet'] = $data->regulationSet;
        $values = null;
        if (null !== $data->package) {
            $values = [];
            foreach ($data->package as $value) {
                $normalized_3 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
        }
        $dataArray['Package'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\PreNotificationRequestShipment::class => false];
    }
}