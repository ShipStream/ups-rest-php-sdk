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
class RatePackageServiceOptionsDryIceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RatePackageServiceOptionsDryIce::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RatePackageServiceOptionsDryIce::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RatePackageServiceOptionsDryIce();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('RegulationSet', $data)) {
            $object->regulationSet = $data['RegulationSet'];
            unset($data['RegulationSet']);
        }
        if (\array_key_exists('DryIceWeight', $data)) {
            $object->dryIceWeight = $this->denormalizer->denormalize($data['DryIceWeight'], \ShipStream\Ups\Api\Model\DryIceDryIceWeight::class, 'json', $context);
            unset($data['DryIceWeight']);
        }
        if (\array_key_exists('MedicalUseIndicator', $data)) {
            $object->medicalUseIndicator = $data['MedicalUseIndicator'];
            unset($data['MedicalUseIndicator']);
        }
        if (\array_key_exists('AuditRequired', $data)) {
            $object->auditRequired = $data['AuditRequired'];
            unset($data['AuditRequired']);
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
        $dataArray['RegulationSet'] = $data->regulationSet;
        $normalized = $data->dryIceWeight === null ? null : $this->normalizer->normalize($data->dryIceWeight, 'json', $context);
        $dataArray['DryIceWeight'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        if (array_key_exists('medicalUseIndicator', get_object_vars($data)) && null !== ($data->medicalUseIndicator ?? null)) {
            $dataArray['MedicalUseIndicator'] = $data->medicalUseIndicator;
        }
        if (array_key_exists('auditRequired', get_object_vars($data)) && null !== ($data->auditRequired ?? null)) {
            $dataArray['AuditRequired'] = $data->auditRequired;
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
        return [\ShipStream\Ups\Api\Model\RatePackageServiceOptionsDryIce::class => false];
    }
}