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
class InternationalFormsEEIFilingOptionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\InternationalFormsEEIFilingOption::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\InternationalFormsEEIFilingOption::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\InternationalFormsEEIFilingOption();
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
        if (\array_key_exists('EMailAddress', $data)) {
            $object->eMailAddress = $data['EMailAddress'];
            unset($data['EMailAddress']);
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
            unset($data['Description']);
        }
        if (\array_key_exists('UPSFiled', $data)) {
            $object->uPSFiled = $this->denormalizer->denormalize($data['UPSFiled'], \ShipStream\Ups\Api\Model\EEIFilingOptionUPSFiled::class, 'json', $context);
            unset($data['UPSFiled']);
        }
        if (\array_key_exists('ShipperFiled', $data)) {
            $object->shipperFiled = $this->denormalizer->denormalize($data['ShipperFiled'], \ShipStream\Ups\Api\Model\EEIFilingOptionShipperFiled::class, 'json', $context);
            unset($data['ShipperFiled']);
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
        if (array_key_exists('eMailAddress', get_object_vars($data)) && null !== ($data->eMailAddress ?? null)) {
            $dataArray['EMailAddress'] = $data->eMailAddress;
        }
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['Description'] = $data->description;
        }
        if (array_key_exists('uPSFiled', get_object_vars($data)) && null !== ($data->uPSFiled ?? null)) {
            $normalized = $this->normalizer->normalize($data->uPSFiled, 'json', $context);
            $dataArray['UPSFiled'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('shipperFiled', get_object_vars($data)) && null !== ($data->shipperFiled ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->shipperFiled, 'json', $context);
            $dataArray['ShipperFiled'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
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
        return [\ShipStream\Ups\Api\Model\InternationalFormsEEIFilingOption::class => false];
    }
}