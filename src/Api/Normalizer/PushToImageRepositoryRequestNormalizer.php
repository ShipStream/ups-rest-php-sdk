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
class PushToImageRepositoryRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PushToImageRepositoryRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PushToImageRepositoryRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PushToImageRepositoryRequest();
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
            $object->request = $this->denormalizer->denormalize($data['Request'], \ShipStream\Ups\Api\Model\PushToImageRepositoryRequestRequest::class, 'json', $context);
            unset($data['Request']);
        }
        if (\array_key_exists('ShipperNumber', $data)) {
            $object->shipperNumber = $data['ShipperNumber'];
            unset($data['ShipperNumber']);
        }
        if (\array_key_exists('FormsHistoryDocumentID', $data)) {
            $object->formsHistoryDocumentID = $this->denormalizer->denormalize($data['FormsHistoryDocumentID'], \ShipStream\Ups\Api\Model\PushToImageRepositoryRequestFormsHistoryDocumentID::class, 'json', $context);
            unset($data['FormsHistoryDocumentID']);
        }
        if (\array_key_exists('FormsGroupID', $data)) {
            $object->formsGroupID = $data['FormsGroupID'];
            unset($data['FormsGroupID']);
        }
        if (\array_key_exists('ShipmentIdentifier', $data)) {
            $object->shipmentIdentifier = $data['ShipmentIdentifier'];
            unset($data['ShipmentIdentifier']);
        }
        if (\array_key_exists('ShipmentDateAndTime', $data)) {
            $object->shipmentDateAndTime = $data['ShipmentDateAndTime'];
            unset($data['ShipmentDateAndTime']);
        }
        if (\array_key_exists('ShipmentType', $data)) {
            $object->shipmentType = $data['ShipmentType'];
            unset($data['ShipmentType']);
        }
        if (\array_key_exists('PRQConfirmationNumber', $data)) {
            $object->pRQConfirmationNumber = $data['PRQConfirmationNumber'];
            unset($data['PRQConfirmationNumber']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $values = [];
            foreach ($data['TrackingNumber'] as $value) {
                $values[] = $value;
            }
            $object->trackingNumber = $values;
            unset($data['TrackingNumber']);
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
        $dataArray['ShipperNumber'] = $data->shipperNumber;
        $normalized_1 = $data->formsHistoryDocumentID === null ? null : $this->normalizer->normalize($data->formsHistoryDocumentID, 'json', $context);
        $dataArray['FormsHistoryDocumentID'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('formsGroupID', get_object_vars($data)) && null !== ($data->formsGroupID ?? null)) {
            $dataArray['FormsGroupID'] = $data->formsGroupID;
        }
        $dataArray['ShipmentIdentifier'] = $data->shipmentIdentifier;
        if (array_key_exists('shipmentDateAndTime', get_object_vars($data)) && null !== ($data->shipmentDateAndTime ?? null)) {
            $dataArray['ShipmentDateAndTime'] = $data->shipmentDateAndTime;
        }
        $dataArray['ShipmentType'] = $data->shipmentType;
        if (array_key_exists('pRQConfirmationNumber', get_object_vars($data)) && null !== ($data->pRQConfirmationNumber ?? null)) {
            $dataArray['PRQConfirmationNumber'] = $data->pRQConfirmationNumber;
        }
        if (array_key_exists('trackingNumber', get_object_vars($data)) && null !== ($data->trackingNumber ?? null)) {
            $values = [];
            foreach ($data->trackingNumber as $value) {
                $values[] = $value;
            }
            $dataArray['TrackingNumber'] = $values;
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
        return [\ShipStream\Ups\Api\Model\PushToImageRepositoryRequest::class => false];
    }
}