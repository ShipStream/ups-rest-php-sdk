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
class FreightShipShipmentShipmentServiceOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\FreightShipShipmentShipmentServiceOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\FreightShipShipmentShipmentServiceOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\FreightShipShipmentShipmentServiceOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('EMailInformation', $data)) {
            $values = [];
            foreach ($data['EMailInformation'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ShipmentServiceOptionsEMailInformation::class, 'json', $context);
            }
            $object->eMailInformation = $values;
            unset($data['EMailInformation']);
        }
        if (\array_key_exists('PickupOptions', $data)) {
            $object->pickupOptions = $this->denormalizer->denormalize($data['PickupOptions'], \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsPickupOptions::class, 'json', $context);
            unset($data['PickupOptions']);
        }
        if (\array_key_exists('DeliveryOptions', $data)) {
            $object->deliveryOptions = $this->denormalizer->denormalize($data['DeliveryOptions'], \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsDeliveryOptions::class, 'json', $context);
            unset($data['DeliveryOptions']);
        }
        if (\array_key_exists('OverSeasLeg', $data)) {
            $object->overSeasLeg = $this->denormalizer->denormalize($data['OverSeasLeg'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsOverSeasLeg::class, 'json', $context);
            unset($data['OverSeasLeg']);
        }
        if (\array_key_exists('COD', $data)) {
            $object->cOD = $this->denormalizer->denormalize($data['COD'], \ShipStream\Ups\Api\Model\FreightShipmentServiceOptionsCOD::class, 'json', $context);
            unset($data['COD']);
        }
        if (\array_key_exists('DangerousGoods', $data)) {
            $object->dangerousGoods = $this->denormalizer->denormalize($data['DangerousGoods'], \ShipStream\Ups\Api\Model\FreightShipShipmentServiceOptionsDangerousGoods::class, 'json', $context);
            unset($data['DangerousGoods']);
        }
        if (\array_key_exists('SortingAndSegregating', $data)) {
            $object->sortingAndSegregating = $this->denormalizer->denormalize($data['SortingAndSegregating'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsSortingAndSegregating::class, 'json', $context);
            unset($data['SortingAndSegregating']);
        }
        if (\array_key_exists('DeclaredValue', $data)) {
            $object->declaredValue = $this->denormalizer->denormalize($data['DeclaredValue'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsDeclaredValue::class, 'json', $context);
            unset($data['DeclaredValue']);
        }
        if (\array_key_exists('ExcessDeclaredValue', $data)) {
            $object->excessDeclaredValue = $this->denormalizer->denormalize($data['ExcessDeclaredValue'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsExcessDeclaredValue::class, 'json', $context);
            unset($data['ExcessDeclaredValue']);
        }
        if (\array_key_exists('HandlingCharge', $data)) {
            $object->handlingCharge = $this->denormalizer->denormalize($data['HandlingCharge'], \ShipStream\Ups\Api\Model\ShipmentServiceOptionsHandlingCharge::class, 'json', $context);
            unset($data['HandlingCharge']);
        }
        if (\array_key_exists('FreezableProtectionIndicator', $data)) {
            $object->freezableProtectionIndicator = $data['FreezableProtectionIndicator'];
            unset($data['FreezableProtectionIndicator']);
        }
        if (\array_key_exists('ExtremeLengthIndicator', $data)) {
            $object->extremeLengthIndicator = $data['ExtremeLengthIndicator'];
            unset($data['ExtremeLengthIndicator']);
        }
        if (\array_key_exists('LinearFeet', $data)) {
            $object->linearFeet = $data['LinearFeet'];
            unset($data['LinearFeet']);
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
        if (array_key_exists('eMailInformation', get_object_vars($data)) && null !== ($data->eMailInformation ?? null)) {
            $values = [];
            foreach ($data->eMailInformation as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['EMailInformation'] = $values;
        }
        if (array_key_exists('pickupOptions', get_object_vars($data)) && null !== ($data->pickupOptions ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->pickupOptions, 'json', $context);
            $dataArray['PickupOptions'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('deliveryOptions', get_object_vars($data)) && null !== ($data->deliveryOptions ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->deliveryOptions, 'json', $context);
            $dataArray['DeliveryOptions'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('overSeasLeg', get_object_vars($data)) && null !== ($data->overSeasLeg ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->overSeasLeg, 'json', $context);
            $dataArray['OverSeasLeg'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('cOD', get_object_vars($data)) && null !== ($data->cOD ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->cOD, 'json', $context);
            $dataArray['COD'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('dangerousGoods', get_object_vars($data)) && null !== ($data->dangerousGoods ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->dangerousGoods, 'json', $context);
            $dataArray['DangerousGoods'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('sortingAndSegregating', get_object_vars($data)) && null !== ($data->sortingAndSegregating ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->sortingAndSegregating, 'json', $context);
            $dataArray['SortingAndSegregating'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('declaredValue', get_object_vars($data)) && null !== ($data->declaredValue ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->declaredValue, 'json', $context);
            $dataArray['DeclaredValue'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('excessDeclaredValue', get_object_vars($data)) && null !== ($data->excessDeclaredValue ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->excessDeclaredValue, 'json', $context);
            $dataArray['ExcessDeclaredValue'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('handlingCharge', get_object_vars($data)) && null !== ($data->handlingCharge ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->handlingCharge, 'json', $context);
            $dataArray['HandlingCharge'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('freezableProtectionIndicator', get_object_vars($data)) && null !== ($data->freezableProtectionIndicator ?? null)) {
            $dataArray['FreezableProtectionIndicator'] = $data->freezableProtectionIndicator;
        }
        if (array_key_exists('extremeLengthIndicator', get_object_vars($data)) && null !== ($data->extremeLengthIndicator ?? null)) {
            $dataArray['ExtremeLengthIndicator'] = $data->extremeLengthIndicator;
        }
        if (array_key_exists('linearFeet', get_object_vars($data)) && null !== ($data->linearFeet ?? null)) {
            $dataArray['LinearFeet'] = $data->linearFeet;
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
        return [\ShipStream\Ups\Api\Model\FreightShipShipmentShipmentServiceOptions::class => false];
    }
}