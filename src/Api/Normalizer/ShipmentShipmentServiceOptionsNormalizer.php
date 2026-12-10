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
class ShipmentShipmentServiceOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentShipmentServiceOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentShipmentServiceOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentShipmentServiceOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('SaturdayDeliveryIndicator', $data)) {
            $object->saturdayDeliveryIndicator = $data['SaturdayDeliveryIndicator'];
            unset($data['SaturdayDeliveryIndicator']);
        }
        if (\array_key_exists('SaturdayPickupIndicator', $data)) {
            $object->saturdayPickupIndicator = $data['SaturdayPickupIndicator'];
            unset($data['SaturdayPickupIndicator']);
        }
        if (\array_key_exists('COD', $data)) {
            $object->cOD = $this->denormalizer->denormalize($data['COD'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsCOD::class, 'json', $context);
            unset($data['COD']);
        }
        if (\array_key_exists('AccessPointCOD', $data)) {
            $object->accessPointCOD = $this->denormalizer->denormalize($data['AccessPointCOD'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsAccessPointCOD::class, 'json', $context);
            unset($data['AccessPointCOD']);
        }
        if (\array_key_exists('DeliverToAddresseeOnlyIndicator', $data)) {
            $object->deliverToAddresseeOnlyIndicator = $data['DeliverToAddresseeOnlyIndicator'];
            unset($data['DeliverToAddresseeOnlyIndicator']);
        }
        if (\array_key_exists('DirectDeliveryOnlyIndicator', $data)) {
            $object->directDeliveryOnlyIndicator = $data['DirectDeliveryOnlyIndicator'];
            unset($data['DirectDeliveryOnlyIndicator']);
        }
        if (\array_key_exists('Notification', $data)) {
            $values = [];
            foreach ($data['Notification'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ShipmentServiceOptionsNotification::class, 'json', $context);
            }
            $object->notification = $values;
            unset($data['Notification']);
        }
        if (\array_key_exists('LabelDelivery', $data)) {
            $object->labelDelivery = $this->denormalizer->denormalize($data['LabelDelivery'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsLabelDelivery::class, 'json', $context);
            unset($data['LabelDelivery']);
        }
        if (\array_key_exists('InternationalForms', $data)) {
            $object->internationalForms = $this->denormalizer->denormalize($data['InternationalForms'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsInternationalForms::class, 'json', $context);
            unset($data['InternationalForms']);
        }
        if (\array_key_exists('DeliveryConfirmation', $data)) {
            $object->deliveryConfirmation = $this->denormalizer->denormalize($data['DeliveryConfirmation'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDeliveryConfirmation::class, 'json', $context);
            unset($data['DeliveryConfirmation']);
        }
        if (\array_key_exists('ReturnOfDocumentIndicator', $data)) {
            $object->returnOfDocumentIndicator = $data['ReturnOfDocumentIndicator'];
            unset($data['ReturnOfDocumentIndicator']);
        }
        if (\array_key_exists('ImportControlIndicator', $data)) {
            $object->importControlIndicator = $data['ImportControlIndicator'];
            unset($data['ImportControlIndicator']);
        }
        if (\array_key_exists('LabelMethod', $data)) {
            $object->labelMethod = $this->denormalizer->denormalize($data['LabelMethod'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsLabelMethod::class, 'json', $context);
            unset($data['LabelMethod']);
        }
        if (\array_key_exists('CommercialInvoiceRemovalIndicator', $data)) {
            $object->commercialInvoiceRemovalIndicator = $data['CommercialInvoiceRemovalIndicator'];
            unset($data['CommercialInvoiceRemovalIndicator']);
        }
        if (\array_key_exists('UPScarbonneutralIndicator', $data)) {
            $object->uPScarbonneutralIndicator = $data['UPScarbonneutralIndicator'];
            unset($data['UPScarbonneutralIndicator']);
        }
        if (\array_key_exists('PreAlertNotification', $data)) {
            $values_1 = [];
            foreach ($data['PreAlertNotification'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ShipmentServiceOptionsPreAlertNotification::class, 'json', $context);
            }
            $object->preAlertNotification = $values_1;
            unset($data['PreAlertNotification']);
        }
        if (\array_key_exists('ExchangeForwardIndicator', $data)) {
            $object->exchangeForwardIndicator = $data['ExchangeForwardIndicator'];
            unset($data['ExchangeForwardIndicator']);
        }
        if (\array_key_exists('HoldForPickupIndicator', $data)) {
            $object->holdForPickupIndicator = $data['HoldForPickupIndicator'];
            unset($data['HoldForPickupIndicator']);
        }
        if (\array_key_exists('DropoffAtUPSFacilityIndicator', $data)) {
            $object->dropoffAtUPSFacilityIndicator = $data['DropoffAtUPSFacilityIndicator'];
            unset($data['DropoffAtUPSFacilityIndicator']);
        }
        if (\array_key_exists('LiftGateForPickUpIndicator', $data)) {
            $object->liftGateForPickUpIndicator = $data['LiftGateForPickUpIndicator'];
            unset($data['LiftGateForPickUpIndicator']);
        }
        if (\array_key_exists('LiftGateForDeliveryIndicator', $data)) {
            $object->liftGateForDeliveryIndicator = $data['LiftGateForDeliveryIndicator'];
            unset($data['LiftGateForDeliveryIndicator']);
        }
        if (\array_key_exists('SDLShipmentIndicator', $data)) {
            $object->sDLShipmentIndicator = $data['SDLShipmentIndicator'];
            unset($data['SDLShipmentIndicator']);
        }
        if (\array_key_exists('EPRAReleaseCode', $data)) {
            $object->ePRAReleaseCode = $data['EPRAReleaseCode'];
            unset($data['EPRAReleaseCode']);
        }
        if (\array_key_exists('RestrictedArticles', $data)) {
            $object->restrictedArticles = $this->denormalizer->denormalize($data['RestrictedArticles'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsRestrictedArticles::class, 'json', $context);
            unset($data['RestrictedArticles']);
        }
        if (\array_key_exists('InsideDelivery', $data)) {
            $object->insideDelivery = $data['InsideDelivery'];
            unset($data['InsideDelivery']);
        }
        if (\array_key_exists('ItemDisposal', $data)) {
            $object->itemDisposal = $data['ItemDisposal'];
            unset($data['ItemDisposal']);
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
        if (array_key_exists('saturdayDeliveryIndicator', get_object_vars($data)) && null !== ($data->saturdayDeliveryIndicator ?? null)) {
            $dataArray['SaturdayDeliveryIndicator'] = $data->saturdayDeliveryIndicator;
        }
        if (array_key_exists('saturdayPickupIndicator', get_object_vars($data)) && null !== ($data->saturdayPickupIndicator ?? null)) {
            $dataArray['SaturdayPickupIndicator'] = $data->saturdayPickupIndicator;
        }
        if (array_key_exists('cOD', get_object_vars($data)) && null !== ($data->cOD ?? null)) {
            $normalized = $this->normalizer->normalize($data->cOD, 'json', $context);
            $dataArray['COD'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('accessPointCOD', get_object_vars($data)) && null !== ($data->accessPointCOD ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->accessPointCOD, 'json', $context);
            $dataArray['AccessPointCOD'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('deliverToAddresseeOnlyIndicator', get_object_vars($data)) && null !== ($data->deliverToAddresseeOnlyIndicator ?? null)) {
            $dataArray['DeliverToAddresseeOnlyIndicator'] = $data->deliverToAddresseeOnlyIndicator;
        }
        if (array_key_exists('directDeliveryOnlyIndicator', get_object_vars($data)) && null !== ($data->directDeliveryOnlyIndicator ?? null)) {
            $dataArray['DirectDeliveryOnlyIndicator'] = $data->directDeliveryOnlyIndicator;
        }
        if (array_key_exists('notification', get_object_vars($data)) && null !== ($data->notification ?? null)) {
            $values = [];
            foreach ($data->notification as $value) {
                $normalized_2 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['Notification'] = $values;
        }
        if (array_key_exists('labelDelivery', get_object_vars($data)) && null !== ($data->labelDelivery ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->labelDelivery, 'json', $context);
            $dataArray['LabelDelivery'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('internationalForms', get_object_vars($data)) && null !== ($data->internationalForms ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->internationalForms, 'json', $context);
            $dataArray['InternationalForms'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('deliveryConfirmation', get_object_vars($data)) && null !== ($data->deliveryConfirmation ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->deliveryConfirmation, 'json', $context);
            $dataArray['DeliveryConfirmation'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('returnOfDocumentIndicator', get_object_vars($data)) && null !== ($data->returnOfDocumentIndicator ?? null)) {
            $dataArray['ReturnOfDocumentIndicator'] = $data->returnOfDocumentIndicator;
        }
        if (array_key_exists('importControlIndicator', get_object_vars($data)) && null !== ($data->importControlIndicator ?? null)) {
            $dataArray['ImportControlIndicator'] = $data->importControlIndicator;
        }
        if (array_key_exists('labelMethod', get_object_vars($data)) && null !== ($data->labelMethod ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->labelMethod, 'json', $context);
            $dataArray['LabelMethod'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('commercialInvoiceRemovalIndicator', get_object_vars($data)) && null !== ($data->commercialInvoiceRemovalIndicator ?? null)) {
            $dataArray['CommercialInvoiceRemovalIndicator'] = $data->commercialInvoiceRemovalIndicator;
        }
        if (array_key_exists('uPScarbonneutralIndicator', get_object_vars($data)) && null !== ($data->uPScarbonneutralIndicator ?? null)) {
            $dataArray['UPScarbonneutralIndicator'] = $data->uPScarbonneutralIndicator;
        }
        if (array_key_exists('preAlertNotification', get_object_vars($data)) && null !== ($data->preAlertNotification ?? null)) {
            $values_1 = [];
            foreach ($data->preAlertNotification as $value_1) {
                $normalized_7 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
            }
            $dataArray['PreAlertNotification'] = $values_1;
        }
        if (array_key_exists('exchangeForwardIndicator', get_object_vars($data)) && null !== ($data->exchangeForwardIndicator ?? null)) {
            $dataArray['ExchangeForwardIndicator'] = $data->exchangeForwardIndicator;
        }
        if (array_key_exists('holdForPickupIndicator', get_object_vars($data)) && null !== ($data->holdForPickupIndicator ?? null)) {
            $dataArray['HoldForPickupIndicator'] = $data->holdForPickupIndicator;
        }
        if (array_key_exists('dropoffAtUPSFacilityIndicator', get_object_vars($data)) && null !== ($data->dropoffAtUPSFacilityIndicator ?? null)) {
            $dataArray['DropoffAtUPSFacilityIndicator'] = $data->dropoffAtUPSFacilityIndicator;
        }
        if (array_key_exists('liftGateForPickUpIndicator', get_object_vars($data)) && null !== ($data->liftGateForPickUpIndicator ?? null)) {
            $dataArray['LiftGateForPickUpIndicator'] = $data->liftGateForPickUpIndicator;
        }
        if (array_key_exists('liftGateForDeliveryIndicator', get_object_vars($data)) && null !== ($data->liftGateForDeliveryIndicator ?? null)) {
            $dataArray['LiftGateForDeliveryIndicator'] = $data->liftGateForDeliveryIndicator;
        }
        if (array_key_exists('sDLShipmentIndicator', get_object_vars($data)) && null !== ($data->sDLShipmentIndicator ?? null)) {
            $dataArray['SDLShipmentIndicator'] = $data->sDLShipmentIndicator;
        }
        if (array_key_exists('ePRAReleaseCode', get_object_vars($data)) && null !== ($data->ePRAReleaseCode ?? null)) {
            $dataArray['EPRAReleaseCode'] = $data->ePRAReleaseCode;
        }
        if (array_key_exists('restrictedArticles', get_object_vars($data)) && null !== ($data->restrictedArticles ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->restrictedArticles, 'json', $context);
            $dataArray['RestrictedArticles'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('insideDelivery', get_object_vars($data)) && null !== ($data->insideDelivery ?? null)) {
            $dataArray['InsideDelivery'] = $data->insideDelivery;
        }
        if (array_key_exists('itemDisposal', get_object_vars($data)) && null !== ($data->itemDisposal ?? null)) {
            $dataArray['ItemDisposal'] = $data->itemDisposal;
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
        return [\ShipStream\Ups\Api\Model\ShipmentShipmentServiceOptions::class => false];
    }
}