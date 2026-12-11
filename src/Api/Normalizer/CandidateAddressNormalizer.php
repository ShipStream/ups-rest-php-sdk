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
class CandidateAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\CandidateAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\CandidateAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\CandidateAddress();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('countryName', $data)) {
            $object->countryName = $data['countryName'];
            unset($data['countryName']);
        }
        if (\array_key_exists('countryCode', $data)) {
            $object->countryCode = $data['countryCode'];
            unset($data['countryCode']);
        }
        if (\array_key_exists('stateProvince', $data)) {
            $object->stateProvince = $data['stateProvince'];
            unset($data['stateProvince']);
        }
        if (\array_key_exists('city', $data)) {
            $object->city = $data['city'];
            unset($data['city']);
        }
        if (\array_key_exists('town', $data)) {
            $object->town = $data['town'];
            unset($data['town']);
        }
        if (\array_key_exists('postalCode', $data)) {
            $object->postalCode = $data['postalCode'];
            unset($data['postalCode']);
        }
        if (\array_key_exists('postalCodeLow', $data)) {
            $object->postalCodeLow = $data['postalCodeLow'];
            unset($data['postalCodeLow']);
        }
        if (\array_key_exists('postalCodeHigh', $data)) {
            $object->postalCodeHigh = $data['postalCodeHigh'];
            unset($data['postalCodeHigh']);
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
        $dataArray['countryName'] = $data->countryName;
        if (array_key_exists('countryCode', get_object_vars($data)) && null !== ($data->countryCode ?? null)) {
            $dataArray['countryCode'] = $data->countryCode;
        }
        if (array_key_exists('stateProvince', get_object_vars($data)) && null !== ($data->stateProvince ?? null)) {
            $dataArray['stateProvince'] = $data->stateProvince;
        }
        if (array_key_exists('city', get_object_vars($data)) && null !== ($data->city ?? null)) {
            $dataArray['city'] = $data->city;
        }
        if (array_key_exists('town', get_object_vars($data)) && null !== ($data->town ?? null)) {
            $dataArray['town'] = $data->town;
        }
        if (array_key_exists('postalCode', get_object_vars($data)) && null !== ($data->postalCode ?? null)) {
            $dataArray['postalCode'] = $data->postalCode;
        }
        if (array_key_exists('postalCodeLow', get_object_vars($data)) && null !== ($data->postalCodeLow ?? null)) {
            $dataArray['postalCodeLow'] = $data->postalCodeLow;
        }
        if (array_key_exists('postalCodeHigh', get_object_vars($data)) && null !== ($data->postalCodeHigh ?? null)) {
            $dataArray['postalCodeHigh'] = $data->postalCodeHigh;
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
        return [\ShipStream\Ups\Api\Model\CandidateAddress::class => false];
    }
}