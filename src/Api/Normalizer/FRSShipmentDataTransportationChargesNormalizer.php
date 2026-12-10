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
class FRSShipmentDataTransportationChargesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FRSShipmentDataTransportationCharges::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FRSShipmentDataTransportationCharges::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FRSShipmentDataTransportationCharges();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('GrossCharge', $data)) {
            $object->grossCharge = $this->denormalizer->denormalize($data['GrossCharge'], \ShipStream\Ups\Api\Model\TransportationChargesGrossCharge::class, 'json', $context);
            unset($data['GrossCharge']);
        }
        if (\array_key_exists('DiscountAmount', $data)) {
            $object->discountAmount = $this->denormalizer->denormalize($data['DiscountAmount'], \ShipStream\Ups\Api\Model\TransportationChargesDiscountAmount::class, 'json', $context);
            unset($data['DiscountAmount']);
        }
        if (\array_key_exists('DiscountPercentage', $data)) {
            $object->discountPercentage = $data['DiscountPercentage'];
            unset($data['DiscountPercentage']);
        }
        if (\array_key_exists('NetCharge', $data)) {
            $object->netCharge = $this->denormalizer->denormalize($data['NetCharge'], \ShipStream\Ups\Api\Model\TransportationChargesNetCharge::class, 'json', $context);
            unset($data['NetCharge']);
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
        $normalized = $data->grossCharge === null ? null : $this->normalizer->normalize($data->grossCharge, 'json', $context);
        $dataArray['GrossCharge'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        $normalized_1 = $data->discountAmount === null ? null : $this->normalizer->normalize($data->discountAmount, 'json', $context);
        $dataArray['DiscountAmount'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        $dataArray['DiscountPercentage'] = $data->discountPercentage;
        $normalized_2 = $data->netCharge === null ? null : $this->normalizer->normalize($data->netCharge, 'json', $context);
        $dataArray['NetCharge'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\FRSShipmentDataTransportationCharges::class => false];
    }
}