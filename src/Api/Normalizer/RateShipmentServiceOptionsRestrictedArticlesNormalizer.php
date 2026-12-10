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
class RateShipmentServiceOptionsRestrictedArticlesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsRestrictedArticles::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsRestrictedArticles::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\RateShipmentServiceOptionsRestrictedArticles();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('AlcoholicBeveragesIndicator', $data)) {
            $object->alcoholicBeveragesIndicator = $data['AlcoholicBeveragesIndicator'];
            unset($data['AlcoholicBeveragesIndicator']);
        }
        if (\array_key_exists('DiagnosticSpecimensIndicator', $data)) {
            $object->diagnosticSpecimensIndicator = $data['DiagnosticSpecimensIndicator'];
            unset($data['DiagnosticSpecimensIndicator']);
        }
        if (\array_key_exists('PerishablesIndicator', $data)) {
            $object->perishablesIndicator = $data['PerishablesIndicator'];
            unset($data['PerishablesIndicator']);
        }
        if (\array_key_exists('PlantsIndicator', $data)) {
            $object->plantsIndicator = $data['PlantsIndicator'];
            unset($data['PlantsIndicator']);
        }
        if (\array_key_exists('SeedsIndicator', $data)) {
            $object->seedsIndicator = $data['SeedsIndicator'];
            unset($data['SeedsIndicator']);
        }
        if (\array_key_exists('SpecialExceptionsIndicator', $data)) {
            $object->specialExceptionsIndicator = $data['SpecialExceptionsIndicator'];
            unset($data['SpecialExceptionsIndicator']);
        }
        if (\array_key_exists('TobaccoIndicator', $data)) {
            $object->tobaccoIndicator = $data['TobaccoIndicator'];
            unset($data['TobaccoIndicator']);
        }
        if (\array_key_exists('ECigarettesIndicator', $data)) {
            $object->eCigarettesIndicator = $data['ECigarettesIndicator'];
            unset($data['ECigarettesIndicator']);
        }
        if (\array_key_exists('HempCBDIndicator', $data)) {
            $object->hempCBDIndicator = $data['HempCBDIndicator'];
            unset($data['HempCBDIndicator']);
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
        if (array_key_exists('alcoholicBeveragesIndicator', get_object_vars($data)) && null !== ($data->alcoholicBeveragesIndicator ?? null)) {
            $dataArray['AlcoholicBeveragesIndicator'] = $data->alcoholicBeveragesIndicator;
        }
        if (array_key_exists('diagnosticSpecimensIndicator', get_object_vars($data)) && null !== ($data->diagnosticSpecimensIndicator ?? null)) {
            $dataArray['DiagnosticSpecimensIndicator'] = $data->diagnosticSpecimensIndicator;
        }
        if (array_key_exists('perishablesIndicator', get_object_vars($data)) && null !== ($data->perishablesIndicator ?? null)) {
            $dataArray['PerishablesIndicator'] = $data->perishablesIndicator;
        }
        if (array_key_exists('plantsIndicator', get_object_vars($data)) && null !== ($data->plantsIndicator ?? null)) {
            $dataArray['PlantsIndicator'] = $data->plantsIndicator;
        }
        if (array_key_exists('seedsIndicator', get_object_vars($data)) && null !== ($data->seedsIndicator ?? null)) {
            $dataArray['SeedsIndicator'] = $data->seedsIndicator;
        }
        if (array_key_exists('specialExceptionsIndicator', get_object_vars($data)) && null !== ($data->specialExceptionsIndicator ?? null)) {
            $dataArray['SpecialExceptionsIndicator'] = $data->specialExceptionsIndicator;
        }
        if (array_key_exists('tobaccoIndicator', get_object_vars($data)) && null !== ($data->tobaccoIndicator ?? null)) {
            $dataArray['TobaccoIndicator'] = $data->tobaccoIndicator;
        }
        if (array_key_exists('eCigarettesIndicator', get_object_vars($data)) && null !== ($data->eCigarettesIndicator ?? null)) {
            $dataArray['ECigarettesIndicator'] = $data->eCigarettesIndicator;
        }
        if (array_key_exists('hempCBDIndicator', get_object_vars($data)) && null !== ($data->hempCBDIndicator ?? null)) {
            $dataArray['HempCBDIndicator'] = $data->hempCBDIndicator;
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
        return [\ShipStream\Ups\Api\Model\RateShipmentServiceOptionsRestrictedArticles::class => false];
    }
}