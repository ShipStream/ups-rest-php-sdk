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
class FreightShipResponseShipmentResultsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightShipResponseShipmentResults::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightShipResponseShipmentResults::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightShipResponseShipmentResults();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PickupRequestConfirmationNumber', $data)) {
            $object->pickupRequestConfirmationNumber = $data['PickupRequestConfirmationNumber'];
            unset($data['PickupRequestConfirmationNumber']);
        }
        if (\array_key_exists('DeliveryDate', $data)) {
            $object->deliveryDate = $data['DeliveryDate'];
            unset($data['DeliveryDate']);
        }
        if (\array_key_exists('ShipmentNumber', $data)) {
            $object->shipmentNumber = $data['ShipmentNumber'];
            unset($data['ShipmentNumber']);
        }
        if (\array_key_exists('BOLID', $data)) {
            $object->bOLID = $data['BOLID'];
            unset($data['BOLID']);
        }
        if (\array_key_exists('GuaranteedIndicator', $data)) {
            $object->guaranteedIndicator = $data['GuaranteedIndicator'];
            unset($data['GuaranteedIndicator']);
        }
        if (\array_key_exists('MinimumChargeAppliedIndicator', $data)) {
            $object->minimumChargeAppliedIndicator = $data['MinimumChargeAppliedIndicator'];
            unset($data['MinimumChargeAppliedIndicator']);
        }
        if (\array_key_exists('Rate', $data)) {
            $values = [];
            foreach ($data['Rate'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ShipmentResultsRate::class, 'json', $context);
            }
            $object->rate = $values;
            unset($data['Rate']);
        }
        if (\array_key_exists('FreightDensityRate', $data)) {
            $object->freightDensityRate = $this->denormalizer->denormalize($data['FreightDensityRate'], \ShipStream\Ups\Api\Model\ShipmentResultsFreightDensityRate::class, 'json', $context);
            unset($data['FreightDensityRate']);
        }
        if (\array_key_exists('TotalShipmentCharge', $data)) {
            $object->totalShipmentCharge = $this->denormalizer->denormalize($data['TotalShipmentCharge'], \ShipStream\Ups\Api\Model\ShipmentResultsTotalShipmentCharge::class, 'json', $context);
            unset($data['TotalShipmentCharge']);
        }
        if (\array_key_exists('BillableShipmentWeight', $data)) {
            $object->billableShipmentWeight = $this->denormalizer->denormalize($data['BillableShipmentWeight'], \ShipStream\Ups\Api\Model\ShipmentResultsBillableShipmentWeight::class, 'json', $context);
            unset($data['BillableShipmentWeight']);
        }
        if (\array_key_exists('Service', $data)) {
            $object->service = $this->denormalizer->denormalize($data['Service'], \ShipStream\Ups\Api\Model\ShipmentResultsService::class, 'json', $context);
            unset($data['Service']);
        }
        if (\array_key_exists('Documents', $data)) {
            $object->documents = $this->denormalizer->denormalize($data['Documents'], \ShipStream\Ups\Api\Model\ShipmentResultsDocuments::class, 'json', $context);
            unset($data['Documents']);
        }
        if (\array_key_exists('TimeInTransit', $data)) {
            $object->timeInTransit = $this->denormalizer->denormalize($data['TimeInTransit'], \ShipStream\Ups\Api\Model\ShipmentResultsTimeInTransit::class, 'json', $context);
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
        if (array_key_exists('pickupRequestConfirmationNumber', get_object_vars($data)) && null !== ($data->pickupRequestConfirmationNumber ?? null)) {
            $dataArray['PickupRequestConfirmationNumber'] = $data->pickupRequestConfirmationNumber;
        }
        if (array_key_exists('deliveryDate', get_object_vars($data)) && null !== ($data->deliveryDate ?? null)) {
            $dataArray['DeliveryDate'] = $data->deliveryDate;
        }
        if (array_key_exists('shipmentNumber', get_object_vars($data)) && null !== ($data->shipmentNumber ?? null)) {
            $dataArray['ShipmentNumber'] = $data->shipmentNumber;
        }
        if (array_key_exists('bOLID', get_object_vars($data)) && null !== ($data->bOLID ?? null)) {
            $dataArray['BOLID'] = $data->bOLID;
        }
        if (array_key_exists('guaranteedIndicator', get_object_vars($data)) && null !== ($data->guaranteedIndicator ?? null)) {
            $dataArray['GuaranteedIndicator'] = $data->guaranteedIndicator;
        }
        if (array_key_exists('minimumChargeAppliedIndicator', get_object_vars($data)) && null !== ($data->minimumChargeAppliedIndicator ?? null)) {
            $dataArray['MinimumChargeAppliedIndicator'] = $data->minimumChargeAppliedIndicator;
        }
        if (array_key_exists('rate', get_object_vars($data)) && null !== ($data->rate ?? null)) {
            $values = [];
            foreach ($data->rate as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['Rate'] = $values;
        }
        if (array_key_exists('freightDensityRate', get_object_vars($data)) && null !== ($data->freightDensityRate ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->freightDensityRate, 'json', $context);
            $dataArray['FreightDensityRate'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('totalShipmentCharge', get_object_vars($data)) && null !== ($data->totalShipmentCharge ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->totalShipmentCharge, 'json', $context);
            $dataArray['TotalShipmentCharge'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('billableShipmentWeight', get_object_vars($data)) && null !== ($data->billableShipmentWeight ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->billableShipmentWeight, 'json', $context);
            $dataArray['BillableShipmentWeight'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('service', get_object_vars($data)) && null !== ($data->service ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->service, 'json', $context);
            $dataArray['Service'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('documents', get_object_vars($data)) && null !== ($data->documents ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->documents, 'json', $context);
            $dataArray['Documents'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('timeInTransit', get_object_vars($data)) && null !== ($data->timeInTransit ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->timeInTransit, 'json', $context);
            $dataArray['TimeInTransit'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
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
        return [\ShipStream\Ups\Api\Model\FreightShipResponseShipmentResults::class => false];
    }
}