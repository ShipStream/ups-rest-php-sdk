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
class RatedShipmentRatedPackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RatedShipmentRatedPackage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RatedShipmentRatedPackage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RatedShipmentRatedPackage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('BaseServiceCharge', $data)) {
            $object->baseServiceCharge = $this->denormalizer->denormalize($data['BaseServiceCharge'], \ShipStream\Ups\Api\Model\RatedPackageBaseServiceCharge::class, 'json', $context);
            unset($data['BaseServiceCharge']);
        }
        if (\array_key_exists('TransportationCharges', $data)) {
            $object->transportationCharges = $this->denormalizer->denormalize($data['TransportationCharges'], \ShipStream\Ups\Api\Model\RatedPackageTransportationCharges::class, 'json', $context);
            unset($data['TransportationCharges']);
        }
        if (\array_key_exists('ServiceOptionsCharges', $data)) {
            $object->serviceOptionsCharges = $this->denormalizer->denormalize($data['ServiceOptionsCharges'], \ShipStream\Ups\Api\Model\RatedPackageServiceOptionsCharges::class, 'json', $context);
            unset($data['ServiceOptionsCharges']);
        }
        if (\array_key_exists('TotalCharges', $data)) {
            $object->totalCharges = $this->denormalizer->denormalize($data['TotalCharges'], \ShipStream\Ups\Api\Model\RatedPackageTotalCharges::class, 'json', $context);
            unset($data['TotalCharges']);
        }
        if (\array_key_exists('Weight', $data)) {
            $object->weight = $data['Weight'];
            unset($data['Weight']);
        }
        if (\array_key_exists('BillingWeight', $data)) {
            $object->billingWeight = $this->denormalizer->denormalize($data['BillingWeight'], \ShipStream\Ups\Api\Model\RatedPackageBillingWeight::class, 'json', $context);
            unset($data['BillingWeight']);
        }
        if (\array_key_exists('Accessorial', $data)) {
            $values = [];
            foreach ($data['Accessorial'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\RatedPackageAccessorial::class, 'json', $context);
            }
            $object->accessorial = $values;
            unset($data['Accessorial']);
        }
        if (\array_key_exists('ItemizedCharges', $data)) {
            $values_1 = [];
            foreach ($data['ItemizedCharges'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\RatedPackageItemizedCharges::class, 'json', $context);
            }
            $object->itemizedCharges = $values_1;
            unset($data['ItemizedCharges']);
        }
        if (\array_key_exists('NegotiatedCharges', $data)) {
            $object->negotiatedCharges = $this->denormalizer->denormalize($data['NegotiatedCharges'], \ShipStream\Ups\Api\Model\RatedPackageNegotiatedCharges::class, 'json', $context);
            unset($data['NegotiatedCharges']);
        }
        if (\array_key_exists('SimpleRate', $data)) {
            $object->simpleRate = $this->denormalizer->denormalize($data['SimpleRate'], \ShipStream\Ups\Api\Model\RatedPackageSimpleRate::class, 'json', $context);
            unset($data['SimpleRate']);
        }
        if (\array_key_exists('RateModifier', $data)) {
            $values_2 = [];
            foreach ($data['RateModifier'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\RatedPackageRateModifier::class, 'json', $context);
            }
            $object->rateModifier = $values_2;
            unset($data['RateModifier']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('baseServiceCharge', get_object_vars($data)) && null !== ($data->baseServiceCharge ?? null)) {
            $normalized = $this->normalizer->normalize($data->baseServiceCharge, 'json', $context);
            $dataArray['BaseServiceCharge'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('transportationCharges', get_object_vars($data)) && null !== ($data->transportationCharges ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->transportationCharges, 'json', $context);
            $dataArray['TransportationCharges'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('serviceOptionsCharges', get_object_vars($data)) && null !== ($data->serviceOptionsCharges ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->serviceOptionsCharges, 'json', $context);
            $dataArray['ServiceOptionsCharges'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('totalCharges', get_object_vars($data)) && null !== ($data->totalCharges ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->totalCharges, 'json', $context);
            $dataArray['TotalCharges'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $dataArray['Weight'] = $data->weight;
        }
        if (array_key_exists('billingWeight', get_object_vars($data)) && null !== ($data->billingWeight ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->billingWeight, 'json', $context);
            $dataArray['BillingWeight'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('accessorial', get_object_vars($data)) && null !== ($data->accessorial ?? null)) {
            $values = [];
            foreach ($data->accessorial as $value) {
                $normalized_5 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['Accessorial'] = $values;
        }
        if (array_key_exists('itemizedCharges', get_object_vars($data)) && null !== ($data->itemizedCharges ?? null)) {
            $values_1 = [];
            foreach ($data->itemizedCharges as $value_1) {
                $normalized_6 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
            }
            $dataArray['ItemizedCharges'] = $values_1;
        }
        if (array_key_exists('negotiatedCharges', get_object_vars($data)) && null !== ($data->negotiatedCharges ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->negotiatedCharges, 'json', $context);
            $dataArray['NegotiatedCharges'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('simpleRate', get_object_vars($data)) && null !== ($data->simpleRate ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->simpleRate, 'json', $context);
            $dataArray['SimpleRate'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('rateModifier', get_object_vars($data)) && null !== ($data->rateModifier ?? null)) {
            $values_2 = [];
            foreach ($data->rateModifier as $value_2) {
                $normalized_9 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['RateModifier'] = $values_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\RatedShipmentRatedPackage::class => false];
    }
}