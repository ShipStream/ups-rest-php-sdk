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
class ShipmentCommodityNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentCommodity::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentCommodity::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentCommodity();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('CommodityID', $data)) {
            $object->commodityID = $data['CommodityID'];
            unset($data['CommodityID']);
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
            unset($data['Description']);
        }
        if (\array_key_exists('Weight', $data)) {
            $object->weight = $data['Weight'];
            unset($data['Weight']);
        }
        if (\array_key_exists('Dimensions', $data)) {
            $object->dimensions = $this->denormalizer->denormalize($data['Dimensions'], \ShipStream\Ups\Api\Model\FreightShipCommodityDimensions::class, 'json', $context);
            unset($data['Dimensions']);
        }
        if (\array_key_exists('NumberOfPieces', $data)) {
            $object->numberOfPieces = $data['NumberOfPieces'];
            unset($data['NumberOfPieces']);
        }
        if (\array_key_exists('PackagingType', $data)) {
            $object->packagingType = $this->denormalizer->denormalize($data['PackagingType'], \ShipStream\Ups\Api\Model\CommodityPackagingType::class, 'json', $context);
            unset($data['PackagingType']);
        }
        if (\array_key_exists('DangerousGoodsIndicator', $data)) {
            $object->dangerousGoodsIndicator = $data['DangerousGoodsIndicator'];
            unset($data['DangerousGoodsIndicator']);
        }
        if (\array_key_exists('CommodityValue', $data)) {
            $object->commodityValue = $data['CommodityValue'];
            unset($data['CommodityValue']);
        }
        if (\array_key_exists('FreightClass', $data)) {
            $object->freightClass = $data['FreightClass'];
            unset($data['FreightClass']);
        }
        if (\array_key_exists('NMFCCommodityCode', $data)) {
            $object->nMFCCommodityCode = $data['NMFCCommodityCode'];
            unset($data['NMFCCommodityCode']);
        }
        if (\array_key_exists('NMFCCommodity', $data)) {
            $object->nMFCCommodity = $this->denormalizer->denormalize($data['NMFCCommodity'], \ShipStream\Ups\Api\Model\CommodityNMFCCommodity::class, 'json', $context);
            unset($data['NMFCCommodity']);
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
        if (array_key_exists('commodityID', get_object_vars($data)) && null !== ($data->commodityID ?? null)) {
            $dataArray['CommodityID'] = $data->commodityID;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['Description'] = $data->description;
        }
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $dataArray['Weight'] = $data->weight;
        }
        if (array_key_exists('dimensions', get_object_vars($data)) && null !== ($data->dimensions ?? null)) {
            $normalized = $this->normalizer->normalize($data->dimensions, 'json', $context);
            $dataArray['Dimensions'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('numberOfPieces', get_object_vars($data)) && null !== ($data->numberOfPieces ?? null)) {
            $dataArray['NumberOfPieces'] = $data->numberOfPieces;
        }
        if (array_key_exists('packagingType', get_object_vars($data)) && null !== ($data->packagingType ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->packagingType, 'json', $context);
            $dataArray['PackagingType'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('dangerousGoodsIndicator', get_object_vars($data)) && null !== ($data->dangerousGoodsIndicator ?? null)) {
            $dataArray['DangerousGoodsIndicator'] = $data->dangerousGoodsIndicator;
        }
        if (array_key_exists('commodityValue', get_object_vars($data)) && null !== ($data->commodityValue ?? null)) {
            $dataArray['CommodityValue'] = $data->commodityValue;
        }
        $dataArray['FreightClass'] = $data->freightClass;
        if (array_key_exists('nMFCCommodityCode', get_object_vars($data)) && null !== ($data->nMFCCommodityCode ?? null)) {
            $dataArray['NMFCCommodityCode'] = $data->nMFCCommodityCode;
        }
        if (array_key_exists('nMFCCommodity', get_object_vars($data)) && null !== ($data->nMFCCommodity ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->nMFCCommodity, 'json', $context);
            $dataArray['NMFCCommodity'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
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
        return [\ShipStream\Ups\Api\Model\ShipmentCommodity::class => false];
    }
}