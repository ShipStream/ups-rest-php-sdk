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
class FreightPickupRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightPickupRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightPickupRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightPickupRequest();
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
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\FreightPickupRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('PickupRequestConfirmationNumber', $data)) {
            $object->pickupRequestConfirmationNumber = $data['PickupRequestConfirmationNumber'];
            unset($data['PickupRequestConfirmationNumber']);
        }
        if (\array_key_exists('DestinationPostalCode', $data)) {
            $object->destinationPostalCode = $data['DestinationPostalCode'];
            unset($data['DestinationPostalCode']);
        }
        if (\array_key_exists('DestinationCountryCode', $data)) {
            $object->destinationCountryCode = $data['DestinationCountryCode'];
            unset($data['DestinationCountryCode']);
        }
        if (\array_key_exists('Requester', $data)) {
            $object->requester = $this->denormalizer->denormalize($data['Requester'], \ShipStream\Ups\Api\Model\FreightPickupRequestRequester::class, 'json', $context);
            unset($data['Requester']);
        }
        if (\array_key_exists('ShipFrom', $data)) {
            $object->shipFrom = $this->denormalizer->denormalize($data['ShipFrom'], \ShipStream\Ups\Api\Model\FreightPickupRequestShipFrom::class, 'json', $context);
            unset($data['ShipFrom']);
        }
        if (\array_key_exists('ShipTo', $data)) {
            $object->shipTo = $this->denormalizer->denormalize($data['ShipTo'], \ShipStream\Ups\Api\Model\FreightPickupRequestShipTo::class, 'json', $context);
            unset($data['ShipTo']);
        }
        if (\array_key_exists('PickupDate', $data)) {
            $object->pickupDate = $data['PickupDate'];
            unset($data['PickupDate']);
        }
        if (\array_key_exists('EarliestTimeReady', $data)) {
            $object->earliestTimeReady = $data['EarliestTimeReady'];
            unset($data['EarliestTimeReady']);
        }
        if (\array_key_exists('LatestTimeReady', $data)) {
            $object->latestTimeReady = $data['LatestTimeReady'];
            unset($data['LatestTimeReady']);
        }
        if (\array_key_exists('ShipmentServiceOptions', $data)) {
            $object->shipmentServiceOptions = $this->denormalizer->denormalize($data['ShipmentServiceOptions'], \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentServiceOptions::class, 'json', $context);
            unset($data['ShipmentServiceOptions']);
        }
        if (\array_key_exists('ShipmentDetail', $data)) {
            $values = [];
            foreach ($data['ShipmentDetail'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\FreightPickupRequestShipmentDetail::class, 'json', $context);
            }
            $object->shipmentDetail = $values;
            unset($data['ShipmentDetail']);
        }
        if (\array_key_exists('ExistingShipmentID', $data)) {
            $object->existingShipmentID = $this->denormalizer->denormalize($data['ExistingShipmentID'], \ShipStream\Ups\Api\Model\FreightPickupRequestExistingShipmentID::class, 'json', $context);
            unset($data['ExistingShipmentID']);
        }
        if (\array_key_exists('POM', $data)) {
            $object->pOM = $this->denormalizer->denormalize($data['POM'], \ShipStream\Ups\Api\Model\FreightPickupRequestPOM::class, 'json', $context);
            unset($data['POM']);
        }
        if (\array_key_exists('PickupInstructions', $data)) {
            $object->pickupInstructions = $data['PickupInstructions'];
            unset($data['PickupInstructions']);
        }
        if (\array_key_exists('AdditionalComments', $data)) {
            $object->additionalComments = $data['AdditionalComments'];
            unset($data['AdditionalComments']);
        }
        if (\array_key_exists('HandlingInstructions', $data)) {
            $object->handlingInstructions = $data['HandlingInstructions'];
            unset($data['HandlingInstructions']);
        }
        if (\array_key_exists('SpecialInstructions', $data)) {
            $object->specialInstructions = $data['SpecialInstructions'];
            unset($data['SpecialInstructions']);
        }
        if (\array_key_exists('DeliveryInstructions', $data)) {
            $object->deliveryInstructions = $data['DeliveryInstructions'];
            unset($data['DeliveryInstructions']);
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
        $normalized = $data->request === null ? null : $this->normalizer->normalize($data->request, 'json', $context);
        $dataArray['Request'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('pickupRequestConfirmationNumber', get_object_vars($data)) && null !== ($data->pickupRequestConfirmationNumber ?? null)) {
            $dataArray['PickupRequestConfirmationNumber'] = $data->pickupRequestConfirmationNumber;
        }
        if (array_key_exists('destinationPostalCode', get_object_vars($data)) && null !== ($data->destinationPostalCode ?? null)) {
            $dataArray['DestinationPostalCode'] = $data->destinationPostalCode;
        }
        $dataArray['DestinationCountryCode'] = $data->destinationCountryCode;
        $normalized_1 = $data->requester === null ? null : $this->normalizer->normalize($data->requester, 'json', $context);
        $dataArray['Requester'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $normalized_2 = $data->shipFrom === null ? null : $this->normalizer->normalize($data->shipFrom, 'json', $context);
        $dataArray['ShipFrom'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (array_key_exists('shipTo', get_object_vars($data)) && null !== ($data->shipTo ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->shipTo, 'json', $context);
            $dataArray['ShipTo'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        $dataArray['PickupDate'] = $data->pickupDate;
        $dataArray['EarliestTimeReady'] = $data->earliestTimeReady;
        $dataArray['LatestTimeReady'] = $data->latestTimeReady;
        if (array_key_exists('shipmentServiceOptions', get_object_vars($data)) && null !== ($data->shipmentServiceOptions ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->shipmentServiceOptions, 'json', $context);
            $dataArray['ShipmentServiceOptions'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('shipmentDetail', get_object_vars($data)) && null !== ($data->shipmentDetail ?? null)) {
            $values = [];
            foreach ($data->shipmentDetail as $value) {
                $normalized_5 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['ShipmentDetail'] = $values;
        }
        if (array_key_exists('existingShipmentID', get_object_vars($data)) && null !== ($data->existingShipmentID ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->existingShipmentID, 'json', $context);
            $dataArray['ExistingShipmentID'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('pOM', get_object_vars($data)) && null !== ($data->pOM ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->pOM, 'json', $context);
            $dataArray['POM'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('pickupInstructions', get_object_vars($data)) && null !== ($data->pickupInstructions ?? null)) {
            $dataArray['PickupInstructions'] = $data->pickupInstructions;
        }
        if (array_key_exists('additionalComments', get_object_vars($data)) && null !== ($data->additionalComments ?? null)) {
            $dataArray['AdditionalComments'] = $data->additionalComments;
        }
        if (array_key_exists('handlingInstructions', get_object_vars($data)) && null !== ($data->handlingInstructions ?? null)) {
            $dataArray['HandlingInstructions'] = $data->handlingInstructions;
        }
        if (array_key_exists('specialInstructions', get_object_vars($data)) && null !== ($data->specialInstructions ?? null)) {
            $dataArray['SpecialInstructions'] = $data->specialInstructions;
        }
        if (array_key_exists('deliveryInstructions', get_object_vars($data)) && null !== ($data->deliveryInstructions ?? null)) {
            $dataArray['DeliveryInstructions'] = $data->deliveryInstructions;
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
        return [\ShipStream\Ups\Api\Model\FreightPickupRequest::class => false];
    }
}