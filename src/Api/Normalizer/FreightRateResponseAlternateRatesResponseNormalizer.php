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
class FreightRateResponseAlternateRatesResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightRateResponseAlternateRatesResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightRateResponseAlternateRatesResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightRateResponseAlternateRatesResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('AlternateRateType', $data)) {
            $object->alternateRateType = $this->denormalizer->denormalize($data['AlternateRateType'], \ShipStream\Ups\Api\Model\AlternateRatesResponseAlternateRateType::class, 'json', $context);
            unset($data['AlternateRateType']);
        }
        if (\array_key_exists('Rate', $data)) {
            $values = [];
            foreach ($data['Rate'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\AlternateRatesResponseRate::class, 'json', $context);
            }
            $object->rate = $values;
            unset($data['Rate']);
        }
        if (\array_key_exists('FreightDensityRate', $data)) {
            $object->freightDensityRate = $this->denormalizer->denormalize($data['FreightDensityRate'], \ShipStream\Ups\Api\Model\AlternateRatesResponseFreightDensityRate::class, 'json', $context);
            unset($data['FreightDensityRate']);
        }
        if (\array_key_exists('BillableShipmentWeight', $data)) {
            $object->billableShipmentWeight = $this->denormalizer->denormalize($data['BillableShipmentWeight'], \ShipStream\Ups\Api\Model\AlternateRatesResponseBillableShipmentWeight::class, 'json', $context);
            unset($data['BillableShipmentWeight']);
        }
        if (\array_key_exists('TimeInTransit', $data)) {
            $object->timeInTransit = $this->denormalizer->denormalize($data['TimeInTransit'], \ShipStream\Ups\Api\Model\AlternateRatesResponseTimeInTransit::class, 'json', $context);
            unset($data['TimeInTransit']);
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
        $normalized = $data->alternateRateType === null ? null : $this->normalizer->normalize($data->alternateRateType, 'json', $context);
        $dataArray['AlternateRateType'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $values = null;
        if (null !== $data->rate) {
            $values = [];
            foreach ($data->rate as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['Rate'] = $values;
        if (array_key_exists('freightDensityRate', get_object_vars($data)) && null !== ($data->freightDensityRate ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->freightDensityRate, 'json', $context);
            $dataArray['FreightDensityRate'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('billableShipmentWeight', get_object_vars($data)) && null !== ($data->billableShipmentWeight ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->billableShipmentWeight, 'json', $context);
            $dataArray['BillableShipmentWeight'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('timeInTransit', get_object_vars($data)) && null !== ($data->timeInTransit ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->timeInTransit, 'json', $context);
            $dataArray['TimeInTransit'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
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
        return [\ShipStream\Ups\Api\Model\FreightRateResponseAlternateRatesResponse::class => false];
    }
}