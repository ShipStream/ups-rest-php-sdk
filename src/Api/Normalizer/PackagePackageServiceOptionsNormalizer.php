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
class PackagePackageServiceOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PackagePackageServiceOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PackagePackageServiceOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PackagePackageServiceOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('DeliveryConfirmation', $data)) {
            $object->deliveryConfirmation = $this->denormalizer->denormalize($data['DeliveryConfirmation'], \ShipStream\Ups\Api\Model\PackageServiceOptionsDeliveryConfirmation::class, 'json', $context);
            unset($data['DeliveryConfirmation']);
        }
        if (\array_key_exists('DeclaredValue', $data)) {
            $object->declaredValue = $this->denormalizer->denormalize($data['DeclaredValue'], \ShipStream\Ups\Api\Model\PackageServiceOptionsDeclaredValue::class, 'json', $context);
            unset($data['DeclaredValue']);
        }
        if (\array_key_exists('COD', $data)) {
            $object->cOD = $this->denormalizer->denormalize($data['COD'], \ShipStream\Ups\Api\Model\PackageServiceOptionsCOD::class, 'json', $context);
            unset($data['COD']);
        }
        if (\array_key_exists('AccessPointCOD', $data)) {
            $object->accessPointCOD = $this->denormalizer->denormalize($data['AccessPointCOD'], \ShipStream\Ups\Api\Model\PackageServiceOptionsAccessPointCOD::class, 'json', $context);
            unset($data['AccessPointCOD']);
        }
        if (\array_key_exists('ShipperReleaseIndicator', $data)) {
            $object->shipperReleaseIndicator = $data['ShipperReleaseIndicator'];
            unset($data['ShipperReleaseIndicator']);
        }
        if (\array_key_exists('Notification', $data)) {
            $object->notification = $this->denormalizer->denormalize($data['Notification'], \ShipStream\Ups\Api\Model\PackageServiceOptionsNotification::class, 'json', $context);
            unset($data['Notification']);
        }
        if (\array_key_exists('HazMat', $data)) {
            $values = [];
            foreach ($data['HazMat'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\PackageServiceOptionsHazMat::class, 'json', $context);
            }
            $object->hazMat = $values;
            unset($data['HazMat']);
        }
        if (\array_key_exists('DryIce', $data)) {
            $object->dryIce = $this->denormalizer->denormalize($data['DryIce'], \ShipStream\Ups\Api\Model\PackageServiceOptionsDryIce::class, 'json', $context);
            unset($data['DryIce']);
        }
        if (\array_key_exists('UPSPremiumCareIndicator', $data)) {
            $object->uPSPremiumCareIndicator = $data['UPSPremiumCareIndicator'];
            unset($data['UPSPremiumCareIndicator']);
        }
        if (\array_key_exists('ProactiveIndicator', $data)) {
            $object->proactiveIndicator = $data['ProactiveIndicator'];
            unset($data['ProactiveIndicator']);
        }
        if (\array_key_exists('PackageIdentifier', $data)) {
            $object->packageIdentifier = $data['PackageIdentifier'];
            unset($data['PackageIdentifier']);
        }
        if (\array_key_exists('ClinicalTrialsID', $data)) {
            $object->clinicalTrialsID = $data['ClinicalTrialsID'];
            unset($data['ClinicalTrialsID']);
        }
        if (\array_key_exists('RefrigerationIndicator', $data)) {
            $object->refrigerationIndicator = $data['RefrigerationIndicator'];
            unset($data['RefrigerationIndicator']);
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
        if (array_key_exists('deliveryConfirmation', get_object_vars($data)) && null !== ($data->deliveryConfirmation ?? null)) {
            $normalized = $this->normalizer->normalize($data->deliveryConfirmation, 'json', $context);
            $dataArray['DeliveryConfirmation'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('declaredValue', get_object_vars($data)) && null !== ($data->declaredValue ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->declaredValue, 'json', $context);
            $dataArray['DeclaredValue'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('cOD', get_object_vars($data)) && null !== ($data->cOD ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->cOD, 'json', $context);
            $dataArray['COD'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('accessPointCOD', get_object_vars($data)) && null !== ($data->accessPointCOD ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->accessPointCOD, 'json', $context);
            $dataArray['AccessPointCOD'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('shipperReleaseIndicator', get_object_vars($data)) && null !== ($data->shipperReleaseIndicator ?? null)) {
            $dataArray['ShipperReleaseIndicator'] = $data->shipperReleaseIndicator;
        }
        if (array_key_exists('notification', get_object_vars($data)) && null !== ($data->notification ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->notification, 'json', $context);
            $dataArray['Notification'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('hazMat', get_object_vars($data)) && null !== ($data->hazMat ?? null)) {
            $values = [];
            foreach ($data->hazMat as $value) {
                $normalized_5 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['HazMat'] = $values;
        }
        if (array_key_exists('dryIce', get_object_vars($data)) && null !== ($data->dryIce ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->dryIce, 'json', $context);
            $dataArray['DryIce'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('uPSPremiumCareIndicator', get_object_vars($data)) && null !== ($data->uPSPremiumCareIndicator ?? null)) {
            $dataArray['UPSPremiumCareIndicator'] = $data->uPSPremiumCareIndicator;
        }
        if (array_key_exists('proactiveIndicator', get_object_vars($data)) && null !== ($data->proactiveIndicator ?? null)) {
            $dataArray['ProactiveIndicator'] = $data->proactiveIndicator;
        }
        if (array_key_exists('packageIdentifier', get_object_vars($data)) && null !== ($data->packageIdentifier ?? null)) {
            $dataArray['PackageIdentifier'] = $data->packageIdentifier;
        }
        if (array_key_exists('clinicalTrialsID', get_object_vars($data)) && null !== ($data->clinicalTrialsID ?? null)) {
            $dataArray['ClinicalTrialsID'] = $data->clinicalTrialsID;
        }
        if (array_key_exists('refrigerationIndicator', get_object_vars($data)) && null !== ($data->refrigerationIndicator ?? null)) {
            $dataArray['RefrigerationIndicator'] = $data->refrigerationIndicator;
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
        return [\ShipStream\Ups\Api\Model\PackagePackageServiceOptions::class => false];
    }
}