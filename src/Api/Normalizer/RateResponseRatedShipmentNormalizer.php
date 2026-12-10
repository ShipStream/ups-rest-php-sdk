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
class RateResponseRatedShipmentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateResponseRatedShipment::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateResponseRatedShipment::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateResponseRatedShipment();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Disclaimer', $data)) {
            $values = [];
            foreach ($data['Disclaimer'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\RatedShipmentDisclaimer::class, 'json', $context);
            }
            $object->disclaimer = $values;
            unset($data['Disclaimer']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\RatedShipmentService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('RateChart', $data)) {
            $object->rateChart = $data['RateChart'];
            unset($data['RateChart']);
        }
        if (\array_key_exists('RatedShipmentAlert', $data)) {
            $values_1 = [];
            foreach ($data['RatedShipmentAlert'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\RatedShipmentRatedShipmentAlert::class, 'json', $context);
            }
            $object->ratedShipmentAlert = $values_1;
            unset($data['RatedShipmentAlert']);
        }
        if (\array_key_exists('BillableWeightCalculationMethod', $data)) {
            $object->billableWeightCalculationMethod = $data['BillableWeightCalculationMethod'];
            unset($data['BillableWeightCalculationMethod']);
        }
        if (\array_key_exists('RatingMethod', $data)) {
            $object->ratingMethod = $data['RatingMethod'];
            unset($data['RatingMethod']);
        }
        if (\array_key_exists('BillingWeight', $data)) {
            $object->billingWeight = $this->denormalizer->denormalize($data['BillingWeight'], \ShipStream\Ups\Api\Model\RatedShipmentBillingWeight::class, 'json', $context);
            unset($data['BillingWeight']);
        }
        if (\array_key_exists('TransportationCharges', $data)) {
            $object->transportationCharges = $this->denormalizer->denormalize($data['TransportationCharges'], \ShipStream\Ups\Api\Model\RatedShipmentTransportationCharges::class, 'json', $context);
            unset($data['TransportationCharges']);
        }
        if (\array_key_exists('BaseServiceCharge', $data)) {
            $object->baseServiceCharge = $this->denormalizer->denormalize($data['BaseServiceCharge'], \ShipStream\Ups\Api\Model\RatedShipmentBaseServiceCharge::class, 'json', $context);
            unset($data['BaseServiceCharge']);
        }
        if (\array_key_exists('ItemizedCharges', $data)) {
            $values_2 = [];
            foreach ($data['ItemizedCharges'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\RatedShipmentItemizedCharges::class, 'json', $context);
            }
            $object->itemizedCharges = $values_2;
            unset($data['ItemizedCharges']);
        }
        if (\array_key_exists('FRSShipmentData', $data)) {
            $object->fRSShipmentData = $this->denormalizer->denormalize($data['FRSShipmentData'], \ShipStream\Ups\Api\Model\RatedShipmentFRSShipmentData::class, 'json', $context);
            unset($data['FRSShipmentData']);
        }
        if (\array_key_exists('ServiceOptionsCharges', $data)) {
            $object->serviceOptionsCharges = $this->denormalizer->denormalize($data['ServiceOptionsCharges'], \ShipStream\Ups\Api\Model\RatedShipmentServiceOptionsCharges::class, 'json', $context);
            unset($data['ServiceOptionsCharges']);
        }
        if (\array_key_exists('TaxCharges', $data)) {
            $values_3 = [];
            foreach ($data['TaxCharges'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \ShipStream\Ups\Api\Model\RatedShipmentTaxCharges::class, 'json', $context);
            }
            $object->taxCharges = $values_3;
            unset($data['TaxCharges']);
        }
        if (\array_key_exists('TotalCharges', $data)) {
            $object->totalCharges = $this->denormalizer->denormalize($data['TotalCharges'], \ShipStream\Ups\Api\Model\RatedShipmentTotalCharges::class, 'json', $context);
            unset($data['TotalCharges']);
        }
        if (\array_key_exists('TotalChargesWithTaxes', $data)) {
            $object->totalChargesWithTaxes = $this->denormalizer->denormalize($data['TotalChargesWithTaxes'], \ShipStream\Ups\Api\Model\RatedShipmentTotalChargesWithTaxes::class, 'json', $context);
            unset($data['TotalChargesWithTaxes']);
        }
        if (\array_key_exists('NegotiatedRateCharges', $data) && $data['NegotiatedRateCharges'] !== null) {
            $object->negotiatedRateCharges = $this->denormalizer->denormalize($data['NegotiatedRateCharges'], \ShipStream\Ups\Api\Model\RatedShipmentNegotiatedRateCharges::class, 'json', $context);
            unset($data['NegotiatedRateCharges']);
        }
        elseif (\array_key_exists('NegotiatedRateCharges', $data)) {
            $object->negotiatedRateCharges = null;
            unset($data['NegotiatedRateCharges']);
        }
        if (\array_key_exists('RatedPackage', $data)) {
            $values_4 = [];
            foreach ($data['RatedPackage'] as $value_4) {
                $values_4[] = $this->denormalizer->denormalize($value_4, \ShipStream\Ups\Api\Model\RatedShipmentRatedPackage::class, 'json', $context);
            }
            $object->ratedPackage = $values_4;
            unset($data['RatedPackage']);
        }
        if (\array_key_exists('TimeInTransit', $data) && $data['TimeInTransit'] !== null) {
            $object->timeInTransit = $this->denormalizer->denormalize($data['TimeInTransit'], \ShipStream\Ups\Api\Model\RatedShipmentTimeInTransit::class, 'json', $context);
            unset($data['TimeInTransit']);
        }
        elseif (\array_key_exists('TimeInTransit', $data)) {
            $object->timeInTransit = null;
            unset($data['TimeInTransit']);
        }
        if (\array_key_exists('ScheduledDeliveryDate', $data)) {
            $object->scheduledDeliveryDate = $data['ScheduledDeliveryDate'];
            unset($data['ScheduledDeliveryDate']);
        }
        if (\array_key_exists('RoarRatedIndicator', $data)) {
            $object->roarRatedIndicator = $data['RoarRatedIndicator'];
            unset($data['RoarRatedIndicator']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $values = [];
            foreach ($data->disclaimer as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['Disclaimer'] = $values;
        }
        $normalized_1 = $data->service === null ? null : $this->normalizer->normalize($data->service, 'json', $context);
        $dataArray['Service'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('rateChart', get_object_vars($data)) && null !== ($data->rateChart ?? null)) {
            $dataArray['RateChart'] = $data->rateChart;
        }
        if (array_key_exists('ratedShipmentAlert', get_object_vars($data)) && null !== ($data->ratedShipmentAlert ?? null)) {
            $values_1 = [];
            foreach ($data->ratedShipmentAlert as $value_1) {
                $normalized_2 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['RatedShipmentAlert'] = $values_1;
        }
        if (array_key_exists('billableWeightCalculationMethod', get_object_vars($data)) && null !== ($data->billableWeightCalculationMethod ?? null)) {
            $dataArray['BillableWeightCalculationMethod'] = $data->billableWeightCalculationMethod;
        }
        if (array_key_exists('ratingMethod', get_object_vars($data)) && null !== ($data->ratingMethod ?? null)) {
            $dataArray['RatingMethod'] = $data->ratingMethod;
        }
        $normalized_3 = $data->billingWeight === null ? null : $this->normalizer->normalize($data->billingWeight, 'json', $context);
        $dataArray['BillingWeight'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        $normalized_4 = $data->transportationCharges === null ? null : $this->normalizer->normalize($data->transportationCharges, 'json', $context);
        $dataArray['TransportationCharges'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (array_key_exists('baseServiceCharge', get_object_vars($data)) && null !== ($data->baseServiceCharge ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->baseServiceCharge, 'json', $context);
            $dataArray['BaseServiceCharge'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('itemizedCharges', get_object_vars($data)) && null !== ($data->itemizedCharges ?? null)) {
            $values_2 = [];
            foreach ($data->itemizedCharges as $value_2) {
                $normalized_6 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
            }
            $dataArray['ItemizedCharges'] = $values_2;
        }
        if (array_key_exists('fRSShipmentData', get_object_vars($data)) && null !== ($data->fRSShipmentData ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->fRSShipmentData, 'json', $context);
            $dataArray['FRSShipmentData'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        $normalized_8 = $data->serviceOptionsCharges === null ? null : $this->normalizer->normalize($data->serviceOptionsCharges, 'json', $context);
        $dataArray['ServiceOptionsCharges'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        if (array_key_exists('taxCharges', get_object_vars($data)) && null !== ($data->taxCharges ?? null)) {
            $values_3 = [];
            foreach ($data->taxCharges as $value_3) {
                $normalized_9 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values_3[] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['TaxCharges'] = $values_3;
        }
        $normalized_10 = $data->totalCharges === null ? null : $this->normalizer->normalize($data->totalCharges, 'json', $context);
        $dataArray['TotalCharges'] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
        if (array_key_exists('totalChargesWithTaxes', get_object_vars($data)) && null !== ($data->totalChargesWithTaxes ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->totalChargesWithTaxes, 'json', $context);
            $dataArray['TotalChargesWithTaxes'] = \is_iterable($normalized_11) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('negotiatedRateCharges', get_object_vars($data)) && null !== ($data->negotiatedRateCharges ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->negotiatedRateCharges, 'json', $context);
            $dataArray['NegotiatedRateCharges'] = \is_iterable($normalized_12) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        $values_4 = null;
        if (null !== $data->ratedPackage) {
            $values_4 = [];
            foreach ($data->ratedPackage as $value_4) {
                $normalized_13 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_4[] = \is_iterable($normalized_13) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_13) : $normalized_13;
            }
        }
        $dataArray['RatedPackage'] = $values_4;
        if (array_key_exists('timeInTransit', get_object_vars($data)) && null !== ($data->timeInTransit ?? null)) {
            $normalized_14 = $this->normalizer->normalize($data->timeInTransit, 'json', $context);
            $dataArray['TimeInTransit'] = \is_iterable($normalized_14) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_14) : $normalized_14;
        }
        if (array_key_exists('scheduledDeliveryDate', get_object_vars($data)) && null !== ($data->scheduledDeliveryDate ?? null)) {
            $dataArray['ScheduledDeliveryDate'] = $data->scheduledDeliveryDate;
        }
        if (array_key_exists('roarRatedIndicator', get_object_vars($data)) && null !== ($data->roarRatedIndicator ?? null)) {
            $dataArray['RoarRatedIndicator'] = $data->roarRatedIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\RateResponseRatedShipment::class => false];
    }
}