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
class TimeInTransitRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\TimeInTransitRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\TimeInTransitRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\TimeInTransitRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('weight', $data) && \is_int($data['weight'])) {
            $data['weight'] = (float) $data['weight'];
        }
        if (\array_key_exists('shipmentContentsValue', $data) && \is_int($data['shipmentContentsValue'])) {
            $data['shipmentContentsValue'] = (float) $data['shipmentContentsValue'];
        }
        if (\array_key_exists('avvFlag', $data) && \is_int($data['avvFlag'])) {
            $data['avvFlag'] = (bool) $data['avvFlag'];
        }
        if (\array_key_exists('returnUnfilterdServices', $data) && \is_int($data['returnUnfilterdServices'])) {
            $data['returnUnfilterdServices'] = (bool) $data['returnUnfilterdServices'];
        }
        if (\array_key_exists('originCountryCode', $data)) {
            $object->originCountryCode = $data['originCountryCode'];
            unset($data['originCountryCode']);
        }
        if (\array_key_exists('originStateProvince', $data)) {
            $object->originStateProvince = $data['originStateProvince'];
            unset($data['originStateProvince']);
        }
        if (\array_key_exists('originCityName', $data)) {
            $object->originCityName = $data['originCityName'];
            unset($data['originCityName']);
        }
        if (\array_key_exists('originTownName', $data)) {
            $object->originTownName = $data['originTownName'];
            unset($data['originTownName']);
        }
        if (\array_key_exists('originPostalCode', $data)) {
            $object->originPostalCode = $data['originPostalCode'];
            unset($data['originPostalCode']);
        }
        if (\array_key_exists('destinationCountryCode', $data)) {
            $object->destinationCountryCode = $data['destinationCountryCode'];
            unset($data['destinationCountryCode']);
        }
        if (\array_key_exists('destinationStateProvince', $data)) {
            $object->destinationStateProvince = $data['destinationStateProvince'];
            unset($data['destinationStateProvince']);
        }
        if (\array_key_exists('destinationCityName', $data)) {
            $object->destinationCityName = $data['destinationCityName'];
            unset($data['destinationCityName']);
        }
        if (\array_key_exists('destinationTownName', $data)) {
            $object->destinationTownName = $data['destinationTownName'];
            unset($data['destinationTownName']);
        }
        if (\array_key_exists('destinationPostalCode', $data)) {
            $object->destinationPostalCode = $data['destinationPostalCode'];
            unset($data['destinationPostalCode']);
        }
        if (\array_key_exists('residentialIndicator', $data)) {
            $object->residentialIndicator = $data['residentialIndicator'];
            unset($data['residentialIndicator']);
        }
        if (\array_key_exists('shipDate', $data)) {
            $object->shipDate = $data['shipDate'];
            unset($data['shipDate']);
        }
        if (\array_key_exists('shipTime', $data)) {
            $object->shipTime = $data['shipTime'];
            unset($data['shipTime']);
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
        if (\array_key_exists('billType', $data)) {
            $object->billType = $data['billType'];
            unset($data['billType']);
        }
        if (\array_key_exists('avvFlag', $data)) {
            $object->avvFlag = $data['avvFlag'];
            unset($data['avvFlag']);
        }
        if (\array_key_exists('numberOfPackages', $data)) {
            $object->numberOfPackages = $data['numberOfPackages'];
            unset($data['numberOfPackages']);
        }
        if (\array_key_exists('dropOffAtFacilityIndicator', $data)) {
            $object->dropOffAtFacilityIndicator = $data['dropOffAtFacilityIndicator'];
            unset($data['dropOffAtFacilityIndicator']);
        }
        if (\array_key_exists('holdForPickupIndicator', $data)) {
            $object->holdForPickupIndicator = $data['holdForPickupIndicator'];
            unset($data['holdForPickupIndicator']);
        }
        if (\array_key_exists('returnUnfilterdServices', $data)) {
            $object->returnUnfilterdServices = $data['returnUnfilterdServices'];
            unset($data['returnUnfilterdServices']);
        }
        if (\array_key_exists('maxList', $data)) {
            $object->maxList = $data['maxList'];
            unset($data['maxList']);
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
        $dataArray['originCountryCode'] = $data->originCountryCode;
        if (array_key_exists('originStateProvince', get_object_vars($data)) && null !== ($data->originStateProvince ?? null)) {
            $dataArray['originStateProvince'] = $data->originStateProvince;
        }
        if (array_key_exists('originCityName', get_object_vars($data)) && null !== ($data->originCityName ?? null)) {
            $dataArray['originCityName'] = $data->originCityName;
        }
        if (array_key_exists('originTownName', get_object_vars($data)) && null !== ($data->originTownName ?? null)) {
            $dataArray['originTownName'] = $data->originTownName;
        }
        if (array_key_exists('originPostalCode', get_object_vars($data)) && null !== ($data->originPostalCode ?? null)) {
            $dataArray['originPostalCode'] = $data->originPostalCode;
        }
        if (array_key_exists('destinationCountryCode', get_object_vars($data)) && null !== ($data->destinationCountryCode ?? null)) {
            $dataArray['destinationCountryCode'] = $data->destinationCountryCode;
        }
        if (array_key_exists('destinationStateProvince', get_object_vars($data)) && null !== ($data->destinationStateProvince ?? null)) {
            $dataArray['destinationStateProvince'] = $data->destinationStateProvince;
        }
        if (array_key_exists('destinationCityName', get_object_vars($data)) && null !== ($data->destinationCityName ?? null)) {
            $dataArray['destinationCityName'] = $data->destinationCityName;
        }
        if (array_key_exists('destinationTownName', get_object_vars($data)) && null !== ($data->destinationTownName ?? null)) {
            $dataArray['destinationTownName'] = $data->destinationTownName;
        }
        if (array_key_exists('destinationPostalCode', get_object_vars($data)) && null !== ($data->destinationPostalCode ?? null)) {
            $dataArray['destinationPostalCode'] = $data->destinationPostalCode;
        }
        if (array_key_exists('residentialIndicator', get_object_vars($data)) && null !== ($data->residentialIndicator ?? null)) {
            $dataArray['residentialIndicator'] = $data->residentialIndicator;
        }
        if (array_key_exists('shipDate', get_object_vars($data)) && null !== ($data->shipDate ?? null)) {
            $dataArray['shipDate'] = $data->shipDate;
        }
        if (array_key_exists('shipTime', get_object_vars($data)) && null !== ($data->shipTime ?? null)) {
            $dataArray['shipTime'] = $data->shipTime;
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
        if (array_key_exists('billType', get_object_vars($data)) && null !== ($data->billType ?? null)) {
            $dataArray['billType'] = $data->billType;
        }
        if (array_key_exists('avvFlag', get_object_vars($data)) && null !== ($data->avvFlag ?? null)) {
            $dataArray['avvFlag'] = $data->avvFlag;
        }
        if (array_key_exists('numberOfPackages', get_object_vars($data)) && null !== ($data->numberOfPackages ?? null)) {
            $dataArray['numberOfPackages'] = $data->numberOfPackages;
        }
        if (array_key_exists('dropOffAtFacilityIndicator', get_object_vars($data)) && null !== ($data->dropOffAtFacilityIndicator ?? null)) {
            $dataArray['dropOffAtFacilityIndicator'] = $data->dropOffAtFacilityIndicator;
        }
        if (array_key_exists('holdForPickupIndicator', get_object_vars($data)) && null !== ($data->holdForPickupIndicator ?? null)) {
            $dataArray['holdForPickupIndicator'] = $data->holdForPickupIndicator;
        }
        if (array_key_exists('returnUnfilterdServices', get_object_vars($data)) && null !== ($data->returnUnfilterdServices ?? null)) {
            $dataArray['returnUnfilterdServices'] = $data->returnUnfilterdServices;
        }
        if (array_key_exists('maxList', get_object_vars($data)) && null !== ($data->maxList ?? null)) {
            $dataArray['maxList'] = $data->maxList;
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
        return [\ShipStream\Ups\Api\Model\TimeInTransitRequest::class => false];
    }
}