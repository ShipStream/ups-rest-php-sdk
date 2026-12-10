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
class ManifestPackageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ManifestPackage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ManifestPackage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ManifestPackage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Activity', $data)) {
            $values = [];
            foreach ($data['Activity'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PackageActivity::class, 'json', $context);
            }
            $object->activity = $values;
            unset($data['Activity']);
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
            unset($data['Description']);
        }
        if (\array_key_exists('Dimensions', $data)) {
            $object->dimensions = $this->denormalizer->denormalize($data['Dimensions'], \ShipStream\Ups\Api\Model\ManifestPackageDimensions::class, 'json', $context);
            unset($data['Dimensions']);
        }
        if (\array_key_exists('DimensionalWeight', $data)) {
            $object->dimensionalWeight = $this->denormalizer->denormalize($data['DimensionalWeight'], \ShipStream\Ups\Api\Model\PackageDimensionalWeight::class, 'json', $context);
            unset($data['DimensionalWeight']);
        }
        if (\array_key_exists('PackageWeight', $data)) {
            $object->packageWeight = $this->denormalizer->denormalize($data['PackageWeight'], \ShipStream\Ups\Api\Model\ManifestPackagePackageWeight::class, 'json', $context);
            unset($data['PackageWeight']);
        }
        if (\array_key_exists('LargePackage', $data)) {
            $object->largePackage = $data['LargePackage'];
            unset($data['LargePackage']);
        }
        if (\array_key_exists('TrackingNumber', $data)) {
            $object->trackingNumber = $data['TrackingNumber'];
            unset($data['TrackingNumber']);
        }
        if (\array_key_exists('ReferenceNumber', $data)) {
            $values_1 = [];
            foreach ($data['ReferenceNumber'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ManifestPackageReferenceNumber::class, 'json', $context);
            }
            $object->referenceNumber = $values_1;
            unset($data['ReferenceNumber']);
        }
        if (\array_key_exists('PackageServiceOptions', $data)) {
            $object->packageServiceOptions = $this->denormalizer->denormalize($data['PackageServiceOptions'], \ShipStream\Ups\Api\Model\ManifestPackagePackageServiceOptions::class, 'json', $context);
            unset($data['PackageServiceOptions']);
        }
        if (\array_key_exists('UPSPremiumCareIndicator', $data)) {
            $object->uPSPremiumCareIndicator = $data['UPSPremiumCareIndicator'];
            unset($data['UPSPremiumCareIndicator']);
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
        if (array_key_exists('activity', get_object_vars($data)) && null !== ($data->activity ?? null)) {
            $values = [];
            foreach ($data->activity as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['Activity'] = $values;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['Description'] = $data->description;
        }
        if (array_key_exists('dimensions', get_object_vars($data)) && null !== ($data->dimensions ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->dimensions, 'json', $context);
            $dataArray['Dimensions'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('dimensionalWeight', get_object_vars($data)) && null !== ($data->dimensionalWeight ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->dimensionalWeight, 'json', $context);
            $dataArray['DimensionalWeight'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('packageWeight', get_object_vars($data)) && null !== ($data->packageWeight ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->packageWeight, 'json', $context);
            $dataArray['PackageWeight'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('largePackage', get_object_vars($data)) && null !== ($data->largePackage ?? null)) {
            $dataArray['LargePackage'] = $data->largePackage;
        }
        if (array_key_exists('trackingNumber', get_object_vars($data)) && null !== ($data->trackingNumber ?? null)) {
            $dataArray['TrackingNumber'] = $data->trackingNumber;
        }
        if (array_key_exists('referenceNumber', get_object_vars($data)) && null !== ($data->referenceNumber ?? null)) {
            $values_1 = [];
            foreach ($data->referenceNumber as $value_1) {
                $normalized_4 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['ReferenceNumber'] = $values_1;
        }
        if (array_key_exists('packageServiceOptions', get_object_vars($data)) && null !== ($data->packageServiceOptions ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->packageServiceOptions, 'json', $context);
            $dataArray['PackageServiceOptions'] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('uPSPremiumCareIndicator', get_object_vars($data)) && null !== ($data->uPSPremiumCareIndicator ?? null)) {
            $dataArray['UPSPremiumCareIndicator'] = $data->uPSPremiumCareIndicator;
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
        return [\ShipStream\Ups\Api\Model\ManifestPackage::class => false];
    }
}