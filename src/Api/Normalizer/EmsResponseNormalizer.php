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
class EmsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\EmsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\EmsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\EmsResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('guaranteeSuspended', $data) && \is_int($data['guaranteeSuspended'])) {
            $data['guaranteeSuspended'] = (bool) $data['guaranteeSuspended'];
        }
        if (\array_key_exists('shipDate', $data)) {
            $object->shipDate = $data['shipDate'];
            unset($data['shipDate']);
        }
        if (\array_key_exists('shipTime', $data)) {
            $object->shipTime = $data['shipTime'];
            unset($data['shipTime']);
        }
        if (\array_key_exists('serviceLevel', $data)) {
            $object->serviceLevel = $data['serviceLevel'];
            unset($data['serviceLevel']);
        }
        if (\array_key_exists('billType', $data)) {
            $object->billType = $data['billType'];
            unset($data['billType']);
        }
        if (\array_key_exists('dutyType', $data)) {
            $object->dutyType = $data['dutyType'];
            unset($data['dutyType']);
        }
        if (\array_key_exists('residentialIndicator', $data)) {
            $object->residentialIndicator = $data['residentialIndicator'];
            unset($data['residentialIndicator']);
        }
        if (\array_key_exists('destinationCountryName', $data)) {
            $object->destinationCountryName = $data['destinationCountryName'];
            unset($data['destinationCountryName']);
        }
        if (\array_key_exists('destinationCountryCode', $data)) {
            $object->destinationCountryCode = $data['destinationCountryCode'];
            unset($data['destinationCountryCode']);
        }
        if (\array_key_exists('destinationPostalCode', $data)) {
            $object->destinationPostalCode = $data['destinationPostalCode'];
            unset($data['destinationPostalCode']);
        }
        if (\array_key_exists('destinationPostalCodeLow', $data)) {
            $object->destinationPostalCodeLow = $data['destinationPostalCodeLow'];
            unset($data['destinationPostalCodeLow']);
        }
        if (\array_key_exists('destinationPostalCodeHigh', $data)) {
            $object->destinationPostalCodeHigh = $data['destinationPostalCodeHigh'];
            unset($data['destinationPostalCodeHigh']);
        }
        if (\array_key_exists('destinationStateProvince', $data)) {
            $object->destinationStateProvince = $data['destinationStateProvince'];
            unset($data['destinationStateProvince']);
        }
        if (\array_key_exists('destinationCityName', $data)) {
            $object->destinationCityName = $data['destinationCityName'];
            unset($data['destinationCityName']);
        }
        if (\array_key_exists('originCountryName', $data)) {
            $object->originCountryName = $data['originCountryName'];
            unset($data['originCountryName']);
        }
        if (\array_key_exists('originCountryCode', $data)) {
            $object->originCountryCode = $data['originCountryCode'];
            unset($data['originCountryCode']);
        }
        if (\array_key_exists('originPostalCode', $data)) {
            $object->originPostalCode = $data['originPostalCode'];
            unset($data['originPostalCode']);
        }
        if (\array_key_exists('originPostalCodeLow', $data)) {
            $object->originPostalCodeLow = $data['originPostalCodeLow'];
            unset($data['originPostalCodeLow']);
        }
        if (\array_key_exists('originPostalCodeHigh', $data)) {
            $object->originPostalCodeHigh = $data['originPostalCodeHigh'];
            unset($data['originPostalCodeHigh']);
        }
        if (\array_key_exists('originStateProvince', $data)) {
            $object->originStateProvince = $data['originStateProvince'];
            unset($data['originStateProvince']);
        }
        if (\array_key_exists('originCityName', $data)) {
            $object->originCityName = $data['originCityName'];
            unset($data['originCityName']);
        }
        if (\array_key_exists('weight', $data)) {
            $object->weight = $data['weight'];
            unset($data['weight']);
        }
        if (\array_key_exists('weightUnitOfMeasure', $data)) {
            $object->weightUnitOfMeasure = $data['weightUnitOfMeasure'];
            unset($data['weightUnitOfMeasure']);
        }
        if (\array_key_exists('shipmentContentsValue', $data)) {
            $object->shipmentContentsValue = $data['shipmentContentsValue'];
            unset($data['shipmentContentsValue']);
        }
        if (\array_key_exists('shipmentContentsCurrencyCode', $data)) {
            $object->shipmentContentsCurrencyCode = $data['shipmentContentsCurrencyCode'];
            unset($data['shipmentContentsCurrencyCode']);
        }
        if (\array_key_exists('guaranteeSuspended', $data)) {
            $object->guaranteeSuspended = $data['guaranteeSuspended'];
            unset($data['guaranteeSuspended']);
        }
        if (\array_key_exists('numberOfServices', $data)) {
            $object->numberOfServices = $data['numberOfServices'];
            unset($data['numberOfServices']);
        }
        if (\array_key_exists('services', $data)) {
            $values = [];
            foreach ($data['services'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\Services::class, 'json', $context);
            }
            $object->services = $values;
            unset($data['services']);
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
        $dataArray['shipDate'] = $data->shipDate;
        $dataArray['shipTime'] = $data->shipTime;
        $dataArray['serviceLevel'] = $data->serviceLevel;
        $dataArray['billType'] = $data->billType;
        if (array_key_exists('dutyType', get_object_vars($data)) && null !== ($data->dutyType ?? null)) {
            $dataArray['dutyType'] = $data->dutyType;
        }
        $dataArray['residentialIndicator'] = $data->residentialIndicator;
        $dataArray['destinationCountryName'] = $data->destinationCountryName;
        $dataArray['destinationCountryCode'] = $data->destinationCountryCode;
        if (array_key_exists('destinationPostalCode', get_object_vars($data)) && null !== ($data->destinationPostalCode ?? null)) {
            $dataArray['destinationPostalCode'] = $data->destinationPostalCode;
        }
        if (array_key_exists('destinationPostalCodeLow', get_object_vars($data)) && null !== ($data->destinationPostalCodeLow ?? null)) {
            $dataArray['destinationPostalCodeLow'] = $data->destinationPostalCodeLow;
        }
        if (array_key_exists('destinationPostalCodeHigh', get_object_vars($data)) && null !== ($data->destinationPostalCodeHigh ?? null)) {
            $dataArray['destinationPostalCodeHigh'] = $data->destinationPostalCodeHigh;
        }
        if (array_key_exists('destinationStateProvince', get_object_vars($data)) && null !== ($data->destinationStateProvince ?? null)) {
            $dataArray['destinationStateProvince'] = $data->destinationStateProvince;
        }
        if (array_key_exists('destinationCityName', get_object_vars($data)) && null !== ($data->destinationCityName ?? null)) {
            $dataArray['destinationCityName'] = $data->destinationCityName;
        }
        $dataArray['originCountryName'] = $data->originCountryName;
        $dataArray['originCountryCode'] = $data->originCountryCode;
        if (array_key_exists('originPostalCode', get_object_vars($data)) && null !== ($data->originPostalCode ?? null)) {
            $dataArray['originPostalCode'] = $data->originPostalCode;
        }
        if (array_key_exists('originPostalCodeLow', get_object_vars($data)) && null !== ($data->originPostalCodeLow ?? null)) {
            $dataArray['originPostalCodeLow'] = $data->originPostalCodeLow;
        }
        if (array_key_exists('originPostalCodeHigh', get_object_vars($data)) && null !== ($data->originPostalCodeHigh ?? null)) {
            $dataArray['originPostalCodeHigh'] = $data->originPostalCodeHigh;
        }
        if (array_key_exists('originStateProvince', get_object_vars($data)) && null !== ($data->originStateProvince ?? null)) {
            $dataArray['originStateProvince'] = $data->originStateProvince;
        }
        if (array_key_exists('originCityName', get_object_vars($data)) && null !== ($data->originCityName ?? null)) {
            $dataArray['originCityName'] = $data->originCityName;
        }
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $dataArray['weight'] = $data->weight;
        }
        if (array_key_exists('weightUnitOfMeasure', get_object_vars($data)) && null !== ($data->weightUnitOfMeasure ?? null)) {
            $dataArray['weightUnitOfMeasure'] = $data->weightUnitOfMeasure;
        }
        if (array_key_exists('shipmentContentsValue', get_object_vars($data)) && null !== ($data->shipmentContentsValue ?? null)) {
            $dataArray['shipmentContentsValue'] = $data->shipmentContentsValue;
        }
        if (array_key_exists('shipmentContentsCurrencyCode', get_object_vars($data)) && null !== ($data->shipmentContentsCurrencyCode ?? null)) {
            $dataArray['shipmentContentsCurrencyCode'] = $data->shipmentContentsCurrencyCode;
        }
        $dataArray['guaranteeSuspended'] = $data->guaranteeSuspended;
        $dataArray['numberOfServices'] = $data->numberOfServices;
        if (array_key_exists('services', get_object_vars($data)) && null !== ($data->services ?? null)) {
            $values = [];
            foreach ($data->services as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['services'] = $values;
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
        return [\ShipStream\Ups\Api\Model\EmsResponse::class => false];
    }
}