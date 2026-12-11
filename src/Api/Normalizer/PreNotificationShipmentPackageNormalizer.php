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
class PreNotificationShipmentPackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PreNotificationShipmentPackage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PreNotificationShipmentPackage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PreNotificationShipmentPackage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('PackageWeight', $data)) {
            $object->packageWeight = $this->denormalizer->denormalize($data['PackageWeight'], \ShipStream\Ups\Api\Model\PackagePackageWeight::class, 'json', $context);
            unset($data['PackageWeight']);
        }
        if (\array_key_exists('TransportationMode', $data)) {
            $object->transportationMode = $data['TransportationMode'];
            unset($data['TransportationMode']);
        }
        if (\array_key_exists('VoidIndicator', $data)) {
            $object->voidIndicator = $data['VoidIndicator'];
            unset($data['VoidIndicator']);
        }
        if (\array_key_exists('PackagePoints', $data)) {
            $object->packagePoints = $data['PackagePoints'];
            unset($data['PackagePoints']);
        }
        if (\array_key_exists('ChemicalRecord', $data)) {
            $values = [];
            foreach ($data['ChemicalRecord'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PreNotificationPackageChemicalRecord::class, 'json', $context);
            }
            $object->chemicalRecord = $values;
            unset($data['ChemicalRecord']);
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
        $dataArray['TrackingNumber'] = $data->trackingNumber;
        $normalized = $data->packageWeight === null ? null : $this->normalizer->normalize($data->packageWeight, 'json', $context);
        $dataArray['PackageWeight'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('transportationMode', get_object_vars($data)) && null !== ($data->transportationMode ?? null)) {
            $dataArray['TransportationMode'] = $data->transportationMode;
        }
        if (array_key_exists('voidIndicator', get_object_vars($data)) && null !== ($data->voidIndicator ?? null)) {
            $dataArray['VoidIndicator'] = $data->voidIndicator;
        }
        if (array_key_exists('packagePoints', get_object_vars($data)) && null !== ($data->packagePoints ?? null)) {
            $dataArray['PackagePoints'] = $data->packagePoints;
        }
        $values = null;
        if (null !== $data->chemicalRecord) {
            $values = [];
            foreach ($data->chemicalRecord as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['ChemicalRecord'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\PreNotificationShipmentPackage::class => false];
    }
}