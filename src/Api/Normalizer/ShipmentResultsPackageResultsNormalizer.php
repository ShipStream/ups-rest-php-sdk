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
class ShipmentResultsPackageResultsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentResultsPackageResults::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentResultsPackageResults::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentResultsPackageResults();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('RateModifier', $data)) {
            $object->rateModifier = $this->denormalizer->denormalize($data['RateModifier'], \ShipStream\Ups\Api\Model\PackageResultsRateModifier::class, 'json', $context);
            unset($data['RateModifier']);
        }
        if (\array_key_exists('BaseServiceCharge', $data)) {
            $object->baseServiceCharge = $this->denormalizer->denormalize($data['BaseServiceCharge'], \ShipStream\Ups\Api\Model\PackageResultsBaseServiceCharge::class, 'json', $context);
            unset($data['BaseServiceCharge']);
        }
        if (\array_key_exists('ServiceOptionsCharges', $data)) {
            $object->serviceOptionsCharges = $this->denormalizer->denormalize($data['ServiceOptionsCharges'], \ShipStream\Ups\Api\Model\PackageResultsServiceOptionsCharges::class, 'json', $context);
            unset($data['ServiceOptionsCharges']);
        }
        if (\array_key_exists('ShippingLabel', $data) && $data['ShippingLabel'] !== null) {
            $object->shippingLabel = $this->denormalizer->denormalize($data['ShippingLabel'], \ShipStream\Ups\Api\Model\PackageResultsShippingLabel::class, 'json', $context);
            unset($data['ShippingLabel']);
        }
        elseif (\array_key_exists('ShippingLabel', $data)) {
            $object->shippingLabel = null;
            unset($data['ShippingLabel']);
        }
        if (\array_key_exists('ShippingReceipt', $data)) {
            $object->shippingReceipt = $this->denormalizer->denormalize($data['ShippingReceipt'], \ShipStream\Ups\Api\Model\PackageResultsShippingReceipt::class, 'json', $context);
            unset($data['ShippingReceipt']);
        }
        if (\array_key_exists('USPSPICNumber', $data)) {
            $object->uSPSPICNumber = $data['USPSPICNumber'];
            unset($data['USPSPICNumber']);
        }
        if (\array_key_exists('CN22Number', $data)) {
            $object->cN22Number = $data['CN22Number'];
            unset($data['CN22Number']);
        }
        if (\array_key_exists('Accessorial', $data)) {
            $values = [];
            foreach ($data['Accessorial'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PackageResultsAccessorial::class, 'json', $context);
            }
            $object->accessorial = $values;
            unset($data['Accessorial']);
        }
        if (\array_key_exists('SimpleRate', $data)) {
            $object->simpleRate = $this->denormalizer->denormalize($data['SimpleRate'], \ShipStream\Ups\Api\Model\PackageResultsSimpleRate::class, 'json', $context);
            unset($data['SimpleRate']);
        }
        if (\array_key_exists('Form', $data) && $data['Form'] !== null) {
            $object->form = $this->denormalizer->denormalize($data['Form'], \ShipStream\Ups\Api\Model\PackageResultsForm::class, 'json', $context);
            unset($data['Form']);
        }
        elseif (\array_key_exists('Form', $data)) {
            $object->form = null;
            unset($data['Form']);
        }
        if (\array_key_exists('ItemizedCharges', $data)) {
            $values_1 = [];
            foreach ($data['ItemizedCharges'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\PackageResultsItemizedCharges::class, 'json', $context);
            }
            $object->itemizedCharges = $values_1;
            unset($data['ItemizedCharges']);
        }
        if (\array_key_exists('NegotiatedCharges', $data)) {
            $object->negotiatedCharges = $this->denormalizer->denormalize($data['NegotiatedCharges'], \ShipStream\Ups\Api\Model\PackageResultsNegotiatedCharges::class, 'json', $context);
            unset($data['NegotiatedCharges']);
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
        $dataArray['TrackingNumber'] = $data->trackingNumber;
        if (array_key_exists('rateModifier', get_object_vars($data)) && null !== ($data->rateModifier ?? null)) {
            $normalized = $this->normalizer->normalize($data->rateModifier, 'json', $context);
            $dataArray['RateModifier'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('baseServiceCharge', get_object_vars($data)) && null !== ($data->baseServiceCharge ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->baseServiceCharge, 'json', $context);
            $dataArray['BaseServiceCharge'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('serviceOptionsCharges', get_object_vars($data)) && null !== ($data->serviceOptionsCharges ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->serviceOptionsCharges, 'json', $context);
            $dataArray['ServiceOptionsCharges'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('shippingLabel', get_object_vars($data)) && null !== ($data->shippingLabel ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->shippingLabel, 'json', $context);
            $dataArray['ShippingLabel'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('shippingReceipt', get_object_vars($data)) && null !== ($data->shippingReceipt ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->shippingReceipt, 'json', $context);
            $dataArray['ShippingReceipt'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('uSPSPICNumber', get_object_vars($data)) && null !== ($data->uSPSPICNumber ?? null)) {
            $dataArray['USPSPICNumber'] = $data->uSPSPICNumber;
        }
        if (array_key_exists('cN22Number', get_object_vars($data)) && null !== ($data->cN22Number ?? null)) {
            $dataArray['CN22Number'] = $data->cN22Number;
        }
        if (array_key_exists('accessorial', get_object_vars($data)) && null !== ($data->accessorial ?? null)) {
            $values = [];
            foreach ($data->accessorial as $value) {
                $normalized_5 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['Accessorial'] = $values;
        }
        if (array_key_exists('simpleRate', get_object_vars($data)) && null !== ($data->simpleRate ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->simpleRate, 'json', $context);
            $dataArray['SimpleRate'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('form', get_object_vars($data)) && null !== ($data->form ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->form, 'json', $context);
            $dataArray['Form'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('itemizedCharges', get_object_vars($data)) && null !== ($data->itemizedCharges ?? null)) {
            $values_1 = [];
            foreach ($data->itemizedCharges as $value_1) {
                $normalized_8 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
            }
            $dataArray['ItemizedCharges'] = $values_1;
        }
        if (array_key_exists('negotiatedCharges', get_object_vars($data)) && null !== ($data->negotiatedCharges ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->negotiatedCharges, 'json', $context);
            $dataArray['NegotiatedCharges'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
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
        return [\ShipStream\Ups\Api\Model\ShipmentResultsPackageResults::class => false];
    }
}