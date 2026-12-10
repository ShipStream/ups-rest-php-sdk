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
class PickupPendingStatusResponsePendingStatusNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupPendingStatusResponsePendingStatus::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupPendingStatusResponsePendingStatus::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupPendingStatusResponsePendingStatus();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PickupType', $data)) {
            $object->pickupType = $data['PickupType'];
            unset($data['PickupType']);
        }
        if (\array_key_exists('ServiceDate', $data)) {
            $object->serviceDate = $data['ServiceDate'];
            unset($data['ServiceDate']);
        }
        if (\array_key_exists('PRN', $data)) {
            $object->pRN = $data['PRN'];
            unset($data['PRN']);
        }
        if (\array_key_exists('GWNStatusCode', $data)) {
            $object->gWNStatusCode = $data['GWNStatusCode'];
            unset($data['GWNStatusCode']);
        }
        if (\array_key_exists('OnCallStatusCode', $data)) {
            $object->onCallStatusCode = $data['OnCallStatusCode'];
            unset($data['OnCallStatusCode']);
        }
        if (\array_key_exists('PickupStatusMessage', $data)) {
            $object->pickupStatusMessage = $data['PickupStatusMessage'];
            unset($data['PickupStatusMessage']);
        }
        if (\array_key_exists('BillingCode', $data)) {
            $object->billingCode = $data['BillingCode'];
            unset($data['BillingCode']);
        }
        if (\array_key_exists('ContactName', $data)) {
            $object->contactName = $data['ContactName'];
            unset($data['ContactName']);
        }
        if (\array_key_exists('ReferenceNumber', $data)) {
            $object->referenceNumber = $data['ReferenceNumber'];
            unset($data['ReferenceNumber']);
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
        $dataArray['PickupType'] = $data->pickupType;
        $dataArray['ServiceDate'] = $data->serviceDate;
        $dataArray['PRN'] = $data->pRN;
        if (array_key_exists('gWNStatusCode', get_object_vars($data)) && null !== ($data->gWNStatusCode ?? null)) {
            $dataArray['GWNStatusCode'] = $data->gWNStatusCode;
        }
        if (array_key_exists('onCallStatusCode', get_object_vars($data)) && null !== ($data->onCallStatusCode ?? null)) {
            $dataArray['OnCallStatusCode'] = $data->onCallStatusCode;
        }
        $dataArray['PickupStatusMessage'] = $data->pickupStatusMessage;
        if (array_key_exists('billingCode', get_object_vars($data)) && null !== ($data->billingCode ?? null)) {
            $dataArray['BillingCode'] = $data->billingCode;
        }
        if (array_key_exists('contactName', get_object_vars($data)) && null !== ($data->contactName ?? null)) {
            $dataArray['ContactName'] = $data->contactName;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $dataArray['ReferenceNumber'] = $data->referenceNumber;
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
        return [\ShipStream\Ups\Api\Model\PickupPendingStatusResponsePendingStatus::class => false];
    }
}