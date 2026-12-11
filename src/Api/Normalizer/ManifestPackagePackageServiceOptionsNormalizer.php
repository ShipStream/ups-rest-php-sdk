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
class ManifestPackagePackageServiceOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ManifestPackagePackageServiceOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ManifestPackagePackageServiceOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ManifestPackagePackageServiceOptions();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('COD', $data)) {
            $object->cOD = $this->denormalizer->denormalize($data['COD'], \ShipStream\Ups\Api\Model\ManifestPackageServiceOptionsCOD::class, 'json', $context);
            unset($data['COD']);
        }
        if (\array_key_exists('InsuredValue', $data)) {
            $object->insuredValue = $this->denormalizer->denormalize($data['InsuredValue'], \ShipStream\Ups\Api\Model\PackageServiceOptionsInsuredValue::class, 'json', $context);
            unset($data['InsuredValue']);
        }
        if (\array_key_exists('EarliestDeliveryTime', $data)) {
            $object->earliestDeliveryTime = $data['EarliestDeliveryTime'];
            unset($data['EarliestDeliveryTime']);
        }
        if (\array_key_exists('HazardousMaterialsCode', $data)) {
            $object->hazardousMaterialsCode = $data['HazardousMaterialsCode'];
            unset($data['HazardousMaterialsCode']);
        }
        if (\array_key_exists('HoldForPickup', $data)) {
            $object->holdForPickup = $data['HoldForPickup'];
            unset($data['HoldForPickup']);
        }
        if (\array_key_exists('AddShippingChargesToCODIndicator', $data)) {
            $object->addShippingChargesToCODIndicator = $data['AddShippingChargesToCODIndicator'];
            unset($data['AddShippingChargesToCODIndicator']);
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
        if (array_key_exists('cOD', get_object_vars($data)) && null !== ($data->cOD ?? null)) {
            $normalized = $this->normalizer->normalize($data->cOD, 'json', $context);
            $dataArray['COD'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('insuredValue', get_object_vars($data)) && null !== ($data->insuredValue ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->insuredValue, 'json', $context);
            $dataArray['InsuredValue'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('earliestDeliveryTime', get_object_vars($data)) && null !== ($data->earliestDeliveryTime ?? null)) {
            $dataArray['EarliestDeliveryTime'] = $data->earliestDeliveryTime;
        }
        if (array_key_exists('hazardousMaterialsCode', get_object_vars($data)) && null !== ($data->hazardousMaterialsCode ?? null)) {
            $dataArray['HazardousMaterialsCode'] = $data->hazardousMaterialsCode;
        }
        $dataArray['HoldForPickup'] = $data->holdForPickup;
        if (array_key_exists('addShippingChargesToCODIndicator', get_object_vars($data)) && null !== ($data->addShippingChargesToCODIndicator ?? null)) {
            $dataArray['AddShippingChargesToCODIndicator'] = $data->addShippingChargesToCODIndicator;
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
        return [\ShipStream\Ups\Api\Model\ManifestPackagePackageServiceOptions::class => false];
    }
}