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
class InternationalFormsUPSPremiumCareFormNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\InternationalFormsUPSPremiumCareForm::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\InternationalFormsUPSPremiumCareForm::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\InternationalFormsUPSPremiumCareForm();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ShipmentDate', $data)) {
            $object->shipmentDate = $data['ShipmentDate'];
            unset($data['ShipmentDate']);
        }
        if (\array_key_exists('PageSize', $data)) {
            $object->pageSize = $data['PageSize'];
            unset($data['PageSize']);
        }
        if (\array_key_exists('PrintType', $data)) {
            $object->printType = $data['PrintType'];
            unset($data['PrintType']);
        }
        if (\array_key_exists('NumOfCopies', $data)) {
            $object->numOfCopies = $data['NumOfCopies'];
            unset($data['NumOfCopies']);
        }
        if (\array_key_exists('LanguageForUPSPremiumCare', $data)) {
            $object->languageForUPSPremiumCare = $this->denormalizer->denormalize($data['LanguageForUPSPremiumCare'], \ShipStream\Ups\Api\Model\UPSPremiumCareFormLanguageForUPSPremiumCare::class, 'json', $context);
            unset($data['LanguageForUPSPremiumCare']);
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
        $dataArray['ShipmentDate'] = $data->shipmentDate;
        $dataArray['PageSize'] = $data->pageSize;
        $dataArray['PrintType'] = $data->printType;
        $dataArray['NumOfCopies'] = $data->numOfCopies;
        $normalized = $data->languageForUPSPremiumCare === null ? null : $this->normalizer->normalize($data->languageForUPSPremiumCare, 'json', $context);
        $dataArray['LanguageForUPSPremiumCare'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\InternationalFormsUPSPremiumCareForm::class => false];
    }
}