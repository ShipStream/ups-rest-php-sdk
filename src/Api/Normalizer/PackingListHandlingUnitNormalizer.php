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
class PackingListHandlingUnitNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PackingListHandlingUnit::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PackingListHandlingUnit::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PackingListHandlingUnit();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Commodity', $data)) {
            $values = [];
            foreach ($data['Commodity'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\HandlingUnitCommodity::class, 'json', $context);
            }
            $object->commodity = $values;
            unset($data['Commodity']);
        }
        if (\array_key_exists('SpecialInstructions', $data)) {
            $object->specialInstructions = $data['SpecialInstructions'];
            unset($data['SpecialInstructions']);
        }
        if (\array_key_exists('TotalNumberOfPieces', $data)) {
            $object->totalNumberOfPieces = $data['TotalNumberOfPieces'];
            unset($data['TotalNumberOfPieces']);
        }
        if (\array_key_exists('TotalWeight', $data)) {
            $object->totalWeight = $data['TotalWeight'];
            unset($data['TotalWeight']);
        }
        if (\array_key_exists('UnitOfMeasurement', $data)) {
            $object->unitOfMeasurement = $this->denormalizer->denormalize($data['UnitOfMeasurement'], \ShipStream\Ups\Api\Model\HandlingUnitUnitOfMeasurement::class, 'json', $context);
            unset($data['UnitOfMeasurement']);
        }
        if (\array_key_exists('CurrencyCode', $data)) {
            $object->currencyCode = $data['CurrencyCode'];
            unset($data['CurrencyCode']);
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
        if (array_key_exists('commodity', get_object_vars($data)) && null !== ($data->commodity ?? null)) {
            $values = [];
            foreach ($data->commodity as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['Commodity'] = $values;
        }
        if (array_key_exists('specialInstructions', get_object_vars($data)) && null !== ($data->specialInstructions ?? null)) {
            $dataArray['SpecialInstructions'] = $data->specialInstructions;
        }
        if (array_key_exists('totalNumberOfPieces', get_object_vars($data)) && null !== ($data->totalNumberOfPieces ?? null)) {
            $dataArray['TotalNumberOfPieces'] = $data->totalNumberOfPieces;
        }
        if (array_key_exists('totalWeight', get_object_vars($data)) && null !== ($data->totalWeight ?? null)) {
            $dataArray['TotalWeight'] = $data->totalWeight;
        }
        if (array_key_exists('unitOfMeasurement', get_object_vars($data)) && null !== ($data->unitOfMeasurement ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->unitOfMeasurement, 'json', $context);
            $dataArray['UnitOfMeasurement'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('currencyCode', get_object_vars($data)) && null !== ($data->currencyCode ?? null)) {
            $dataArray['CurrencyCode'] = $data->currencyCode;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\PackingListHandlingUnit::class => false];
    }
}