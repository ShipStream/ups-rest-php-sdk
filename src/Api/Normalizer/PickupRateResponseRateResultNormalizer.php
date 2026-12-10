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
class PickupRateResponseRateResultNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\PickupRateResponseRateResult::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\PickupRateResponseRateResult::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\PickupRateResponseRateResult();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Disclaimer', $data)) {
            $object->disclaimer = $this->denormalizer->denormalize($data['Disclaimer'], \ShipStream\Ups\Api\Model\RateResultDisclaimer::class, 'json', $context);
            unset($data['Disclaimer']);
        }
        if (\array_key_exists('RateType', $data)) {
            $object->rateType = $data['RateType'];
            unset($data['RateType']);
        }
        if (\array_key_exists('CurrencyCode', $data)) {
            $object->currencyCode = $data['CurrencyCode'];
            unset($data['CurrencyCode']);
        }
        if (\array_key_exists('ChargeDetail', $data)) {
            $object->chargeDetail = $this->denormalizer->denormalize($data['ChargeDetail'], \ShipStream\Ups\Api\Model\RateResultChargeDetail::class, 'json', $context);
            unset($data['ChargeDetail']);
        }
        if (\array_key_exists('TaxCharges', $data)) {
            $object->taxCharges = $this->denormalizer->denormalize($data['TaxCharges'], \ShipStream\Ups\Api\Model\RateResultTaxCharges::class, 'json', $context);
            unset($data['TaxCharges']);
        }
        if (\array_key_exists('TotalTax', $data)) {
            $object->totalTax = $data['TotalTax'];
            unset($data['TotalTax']);
        }
        if (\array_key_exists('GrandTotalOfAllCharge', $data)) {
            $object->grandTotalOfAllCharge = $data['GrandTotalOfAllCharge'];
            unset($data['GrandTotalOfAllCharge']);
        }
        if (\array_key_exists('GrandTotalOfAllIncentedCharge', $data)) {
            $object->grandTotalOfAllIncentedCharge = $data['GrandTotalOfAllIncentedCharge'];
            unset($data['GrandTotalOfAllIncentedCharge']);
        }
        if (\array_key_exists('PreTaxTotalCharge', $data)) {
            $object->preTaxTotalCharge = $data['PreTaxTotalCharge'];
            unset($data['PreTaxTotalCharge']);
        }
        if (\array_key_exists('PreTaxTotalIncentedCharge', $data)) {
            $object->preTaxTotalIncentedCharge = $data['PreTaxTotalIncentedCharge'];
            unset($data['PreTaxTotalIncentedCharge']);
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
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $normalized = $this->normalizer->normalize($data->disclaimer, 'json', $context);
            $dataArray['Disclaimer'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('rateType', get_object_vars($data)) && null !== ($data->rateType ?? null)) {
            $dataArray['RateType'] = $data->rateType;
        }
        $dataArray['CurrencyCode'] = $data->currencyCode;
        if (array_key_exists('chargeDetail', get_object_vars($data)) && null !== ($data->chargeDetail ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->chargeDetail, 'json', $context);
            $dataArray['ChargeDetail'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('taxCharges', get_object_vars($data)) && null !== ($data->taxCharges ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->taxCharges, 'json', $context);
            $dataArray['TaxCharges'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('totalTax', get_object_vars($data)) && null !== ($data->totalTax ?? null)) {
            $dataArray['TotalTax'] = $data->totalTax;
        }
        if (array_key_exists('grandTotalOfAllCharge', get_object_vars($data)) && null !== ($data->grandTotalOfAllCharge ?? null)) {
            $dataArray['GrandTotalOfAllCharge'] = $data->grandTotalOfAllCharge;
        }
        if (array_key_exists('grandTotalOfAllIncentedCharge', get_object_vars($data)) && null !== ($data->grandTotalOfAllIncentedCharge ?? null)) {
            $dataArray['GrandTotalOfAllIncentedCharge'] = $data->grandTotalOfAllIncentedCharge;
        }
        if (array_key_exists('preTaxTotalCharge', get_object_vars($data)) && null !== ($data->preTaxTotalCharge ?? null)) {
            $dataArray['PreTaxTotalCharge'] = $data->preTaxTotalCharge;
        }
        if (array_key_exists('preTaxTotalIncentedCharge', get_object_vars($data)) && null !== ($data->preTaxTotalIncentedCharge ?? null)) {
            $dataArray['PreTaxTotalIncentedCharge'] = $data->preTaxTotalIncentedCharge;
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
        return [\ShipStream\Ups\Api\Model\PickupRateResponseRateResult::class => false];
    }
}