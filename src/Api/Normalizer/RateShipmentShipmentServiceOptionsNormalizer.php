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
class RateShipmentShipmentServiceOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateShipmentShipmentServiceOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateShipmentShipmentServiceOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateShipmentShipmentServiceOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('SaturdayPickupIndicator', $data)) {
            $object->saturdayPickupIndicator = $data['SaturdayPickupIndicator'];
            unset($data['SaturdayPickupIndicator']);
        }
        if (\array_key_exists('SaturdayDeliveryIndicator', $data)) {
            $object->saturdayDeliveryIndicator = $data['SaturdayDeliveryIndicator'];
            unset($data['SaturdayDeliveryIndicator']);
        }
        if (\array_key_exists('SundayDeliveryIndicator', $data)) {
            $object->sundayDeliveryIndicator = $data['SundayDeliveryIndicator'];
            unset($data['SundayDeliveryIndicator']);
        }
        if (\array_key_exists('AvailableServicesOption', $data)) {
            $object->availableServicesOption = $data['AvailableServicesOption'];
            unset($data['AvailableServicesOption']);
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
        if (\array_key_exists('COD', $data)) {
            $object->cOD = $this->denormalizer->denormalize($data['COD'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsCOD::class, 'json', $context);
            unset($data['COD']);
        }
        if (\array_key_exists('DeliveryConfirmation', $data)) {
            $object->deliveryConfirmation = $this->denormalizer->denormalize($data['DeliveryConfirmation'], \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsDeliveryConfirmation::class, 'json', $context);
            unset($data['DeliveryConfirmation']);
        }
        if (\array_key_exists('ReturnOfDocumentIndicator', $data)) {
            $object->returnOfDocumentIndicator = $data['ReturnOfDocumentIndicator'];
            unset($data['ReturnOfDocumentIndicator']);
        }
        if (\array_key_exists('UPScarbonneutralIndicator', $data)) {
            $object->uPScarbonneutralIndicator = $data['UPScarbonneutralIndicator'];
            unset($data['UPScarbonneutralIndicator']);
        }
        if (\array_key_exists('CertificateOfOriginIndicator', $data)) {
            $object->certificateOfOriginIndicator = $data['CertificateOfOriginIndicator'];
            unset($data['CertificateOfOriginIndicator']);
        }
        if (\array_key_exists('PickupOptions', $data)) {
            $object->pickupOptions = $this->denormalizer->denormalize($data['PickupOptions'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsPickupOptions::class, 'json', $context);
            unset($data['PickupOptions']);
        }
        if (\array_key_exists('DeliveryOptions', $data)) {
            $object->deliveryOptions = $this->denormalizer->denormalize($data['DeliveryOptions'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDeliveryOptions::class, 'json', $context);
            unset($data['DeliveryOptions']);
        }
        if (\array_key_exists('RestrictedArticles', $data)) {
            $object->restrictedArticles = $this->denormalizer->denormalize($data['RestrictedArticles'], \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsRestrictedArticles::class, 'json', $context);
            unset($data['RestrictedArticles']);
        }
        if (\array_key_exists('ShipperExportDeclarationIndicator', $data)) {
            $object->shipperExportDeclarationIndicator = $data['ShipperExportDeclarationIndicator'];
            unset($data['ShipperExportDeclarationIndicator']);
        }
        if (\array_key_exists('CommercialInvoiceRemovalIndicator', $data)) {
            $object->commercialInvoiceRemovalIndicator = $data['CommercialInvoiceRemovalIndicator'];
            unset($data['CommercialInvoiceRemovalIndicator']);
        }
        if (\array_key_exists('ImportControl', $data)) {
            $object->importControl = $this->denormalizer->denormalize($data['ImportControl'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsImportControl::class, 'json', $context);
            unset($data['ImportControl']);
        }
        if (\array_key_exists('ReturnService', $data)) {
            $object->returnService = $this->denormalizer->denormalize($data['ReturnService'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsReturnService::class, 'json', $context);
            unset($data['ReturnService']);
        }
        if (\array_key_exists('SDLShipmentIndicator', $data)) {
            $object->sDLShipmentIndicator = $data['SDLShipmentIndicator'];
            unset($data['SDLShipmentIndicator']);
        }
        if (\array_key_exists('EPRAIndicator', $data)) {
            $object->ePRAIndicator = $data['EPRAIndicator'];
            unset($data['EPRAIndicator']);
        }
        if (\array_key_exists('InsideDelivery', $data)) {
            $object->insideDelivery = $data['InsideDelivery'];
            unset($data['InsideDelivery']);
        }
        if (\array_key_exists('ItemDisposalIndicator', $data)) {
            $object->itemDisposalIndicator = $data['ItemDisposalIndicator'];
            unset($data['ItemDisposalIndicator']);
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
        if (array_key_exists('saturdayPickupIndicator', get_object_vars($data)) && null !== ($data->saturdayPickupIndicator ?? null)) {
            $dataArray['SaturdayPickupIndicator'] = $data->saturdayPickupIndicator;
        }
        if (array_key_exists('saturdayDeliveryIndicator', get_object_vars($data)) && null !== ($data->saturdayDeliveryIndicator ?? null)) {
            $dataArray['SaturdayDeliveryIndicator'] = $data->saturdayDeliveryIndicator;
        }
        if (array_key_exists('sundayDeliveryIndicator', get_object_vars($data)) && null !== ($data->sundayDeliveryIndicator ?? null)) {
            $dataArray['SundayDeliveryIndicator'] = $data->sundayDeliveryIndicator;
        }
        if (array_key_exists('availableServicesOption', get_object_vars($data)) && null !== ($data->availableServicesOption ?? null)) {
            $dataArray['AvailableServicesOption'] = $data->availableServicesOption;
        }
        if (array_key_exists('accessPointCOD', get_object_vars($data)) && null !== ($data->accessPointCOD ?? null)) {
            $normalized = $this->normalizer->normalize($data->accessPointCOD, 'json', $context);
            $dataArray['AccessPointCOD'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('deliverToAddresseeOnlyIndicator', get_object_vars($data)) && null !== ($data->deliverToAddresseeOnlyIndicator ?? null)) {
            $dataArray['DeliverToAddresseeOnlyIndicator'] = $data->deliverToAddresseeOnlyIndicator;
        }
        if (array_key_exists('directDeliveryOnlyIndicator', get_object_vars($data)) && null !== ($data->directDeliveryOnlyIndicator ?? null)) {
            $dataArray['DirectDeliveryOnlyIndicator'] = $data->directDeliveryOnlyIndicator;
        }
        if (array_key_exists('cOD', get_object_vars($data)) && null !== ($data->cOD ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->cOD, 'json', $context);
            $dataArray['COD'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('deliveryConfirmation', get_object_vars($data)) && null !== ($data->deliveryConfirmation ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->deliveryConfirmation, 'json', $context);
            $dataArray['DeliveryConfirmation'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('returnOfDocumentIndicator', get_object_vars($data)) && null !== ($data->returnOfDocumentIndicator ?? null)) {
            $dataArray['ReturnOfDocumentIndicator'] = $data->returnOfDocumentIndicator;
        }
        if (array_key_exists('uPScarbonneutralIndicator', get_object_vars($data)) && null !== ($data->uPScarbonneutralIndicator ?? null)) {
            $dataArray['UPScarbonneutralIndicator'] = $data->uPScarbonneutralIndicator;
        }
        if (array_key_exists('certificateOfOriginIndicator', get_object_vars($data)) && null !== ($data->certificateOfOriginIndicator ?? null)) {
            $dataArray['CertificateOfOriginIndicator'] = $data->certificateOfOriginIndicator;
        }
        if (array_key_exists('pickupOptions', get_object_vars($data)) && null !== ($data->pickupOptions ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->pickupOptions, 'json', $context);
            $dataArray['PickupOptions'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('deliveryOptions', get_object_vars($data)) && null !== ($data->deliveryOptions ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->deliveryOptions, 'json', $context);
            $dataArray['DeliveryOptions'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('restrictedArticles', get_object_vars($data)) && null !== ($data->restrictedArticles ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->restrictedArticles, 'json', $context);
            $dataArray['RestrictedArticles'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('shipperExportDeclarationIndicator', get_object_vars($data)) && null !== ($data->shipperExportDeclarationIndicator ?? null)) {
            $dataArray['ShipperExportDeclarationIndicator'] = $data->shipperExportDeclarationIndicator;
        }
        if (array_key_exists('commercialInvoiceRemovalIndicator', get_object_vars($data)) && null !== ($data->commercialInvoiceRemovalIndicator ?? null)) {
            $dataArray['CommercialInvoiceRemovalIndicator'] = $data->commercialInvoiceRemovalIndicator;
        }
        if (array_key_exists('importControl', get_object_vars($data)) && null !== ($data->importControl ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->importControl, 'json', $context);
            $dataArray['ImportControl'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('returnService', get_object_vars($data)) && null !== ($data->returnService ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->returnService, 'json', $context);
            $dataArray['ReturnService'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('sDLShipmentIndicator', get_object_vars($data)) && null !== ($data->sDLShipmentIndicator ?? null)) {
            $dataArray['SDLShipmentIndicator'] = $data->sDLShipmentIndicator;
        }
        if (array_key_exists('ePRAIndicator', get_object_vars($data)) && null !== ($data->ePRAIndicator ?? null)) {
            $dataArray['EPRAIndicator'] = $data->ePRAIndicator;
        }
        if (array_key_exists('insideDelivery', get_object_vars($data)) && null !== ($data->insideDelivery ?? null)) {
            $dataArray['InsideDelivery'] = $data->insideDelivery;
        }
        if (array_key_exists('itemDisposalIndicator', get_object_vars($data)) && null !== ($data->itemDisposalIndicator ?? null)) {
            $dataArray['ItemDisposalIndicator'] = $data->itemDisposalIndicator;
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
        return [\ShipStream\Ups\Api\Model\RateShipmentShipmentServiceOptions::class => false];
    }
}