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
class FreightRateRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightRateRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightRateRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightRateRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Request', $data)) {
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\FreightRateRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('ShipFrom', $data)) {
            $object->shipFrom = $this->denormalizer->denormalize($data['ShipFrom'], \ShipStream\Ups\Api\Model\FreightRateRequestShipFrom::class, 'json', $context);
            unset($data['ShipFrom']);
        }
        if (\array_key_exists('ShipTo', $data)) {
            $object->shipTo = $this->denormalizer->denormalize($data['ShipTo'], \ShipStream\Ups\Api\Model\FreightRateRequestShipTo::class, 'json', $context);
            unset($data['ShipTo']);
        }
        if (\array_key_exists('PaymentInformation', $data)) {
            $object->paymentInformation = $this->denormalizer->denormalize($data['PaymentInformation'], \ShipStream\Ups\Api\Model\FreightRateRequestPaymentInformation::class, 'json', $context);
            unset($data['PaymentInformation']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\FreightRateRequestService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('HandlingUnitOne', $data)) {
            $object->handlingUnitOne = $this->denormalizer->denormalize($data['HandlingUnitOne'], \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnitOne::class, 'json', $context);
            unset($data['HandlingUnitOne']);
        }
        if (\array_key_exists('HandlingUnitTwo', $data)) {
            $object->handlingUnitTwo = $this->denormalizer->denormalize($data['HandlingUnitTwo'], \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnitTwo::class, 'json', $context);
            unset($data['HandlingUnitTwo']);
        }
        if (\array_key_exists('Commodity', $data)) {
            $values = [];
            foreach ($data['Commodity'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\FreightRateRequestCommodity::class, 'json', $context);
            }
            $object->commodity = $values;
            unset($data['Commodity']);
        }
        if (\array_key_exists('ShipmentServiceOptions', $data)) {
            $object->shipmentServiceOptions = $this->denormalizer->denormalize($data['ShipmentServiceOptions'], \ShipStream\Ups\Api\Model\FreightRateRequestShipmentServiceOptions::class, 'json', $context);
            unset($data['ShipmentServiceOptions']);
        }
        if (\array_key_exists('PickupRequest', $data)) {
            $object->pickupRequest = $this->denormalizer->denormalize($data['PickupRequest'], \ShipStream\Ups\Api\Model\FreightRateRequestPickupRequest::class, 'json', $context);
            unset($data['PickupRequest']);
        }
        if (\array_key_exists('AlternateRateOptions', $data)) {
            $object->alternateRateOptions = $this->denormalizer->denormalize($data['AlternateRateOptions'], \ShipStream\Ups\Api\Model\FreightRateRequestAlternateRateOptions::class, 'json', $context);
            unset($data['AlternateRateOptions']);
        }
        if (\array_key_exists('GFPOptions', $data)) {
            $object->gFPOptions = $this->denormalizer->denormalize($data['GFPOptions'], \ShipStream\Ups\Api\Model\FreightRateRequestGFPOptions::class, 'json', $context);
            unset($data['GFPOptions']);
        }
        if (\array_key_exists('HandlingUnitWeight', $data)) {
            $object->handlingUnitWeight = $this->denormalizer->denormalize($data['HandlingUnitWeight'], \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnitWeight::class, 'json', $context);
            unset($data['HandlingUnitWeight']);
        }
        if (\array_key_exists('AdjustedWeightIndicator', $data)) {
            $object->adjustedWeightIndicator = $data['AdjustedWeightIndicator'];
            unset($data['AdjustedWeightIndicator']);
        }
        if (\array_key_exists('TimeInTransitIndicator', $data)) {
            $object->timeInTransitIndicator = $data['TimeInTransitIndicator'];
            unset($data['TimeInTransitIndicator']);
        }
        if (\array_key_exists('HandlingUnits', $data)) {
            $values_1 = [];
            foreach ($data['HandlingUnits'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\FreightRateRequestHandlingUnits::class, 'json', $context);
            }
            $object->handlingUnits = $values_1;
            unset($data['HandlingUnits']);
        }
        if (\array_key_exists('AdjustedHeightIndicator', $data)) {
            $object->adjustedHeightIndicator = $data['AdjustedHeightIndicator'];
            unset($data['AdjustedHeightIndicator']);
        }
        if (\array_key_exists('DensityEligibleIndicator', $data)) {
            $object->densityEligibleIndicator = $data['DensityEligibleIndicator'];
            unset($data['DensityEligibleIndicator']);
        }
        if (\array_key_exists('QuoteNumberIndicator', $data)) {
            $object->quoteNumberIndicator = $data['QuoteNumberIndicator'];
            unset($data['QuoteNumberIndicator']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->shipFrom === null ? null : $this->normalizer->normalize($data->shipFrom, 'json', $context);
        $dataArray['ShipFrom'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $normalized_2 = $data->shipTo === null ? null : $this->normalizer->normalize($data->shipTo, 'json', $context);
        $dataArray['ShipTo'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        $normalized_3 = $data->paymentInformation === null ? null : $this->normalizer->normalize($data->paymentInformation, 'json', $context);
        $dataArray['PaymentInformation'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        $normalized_4 = $data->service === null ? null : $this->normalizer->normalize($data->service, 'json', $context);
        $dataArray['Service'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (array_key_exists('handlingUnitOne', get_object_vars($data)) && null !== ($data->handlingUnitOne ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->handlingUnitOne, 'json', $context);
            $dataArray['HandlingUnitOne'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('handlingUnitTwo', get_object_vars($data)) && null !== ($data->handlingUnitTwo ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->handlingUnitTwo, 'json', $context);
            $dataArray['HandlingUnitTwo'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        $values = null;
        if (null !== $data->commodity) {
            $values = [];
            foreach ($data->commodity as $value) {
                $normalized_7 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
            }
        }
        $dataArray['Commodity'] = $values;
        if (array_key_exists('shipmentServiceOptions', get_object_vars($data)) && null !== ($data->shipmentServiceOptions ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->shipmentServiceOptions, 'json', $context);
            $dataArray['ShipmentServiceOptions'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('pickupRequest', get_object_vars($data)) && null !== ($data->pickupRequest ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->pickupRequest, 'json', $context);
            $dataArray['PickupRequest'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('alternateRateOptions', get_object_vars($data)) && null !== ($data->alternateRateOptions ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->alternateRateOptions, 'json', $context);
            $dataArray['AlternateRateOptions'] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('gFPOptions', get_object_vars($data)) && null !== ($data->gFPOptions ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->gFPOptions, 'json', $context);
            $dataArray['GFPOptions'] = \is_iterable($normalized_11) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('handlingUnitWeight', get_object_vars($data)) && null !== ($data->handlingUnitWeight ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->handlingUnitWeight, 'json', $context);
            $dataArray['HandlingUnitWeight'] = \is_iterable($normalized_12) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        if (array_key_exists('adjustedWeightIndicator', get_object_vars($data)) && null !== ($data->adjustedWeightIndicator ?? null)) {
            $dataArray['AdjustedWeightIndicator'] = $data->adjustedWeightIndicator;
        }
        if (array_key_exists('timeInTransitIndicator', get_object_vars($data)) && null !== ($data->timeInTransitIndicator ?? null)) {
            $dataArray['TimeInTransitIndicator'] = $data->timeInTransitIndicator;
        }
        if (array_key_exists('handlingUnits', get_object_vars($data)) && null !== ($data->handlingUnits ?? null)) {
            $values_1 = [];
            foreach ($data->handlingUnits as $value_1) {
                $normalized_13 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_13) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_13) : $normalized_13;
            }
            $dataArray['HandlingUnits'] = $values_1;
        }
        if (array_key_exists('adjustedHeightIndicator', get_object_vars($data)) && null !== ($data->adjustedHeightIndicator ?? null)) {
            $dataArray['AdjustedHeightIndicator'] = $data->adjustedHeightIndicator;
        }
        if (array_key_exists('densityEligibleIndicator', get_object_vars($data)) && null !== ($data->densityEligibleIndicator ?? null)) {
            $dataArray['DensityEligibleIndicator'] = $data->densityEligibleIndicator;
        }
        if (array_key_exists('quoteNumberIndicator', get_object_vars($data)) && null !== ($data->quoteNumberIndicator ?? null)) {
            $dataArray['QuoteNumberIndicator'] = $data->quoteNumberIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\FreightRateRequest::class => false];
    }
}