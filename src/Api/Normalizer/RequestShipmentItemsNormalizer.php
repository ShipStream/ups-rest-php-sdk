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
class RequestShipmentItemsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RequestShipmentItems::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RequestShipmentItems::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RequestShipmentItems();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('grossWeight', $data) && \is_int($data['grossWeight'])) {
            $data['grossWeight'] = (float) $data['grossWeight'];
        }
        if (\array_key_exists('priceEach', $data) && \is_int($data['priceEach'])) {
            $data['priceEach'] = (float) $data['priceEach'];
        }
        if (\array_key_exists('commodityId', $data)) {
            $object->commodityId = $data['commodityId'];
            unset($data['commodityId']);
        }
        if (\array_key_exists('grossWeight', $data)) {
            $object->grossWeight = $data['grossWeight'];
            unset($data['grossWeight']);
        }
        if (\array_key_exists('grossWeightUnit', $data)) {
            $object->grossWeightUnit = $data['grossWeightUnit'];
            unset($data['grossWeightUnit']);
        }
        if (\array_key_exists('priceEach', $data)) {
            $object->priceEach = $data['priceEach'];
            unset($data['priceEach']);
        }
        if (\array_key_exists('commodityCurrencyCode', $data)) {
            $object->commodityCurrencyCode = $data['commodityCurrencyCode'];
            unset($data['commodityCurrencyCode']);
        }
        if (\array_key_exists('quantity', $data)) {
            $object->quantity = $data['quantity'];
            unset($data['quantity']);
        }
        if (\array_key_exists('UOM', $data)) {
            $object->uOM = $data['UOM'];
            unset($data['UOM']);
        }
        if (\array_key_exists('hsCode', $data)) {
            $object->hsCode = $data['hsCode'];
            unset($data['hsCode']);
        }
        if (\array_key_exists('description', $data)) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        if (\array_key_exists('originCountryCode', $data)) {
            $object->originCountryCode = $data['originCountryCode'];
            unset($data['originCountryCode']);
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
        $dataArray['commodityId'] = $data->commodityId;
        if (array_key_exists('grossWeight', get_object_vars($data)) && null !== ($data->grossWeight ?? null)) {
            $dataArray['grossWeight'] = $data->grossWeight;
        }
        if (array_key_exists('grossWeightUnit', get_object_vars($data)) && null !== ($data->grossWeightUnit ?? null)) {
            $dataArray['grossWeightUnit'] = $data->grossWeightUnit;
        }
        $dataArray['priceEach'] = $data->priceEach;
        $dataArray['commodityCurrencyCode'] = $data->commodityCurrencyCode;
        $dataArray['quantity'] = $data->quantity;
        $dataArray['UOM'] = $data->uOM;
        if (array_key_exists('hsCode', get_object_vars($data)) && null !== ($data->hsCode ?? null)) {
            $dataArray['hsCode'] = $data->hsCode;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        $dataArray['originCountryCode'] = $data->originCountryCode;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\RequestShipmentItems::class => false];
    }
}