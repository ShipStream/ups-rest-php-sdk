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
class ShipmentPackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentPackage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentPackage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentPackage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
            unset($data['Description']);
        }
        if (\array_key_exists('PalletDescription', $data)) {
            $object->palletDescription = $data['PalletDescription'];
            unset($data['PalletDescription']);
        }
        if (\array_key_exists('NumOfPieces', $data)) {
            $object->numOfPieces = $data['NumOfPieces'];
            unset($data['NumOfPieces']);
        }
        if (\array_key_exists('UnitPrice', $data)) {
            $object->unitPrice = $data['UnitPrice'];
            unset($data['UnitPrice']);
        }
        if (\array_key_exists('Packaging', $data)) {
            $object->packaging = $this->denormalizer->denormalize($data['Packaging'], \ShipStream\Ups\Api\Model\PackagePackaging::class, 'json', $context);
            unset($data['Packaging']);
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
        if (\array_key_exists('LargePackageIndicator', $data)) {
            $object->largePackageIndicator = $data['LargePackageIndicator'];
            unset($data['LargePackageIndicator']);
        }
        if (\array_key_exists('OversizeIndicator', $data)) {
            $object->oversizeIndicator = $data['OversizeIndicator'];
            unset($data['OversizeIndicator']);
        }
        if (\array_key_exists('MinimumBillableWeightIndicator', $data)) {
            $object->minimumBillableWeightIndicator = $data['MinimumBillableWeightIndicator'];
            unset($data['MinimumBillableWeightIndicator']);
        }
        if (\array_key_exists('ReferenceNumber', $data)) {
            $values = [];
            foreach ($data['ReferenceNumber'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PackageReferenceNumber::class, 'json', $context);
            }
            $object->referenceNumber = $values;
            unset($data['ReferenceNumber']);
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
            $object->uPSPremier = $this->denormalizer->denormalize($data['UPSPremier'], \ShipStream\Ups\Api\Model\PackageUPSPremier::class, 'json', $context);
            unset($data['UPSPremier']);
        }
        if (\array_key_exists('PackageServiceOptions', $data)) {
            $object->packageServiceOptions = $this->denormalizer->denormalize($data['PackageServiceOptions'], \ShipStream\Ups\Api\Model\PackagePackageServiceOptions::class, 'json', $context);
            unset($data['PackageServiceOptions']);
        }
        if (\array_key_exists('Commodity', $data)) {
            $object->commodity = $this->denormalizer->denormalize($data['Commodity'], \ShipStream\Ups\Api\Model\PackageCommodity::class, 'json', $context);
            unset($data['Commodity']);
        }
        if (\array_key_exists('HazMatPackageInformation', $data)) {
            $object->hazMatPackageInformation = $this->denormalizer->denormalize($data['HazMatPackageInformation'], \ShipStream\Ups\Api\Model\PackageHazMatPackageInformation::class, 'json', $context);
            unset($data['HazMatPackageInformation']);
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
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['Description'] = $data->description;
        }
        if (array_key_exists('palletDescription', get_object_vars($data)) && null !== ($data->palletDescription ?? null)) {
            $dataArray['PalletDescription'] = $data->palletDescription;
        }
        if (array_key_exists('numOfPieces', get_object_vars($data)) && null !== ($data->numOfPieces ?? null)) {
            $dataArray['NumOfPieces'] = $data->numOfPieces;
        }
        if (array_key_exists('unitPrice', get_object_vars($data)) && null !== ($data->unitPrice ?? null)) {
            $dataArray['UnitPrice'] = $data->unitPrice;
        }
        $normalized = $data->packaging === null ? null : $this->normalizer->normalize($data->packaging, 'json', $context);
        $dataArray['Packaging'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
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
        if (array_key_exists('largePackageIndicator', get_object_vars($data)) && null !== ($data->largePackageIndicator ?? null)) {
            $dataArray['LargePackageIndicator'] = $data->largePackageIndicator;
        }
        if (array_key_exists('oversizeIndicator', get_object_vars($data)) && null !== ($data->oversizeIndicator ?? null)) {
            $dataArray['OversizeIndicator'] = $data->oversizeIndicator;
        }
        if (array_key_exists('minimumBillableWeightIndicator', get_object_vars($data)) && null !== ($data->minimumBillableWeightIndicator ?? null)) {
            $dataArray['MinimumBillableWeightIndicator'] = $data->minimumBillableWeightIndicator;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $values = [];
            foreach ($data->referenceNumber as $value) {
                $normalized_4 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['ReferenceNumber'] = $values;
        }
        if (array_key_exists('additionalHandlingIndicator', get_object_vars($data)) && null !== ($data->additionalHandlingIndicator ?? null)) {
            $dataArray['AdditionalHandlingIndicator'] = $data->additionalHandlingIndicator;
        }
        if (array_key_exists('simpleRate', get_object_vars($data)) && null !== ($data->simpleRate ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->simpleRate, 'json', $context);
            $dataArray['SimpleRate'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('uPSPremier', get_object_vars($data)) && null !== ($data->uPSPremier ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->uPSPremier, 'json', $context);
            $dataArray['UPSPremier'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('packageServiceOptions', get_object_vars($data)) && null !== ($data->packageServiceOptions ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->packageServiceOptions, 'json', $context);
            $dataArray['PackageServiceOptions'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('commodity', get_object_vars($data)) && null !== ($data->commodity ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->commodity, 'json', $context);
            $dataArray['Commodity'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('hazMatPackageInformation', get_object_vars($data)) && null !== ($data->hazMatPackageInformation ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->hazMatPackageInformation, 'json', $context);
            $dataArray['HazMatPackageInformation'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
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
        return [\ShipStream\Ups\Api\Model\ShipmentPackage::class => false];
    }
}