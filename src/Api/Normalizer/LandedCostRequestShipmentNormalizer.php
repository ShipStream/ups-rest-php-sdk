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
class LandedCostRequestShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\LandedCostRequestShipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\LandedCostRequestShipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\LandedCostRequestShipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('transportCost', $data) && \is_int($data['transportCost'])) {
            $data['transportCost'] = (float) $data['transportCost'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('importCountryCode', $data)) {
            $object->importCountryCode = $data['importCountryCode'];
            unset($data['importCountryCode']);
        }
        if (\array_key_exists('importProvince', $data)) {
            $object->importProvince = $data['importProvince'];
            unset($data['importProvince']);
        }
        if (\array_key_exists('shipDate', $data)) {
            $object->shipDate = $data['shipDate'];
            unset($data['shipDate']);
        }
        if (\array_key_exists('incoterms', $data)) {
            $object->incoterms = $data['incoterms'];
            unset($data['incoterms']);
        }
        if (\array_key_exists('exportCountryCode', $data)) {
            $object->exportCountryCode = $data['exportCountryCode'];
            unset($data['exportCountryCode']);
        }
        if (\array_key_exists('transModes', $data)) {
            $object->transModes = $data['transModes'];
            unset($data['transModes']);
        }
        if (\array_key_exists('transportCost', $data)) {
            $object->transportCost = $data['transportCost'];
            unset($data['transportCost']);
        }
        if (\array_key_exists('shipmentType', $data)) {
            $object->shipmentType = $data['shipmentType'];
            unset($data['shipmentType']);
        }
        if (\array_key_exists('shipmentItems', $data)) {
            $values = [];
            foreach ($data['shipmentItems'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\RequestShipmentItems::class, 'json', $context);
            }
            $object->shipmentItems = $values;
            unset($data['shipmentItems']);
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
        $dataArray['id'] = $data->id;
        $dataArray['importCountryCode'] = $data->importCountryCode;
        if (array_key_exists('importProvince', get_object_vars($data)) && null !== ($data->importProvince ?? null)) {
            $dataArray['importProvince'] = $data->importProvince;
        }
        if (array_key_exists('shipDate', get_object_vars($data)) && null !== ($data->shipDate ?? null)) {
            $dataArray['shipDate'] = $data->shipDate;
        }
        if (array_key_exists('incoterms', get_object_vars($data)) && null !== ($data->incoterms ?? null)) {
            $dataArray['incoterms'] = $data->incoterms;
        }
        $dataArray['exportCountryCode'] = $data->exportCountryCode;
        if (array_key_exists('transModes', get_object_vars($data)) && null !== ($data->transModes ?? null)) {
            $dataArray['transModes'] = $data->transModes;
        }
        if (array_key_exists('transportCost', get_object_vars($data)) && null !== ($data->transportCost ?? null)) {
            $dataArray['transportCost'] = $data->transportCost;
        }
        if (array_key_exists('shipmentType', get_object_vars($data)) && null !== ($data->shipmentType ?? null)) {
            $dataArray['shipmentType'] = $data->shipmentType;
        }
        $values = null;
        if (null !== $data->shipmentItems) {
            $values = [];
            foreach ($data->shipmentItems as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['shipmentItems'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\LandedCostRequestShipment::class => false];
    }
}