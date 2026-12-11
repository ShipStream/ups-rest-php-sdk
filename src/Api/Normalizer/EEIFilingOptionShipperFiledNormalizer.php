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
class EEIFilingOptionShipperFiledNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\EEIFilingOptionShipperFiled::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\EEIFilingOptionShipperFiled::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\EEIFilingOptionShipperFiled();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Code', $data)) {
            $object->code = $data['Code'];
            unset($data['Code']);
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
            unset($data['Description']);
        }
        if (\array_key_exists('PreDepartureITNNumber', $data)) {
            $object->preDepartureITNNumber = $data['PreDepartureITNNumber'];
            unset($data['PreDepartureITNNumber']);
        }
        if (\array_key_exists('ExemptionLegend', $data)) {
            $object->exemptionLegend = $data['ExemptionLegend'];
            unset($data['ExemptionLegend']);
        }
        if (\array_key_exists('EEIShipmentReferenceNumber', $data)) {
            $object->eEIShipmentReferenceNumber = $data['EEIShipmentReferenceNumber'];
            unset($data['EEIShipmentReferenceNumber']);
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
        $dataArray['Code'] = $data->code;
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['Description'] = $data->description;
        }
        if (array_key_exists('preDepartureITNNumber', get_object_vars($data)) && null !== ($data->preDepartureITNNumber ?? null)) {
            $dataArray['PreDepartureITNNumber'] = $data->preDepartureITNNumber;
        }
        if (array_key_exists('exemptionLegend', get_object_vars($data)) && null !== ($data->exemptionLegend ?? null)) {
            $dataArray['ExemptionLegend'] = $data->exemptionLegend;
        }
        if (array_key_exists('eEIShipmentReferenceNumber', get_object_vars($data)) && null !== ($data->eEIShipmentReferenceNumber ?? null)) {
            $dataArray['EEIShipmentReferenceNumber'] = $data->eEIShipmentReferenceNumber;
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
        return [\ShipStream\Ups\Api\Model\EEIFilingOptionShipperFiled::class => false];
    }
}