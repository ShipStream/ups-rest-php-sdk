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
class PaymentInformationShipmentChargeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PaymentInformationShipmentCharge::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PaymentInformationShipmentCharge::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PaymentInformationShipmentCharge();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Type', $data)) {
            $object->type = $data['Type'];
            unset($data['Type']);
        }
        if (\array_key_exists('BillShipper', $data)) {
            $object->billShipper = $this->denormalizer->denormalize($data['BillShipper'], \ShipStream\Ups\Api\Model\ShipmentChargeBillShipper::class, 'json', $context);
            unset($data['BillShipper']);
        }
        if (\array_key_exists('BillReceiver', $data)) {
            $object->billReceiver = $this->denormalizer->denormalize($data['BillReceiver'], \ShipStream\Ups\Api\Model\ShipmentChargeBillReceiver::class, 'json', $context);
            unset($data['BillReceiver']);
        }
        if (\array_key_exists('BillThirdParty', $data)) {
            $object->billThirdParty = $this->denormalizer->denormalize($data['BillThirdParty'], \ShipStream\Ups\Api\Model\ShipmentChargeBillThirdParty::class, 'json', $context);
            unset($data['BillThirdParty']);
        }
        if (\array_key_exists('ConsigneeBilledIndicator', $data)) {
            $object->consigneeBilledIndicator = $data['ConsigneeBilledIndicator'];
            unset($data['ConsigneeBilledIndicator']);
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
        $dataArray['Type'] = $data->type;
        if (array_key_exists('billShipper', get_object_vars($data)) && null !== ($data->billShipper ?? null)) {
            $normalized = $this->normalizer->normalize($data->billShipper, 'json', $context);
            $dataArray['BillShipper'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('billReceiver', get_object_vars($data)) && null !== ($data->billReceiver ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->billReceiver, 'json', $context);
            $dataArray['BillReceiver'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('billThirdParty', get_object_vars($data)) && null !== ($data->billThirdParty ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->billThirdParty, 'json', $context);
            $dataArray['BillThirdParty'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('consigneeBilledIndicator', get_object_vars($data)) && null !== ($data->consigneeBilledIndicator ?? null)) {
            $dataArray['ConsigneeBilledIndicator'] = $data->consigneeBilledIndicator;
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
        return [\ShipStream\Ups\Api\Model\PaymentInformationShipmentCharge::class => false];
    }
}