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
class RateShipmentPackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateShipmentPackage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateShipmentPackage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateShipmentPackage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('PackagingType', $data)) {
            $object->packagingType = $this->denormalizer->denormalize($data['PackagingType'], \ShipStream\Ups\Api\Model\PackagePackagingType::class, 'json', $context);
            unset($data['PackagingType']);
        }
        if (\array_key_exists('Dimensions', $data)) {
            $object->dimensions = $this->denormalizer->denormalize($data['Dimensions'], \ShipStream\Ups\Api\Model\PackageDimensions::class, 'json', $context);
            unset($data['Dimensions']);
        }
        if (\array_key_exists('DimWeight', $data)) {
            $object->dimWeight = $this->denormalizer->denormalize($data['DimWeight'], \ShipStream\Ups\Api\Model\PackageDimWeight::class, 'json', $context);
            unset($data['DimWeight']);
        }
        if (\array_key_exists('PackageWeight', $data)) {
            $object->packageWeight = $this->denormalizer->denormalize($data['PackageWeight'], \ShipStream\Ups\Api\Model\PackagePackageWeight::class, 'json', $context);
            unset($data['PackageWeight']);
        }
        if (\array_key_exists('Commodity', $data)) {
            $object->commodity = $this->denormalizer->denormalize($data['Commodity'], \ShipStream\Ups\Api\Model\PackageCommodity::class, 'json', $context);
            unset($data['Commodity']);
        }
        if (\array_key_exists('LargePackageIndicator', $data)) {
            $object->largePackageIndicator = $data['LargePackageIndicator'];
            unset($data['LargePackageIndicator']);
        }
        if (\array_key_exists('PackageServiceOptions', $data)) {
            $object->packageServiceOptions = $this->denormalizer->denormalize($data['PackageServiceOptions'], \ShipStream\Ups\Api\Model\RatePackagePackageServiceOptions::class, 'json', $context);
            unset($data['PackageServiceOptions']);
        }
        if (\array_key_exists('AdditionalHandlingIndicator', $data)) {
            $object->additionalHandlingIndicator = $data['AdditionalHandlingIndicator'];
            unset($data['AdditionalHandlingIndicator']);
        }
        if (\array_key_exists('SimpleRate', $data)) {
            $object->simpleRate = $this->denormalizer->denormalize($data['SimpleRate'], \ShipStream\Ups\Api\Model\PackageSimpleRate::class, 'json', $context);
            unset($data['SimpleRate']);
        }
        if (\array_key_exists('UPSPremier', $data)) {
            $object->uPSPremier = $this->denormalizer->denormalize($data['UPSPremier'], \ShipStream\Ups\Api\Model\RatePackageUPSPremier::class, 'json', $context);
            unset($data['UPSPremier']);
        }
        if (\array_key_exists('OversizeIndicator', $data)) {
            $object->oversizeIndicator = $data['OversizeIndicator'];
            unset($data['OversizeIndicator']);
        }
        if (\array_key_exists('MinimumBillableWeightIndicator', $data)) {
            $object->minimumBillableWeightIndicator = $data['MinimumBillableWeightIndicator'];
            unset($data['MinimumBillableWeightIndicator']);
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
        if (array_key_exists('packagingType', get_object_vars($data)) && null !== ($data->packagingType ?? null)) {
            $normalized = $this->normalizer->normalize($data->packagingType, 'json', $context);
            $dataArray['PackagingType'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('dimensions', get_object_vars($data)) && null !== ($data->dimensions ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->dimensions, 'json', $context);
            $dataArray['Dimensions'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('dimWeight', get_object_vars($data)) && null !== ($data->dimWeight ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->dimWeight, 'json', $context);
            $dataArray['DimWeight'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('packageWeight', get_object_vars($data)) && null !== ($data->packageWeight ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->packageWeight, 'json', $context);
            $dataArray['PackageWeight'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('commodity', get_object_vars($data)) && null !== ($data->commodity ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->commodity, 'json', $context);
            $dataArray['Commodity'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('largePackageIndicator', get_object_vars($data)) && null !== ($data->largePackageIndicator ?? null)) {
            $dataArray['LargePackageIndicator'] = $data->largePackageIndicator;
        }
        if (array_key_exists('packageServiceOptions', get_object_vars($data)) && null !== ($data->packageServiceOptions ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->packageServiceOptions, 'json', $context);
            $dataArray['PackageServiceOptions'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('additionalHandlingIndicator', get_object_vars($data)) && null !== ($data->additionalHandlingIndicator ?? null)) {
            $dataArray['AdditionalHandlingIndicator'] = $data->additionalHandlingIndicator;
        }
        if (array_key_exists('simpleRate', get_object_vars($data)) && null !== ($data->simpleRate ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->simpleRate, 'json', $context);
            $dataArray['SimpleRate'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('uPSPremier', get_object_vars($data)) && null !== ($data->uPSPremier ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->uPSPremier, 'json', $context);
            $dataArray['UPSPremier'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('oversizeIndicator', get_object_vars($data)) && null !== ($data->oversizeIndicator ?? null)) {
            $dataArray['OversizeIndicator'] = $data->oversizeIndicator;
        }
        if (array_key_exists('minimumBillableWeightIndicator', get_object_vars($data)) && null !== ($data->minimumBillableWeightIndicator ?? null)) {
            $dataArray['MinimumBillableWeightIndicator'] = $data->minimumBillableWeightIndicator;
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
        return [\ShipStream\Ups\Api\Model\RateShipmentPackage::class => false];
    }
}