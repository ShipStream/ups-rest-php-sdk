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
class ShipmentDGSignatoryInfoNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentDGSignatoryInfo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentDGSignatoryInfo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentDGSignatoryInfo();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
            unset($data['Name']);
        }
        if (\array_key_exists('Title', $data)) {
            $object->title = $data['Title'];
            unset($data['Title']);
        }
        if (\array_key_exists('Place', $data)) {
            $object->place = $data['Place'];
            unset($data['Place']);
        }
        if (\array_key_exists('Date', $data)) {
            $object->date = $data['Date'];
            unset($data['Date']);
        }
        if (\array_key_exists('ShipperDeclaration', $data)) {
            $object->shipperDeclaration = $data['ShipperDeclaration'];
            unset($data['ShipperDeclaration']);
        }
        if (\array_key_exists('UploadOnlyIndicator', $data)) {
            $object->uploadOnlyIndicator = $data['UploadOnlyIndicator'];
            unset($data['UploadOnlyIndicator']);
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
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['Name'] = $data->name;
        }
        if (array_key_exists('title', get_object_vars($data)) && null !== ($data->title ?? null)) {
            $dataArray['Title'] = $data->title;
        }
        if (array_key_exists('place', get_object_vars($data)) && null !== ($data->place ?? null)) {
            $dataArray['Place'] = $data->place;
        }
        if (array_key_exists('date', get_object_vars($data)) && null !== ($data->date ?? null)) {
            $dataArray['Date'] = $data->date;
        }
        if (array_key_exists('shipperDeclaration', get_object_vars($data)) && null !== ($data->shipperDeclaration ?? null)) {
            $dataArray['ShipperDeclaration'] = $data->shipperDeclaration;
        }
        if (array_key_exists('uploadOnlyIndicator', get_object_vars($data)) && null !== ($data->uploadOnlyIndicator ?? null)) {
            $dataArray['UploadOnlyIndicator'] = $data->uploadOnlyIndicator;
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
        return [\ShipStream\Ups\Api\Model\ShipmentDGSignatoryInfo::class => false];
    }
}