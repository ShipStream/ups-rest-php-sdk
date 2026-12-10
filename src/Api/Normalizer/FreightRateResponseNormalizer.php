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
class FreightRateResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightRateResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightRateResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightRateResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Response', $data)) {
            $object->response = $this->denormalizer->denormalize($data['Response'], \ShipStream\Ups\Api\Model\FreightRateResponseResponse::class, 'json', $context);
            unset($data['Response']);
        }
        if (\array_key_exists('Rate', $data)) {
            $values = [];
            foreach ($data['Rate'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\FreightRateResponseRate::class, 'json', $context);
            }
            $object->rate = $values;
            unset($data['Rate']);
        }
        if (\array_key_exists('FreightDensityRate', $data)) {
            $object->freightDensityRate = $this->denormalizer->denormalize($data['FreightDensityRate'], \ShipStream\Ups\Api\Model\FreightRateResponseFreightDensityRate::class, 'json', $context);
            unset($data['FreightDensityRate']);
        }
        if (\array_key_exists('Commodity', $data)) {
            $values_1 = [];
            foreach ($data['Commodity'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\FreightRateResponseCommodity::class, 'json', $context);
            }
            $object->commodity = $values_1;
            unset($data['Commodity']);
        }
        if (\array_key_exists('TotalShipmentCharge', $data)) {
            $object->totalShipmentCharge = $this->denormalizer->denormalize($data['TotalShipmentCharge'], \ShipStream\Ups\Api\Model\FreightRateResponseTotalShipmentCharge::class, 'json', $context);
            unset($data['TotalShipmentCharge']);
        }
        if (\array_key_exists('BillableShipmentWeight', $data)) {
            $object->billableShipmentWeight = $this->denormalizer->denormalize($data['BillableShipmentWeight'], \ShipStream\Ups\Api\Model\FreightRateResponseBillableShipmentWeight::class, 'json', $context);
            unset($data['BillableShipmentWeight']);
        }
        if (\array_key_exists('DimensionalWeight', $data)) {
            $object->dimensionalWeight = $this->denormalizer->denormalize($data['DimensionalWeight'], \ShipStream\Ups\Api\Model\FreightRateResponseDimensionalWeight::class, 'json', $context);
            unset($data['DimensionalWeight']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\FreightRateResponseService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('GuaranteedIndicator', $data)) {
            $object->guaranteedIndicator = $data['GuaranteedIndicator'];
            unset($data['GuaranteedIndicator']);
        }
        if (\array_key_exists('MinimumChargeAppliedIndicator', $data)) {
            $object->minimumChargeAppliedIndicator = $data['MinimumChargeAppliedIndicator'];
            unset($data['MinimumChargeAppliedIndicator']);
        }
        if (\array_key_exists('AlternateRatesResponse', $data)) {
            $values_2 = [];
            foreach ($data['AlternateRatesResponse'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\FreightRateResponseAlternateRatesResponse::class, 'json', $context);
            }
            $object->alternateRatesResponse = $values_2;
            unset($data['AlternateRatesResponse']);
        }
        if (\array_key_exists('TimeInTransit', $data)) {
            $object->timeInTransit = $this->denormalizer->denormalize($data['TimeInTransit'], \ShipStream\Ups\Api\Model\FreightRateResponseTimeInTransit::class, 'json', $context);
            unset($data['TimeInTransit']);
        }
        if (\array_key_exists('HandlingUnits', $data)) {
            $object->handlingUnits = $this->denormalizer->denormalize($data['HandlingUnits'], \ShipStream\Ups\Api\Model\FreightRateResponseHandlingUnits::class, 'json', $context);
            unset($data['HandlingUnits']);
        }
        if (\array_key_exists('QuoteNumber', $data)) {
            $object->quoteNumber = $data['QuoteNumber'];
            unset($data['QuoteNumber']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $normalized = $data->response === null ? null : $this->normalizer->normalize($data->response, 'json', $context);
        $dataArray['Response'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('rate', get_object_vars($data)) && null !== ($data->rate ?? null)) {
            $values = [];
            foreach ($data->rate as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['Rate'] = $values;
        }
        if (array_key_exists('freightDensityRate', get_object_vars($data)) && null !== ($data->freightDensityRate ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->freightDensityRate, 'json', $context);
            $dataArray['FreightDensityRate'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        $values_1 = null;
        if (null !== $data->commodity) {
            $values_1 = [];
            foreach ($data->commodity as $value_1) {
                $normalized_3 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
        }
        $dataArray['Commodity'] = $values_1;
        if (array_key_exists('totalShipmentCharge', get_object_vars($data)) && null !== ($data->totalShipmentCharge ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->totalShipmentCharge, 'json', $context);
            $dataArray['TotalShipmentCharge'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('billableShipmentWeight', get_object_vars($data)) && null !== ($data->billableShipmentWeight ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->billableShipmentWeight, 'json', $context);
            $dataArray['BillableShipmentWeight'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('dimensionalWeight', get_object_vars($data)) && null !== ($data->dimensionalWeight ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->dimensionalWeight, 'json', $context);
            $dataArray['DimensionalWeight'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('service', get_object_vars($data)) && null !== ($data->service ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->service, 'json', $context);
            $dataArray['Service'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('guaranteedIndicator', get_object_vars($data)) && null !== ($data->guaranteedIndicator ?? null)) {
            $dataArray['GuaranteedIndicator'] = $data->guaranteedIndicator;
        }
        if (array_key_exists('minimumChargeAppliedIndicator', get_object_vars($data)) && null !== ($data->minimumChargeAppliedIndicator ?? null)) {
            $dataArray['MinimumChargeAppliedIndicator'] = $data->minimumChargeAppliedIndicator;
        }
        if (array_key_exists('alternateRatesResponse', get_object_vars($data)) && null !== ($data->alternateRatesResponse ?? null)) {
            $values_2 = [];
            foreach ($data->alternateRatesResponse as $value_2) {
                $normalized_8 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
            }
            $dataArray['AlternateRatesResponse'] = $values_2;
        }
        if (array_key_exists('timeInTransit', get_object_vars($data)) && null !== ($data->timeInTransit ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->timeInTransit, 'json', $context);
            $dataArray['TimeInTransit'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('handlingUnits', get_object_vars($data)) && null !== ($data->handlingUnits ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->handlingUnits, 'json', $context);
            $dataArray['HandlingUnits'] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('quoteNumber', get_object_vars($data)) && null !== ($data->quoteNumber ?? null)) {
            $dataArray['QuoteNumber'] = $data->quoteNumber;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\FreightRateResponse::class => false];
    }
}