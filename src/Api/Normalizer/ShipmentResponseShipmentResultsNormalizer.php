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
class ShipmentResponseShipmentResultsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentResponseShipmentResults::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentResponseShipmentResults::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentResponseShipmentResults();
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
            $values = [];
            foreach ($data['Disclaimer'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \ShipStream\Ups\Api\Model\ShipmentResultsDisclaimer::class, 'json', $context);
            }
            $object->disclaimer = $values;
            unset($data['Disclaimer']);
        }
        if (\array_key_exists('ShipmentCharges', $data)) {
            $object->shipmentCharges = $this->denormalizer->denormalize($data['ShipmentCharges'], \ShipStream\Ups\Api\Model\ShipmentResultsShipmentCharges::class, 'json', $context);
            unset($data['ShipmentCharges']);
        }
        if (\array_key_exists('NegotiatedRateCharges', $data) && $data['NegotiatedRateCharges'] !== null) {
            $object->negotiatedRateCharges = $this->denormalizer->denormalize($data['NegotiatedRateCharges'], \ShipStream\Ups\Api\Model\ShipmentResultsNegotiatedRateCharges::class, 'json', $context);
            unset($data['NegotiatedRateCharges']);
        }
        elseif (\array_key_exists('NegotiatedRateCharges', $data)) {
            $object->negotiatedRateCharges = null;
            unset($data['NegotiatedRateCharges']);
        }
        if (\array_key_exists('FRSShipmentData', $data) && $data['FRSShipmentData'] !== null) {
            $object->fRSShipmentData = $this->denormalizer->denormalize($data['FRSShipmentData'], \ShipStream\Ups\Api\Model\ShipmentResultsFRSShipmentData::class, 'json', $context);
            unset($data['FRSShipmentData']);
        }
        elseif (\array_key_exists('FRSShipmentData', $data)) {
            $object->fRSShipmentData = null;
            unset($data['FRSShipmentData']);
        }
        if (\array_key_exists('RatingMethod', $data) && $data['RatingMethod'] !== null) {
            $object->ratingMethod = $data['RatingMethod'];
            unset($data['RatingMethod']);
        }
        elseif (\array_key_exists('RatingMethod', $data)) {
            $object->ratingMethod = null;
            unset($data['RatingMethod']);
        }
        if (\array_key_exists('BillableWeightCalculationMethod', $data) && $data['BillableWeightCalculationMethod'] !== null) {
            $object->billableWeightCalculationMethod = $data['BillableWeightCalculationMethod'];
            unset($data['BillableWeightCalculationMethod']);
        }
        elseif (\array_key_exists('BillableWeightCalculationMethod', $data)) {
            $object->billableWeightCalculationMethod = null;
            unset($data['BillableWeightCalculationMethod']);
        }
        if (\array_key_exists('BillingWeight', $data)) {
            $object->billingWeight = $this->denormalizer->denormalize($data['BillingWeight'], \ShipStream\Ups\Api\Model\ShipmentResultsBillingWeight::class, 'json', $context);
            unset($data['BillingWeight']);
        }
        if (\array_key_exists('ShipmentIdentificationNumber', $data) && $data['ShipmentIdentificationNumber'] !== null) {
            $object->shipmentIdentificationNumber = $data['ShipmentIdentificationNumber'];
            unset($data['ShipmentIdentificationNumber']);
        }
        elseif (\array_key_exists('ShipmentIdentificationNumber', $data)) {
            $object->shipmentIdentificationNumber = null;
            unset($data['ShipmentIdentificationNumber']);
        }
        if (\array_key_exists('MIDualReturnShipmentKey', $data) && $data['MIDualReturnShipmentKey'] !== null) {
            $object->mIDualReturnShipmentKey = $data['MIDualReturnShipmentKey'];
            unset($data['MIDualReturnShipmentKey']);
        }
        elseif (\array_key_exists('MIDualReturnShipmentKey', $data)) {
            $object->mIDualReturnShipmentKey = null;
            unset($data['MIDualReturnShipmentKey']);
        }
        if (\array_key_exists('BarCodeImage', $data) && $data['BarCodeImage'] !== null) {
            $object->barCodeImage = $data['BarCodeImage'];
            unset($data['BarCodeImage']);
        }
        elseif (\array_key_exists('BarCodeImage', $data)) {
            $object->barCodeImage = null;
            unset($data['BarCodeImage']);
        }
        if (\array_key_exists('PackageResults', $data) && $data['PackageResults'] !== null) {
            $values_1 = [];
            foreach ($data['PackageResults'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\ShipmentResultsPackageResults::class, 'json', $context);
            }
            $object->packageResults = $values_1;
            unset($data['PackageResults']);
        }
        elseif (\array_key_exists('PackageResults', $data)) {
            $object->packageResults = null;
            unset($data['PackageResults']);
        }
        if (\array_key_exists('ControlLogReceipt', $data) && $data['ControlLogReceipt'] !== null) {
            $values_2 = [];
            foreach ($data['ControlLogReceipt'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \ShipStream\Ups\Api\Model\ShipmentResultsControlLogReceipt::class, 'json', $context);
            }
            $object->controlLogReceipt = $values_2;
            unset($data['ControlLogReceipt']);
        }
        elseif (\array_key_exists('ControlLogReceipt', $data)) {
            $object->controlLogReceipt = null;
            unset($data['ControlLogReceipt']);
        }
        if (\array_key_exists('Form', $data) && $data['Form'] !== null) {
            $object->form = $this->denormalizer->denormalize($data['Form'], \ShipStream\Ups\Api\Model\ShipmentResultsForm::class, 'json', $context);
            unset($data['Form']);
        }
        elseif (\array_key_exists('Form', $data)) {
            $object->form = null;
            unset($data['Form']);
        }
        if (\array_key_exists('CODTurnInPage', $data) && $data['CODTurnInPage'] !== null) {
            $object->cODTurnInPage = $this->denormalizer->denormalize($data['CODTurnInPage'], \ShipStream\Ups\Api\Model\ShipmentResultsCODTurnInPage::class, 'json', $context);
            unset($data['CODTurnInPage']);
        }
        elseif (\array_key_exists('CODTurnInPage', $data)) {
            $object->cODTurnInPage = null;
            unset($data['CODTurnInPage']);
        }
        if (\array_key_exists('HighValueReport', $data) && $data['HighValueReport'] !== null) {
            $object->highValueReport = $this->denormalizer->denormalize($data['HighValueReport'], \ShipStream\Ups\Api\Model\ShipmentResultsHighValueReport::class, 'json', $context);
            unset($data['HighValueReport']);
        }
        elseif (\array_key_exists('HighValueReport', $data)) {
            $object->highValueReport = null;
            unset($data['HighValueReport']);
        }
        if (\array_key_exists('LabelURL', $data) && $data['LabelURL'] !== null) {
            $object->labelURL = $data['LabelURL'];
            unset($data['LabelURL']);
        }
        elseif (\array_key_exists('LabelURL', $data)) {
            $object->labelURL = null;
            unset($data['LabelURL']);
        }
        if (\array_key_exists('LocalLanguageLabelURL', $data) && $data['LocalLanguageLabelURL'] !== null) {
            $object->localLanguageLabelURL = $data['LocalLanguageLabelURL'];
            unset($data['LocalLanguageLabelURL']);
        }
        elseif (\array_key_exists('LocalLanguageLabelURL', $data)) {
            $object->localLanguageLabelURL = null;
            unset($data['LocalLanguageLabelURL']);
        }
        if (\array_key_exists('ReceiptURL', $data) && $data['ReceiptURL'] !== null) {
            $object->receiptURL = $data['ReceiptURL'];
            unset($data['ReceiptURL']);
        }
        elseif (\array_key_exists('ReceiptURL', $data)) {
            $object->receiptURL = null;
            unset($data['ReceiptURL']);
        }
        if (\array_key_exists('LocalLanguageReceiptURL', $data) && $data['LocalLanguageReceiptURL'] !== null) {
            $object->localLanguageReceiptURL = $data['LocalLanguageReceiptURL'];
            unset($data['LocalLanguageReceiptURL']);
        }
        elseif (\array_key_exists('LocalLanguageReceiptURL', $data)) {
            $object->localLanguageReceiptURL = null;
            unset($data['LocalLanguageReceiptURL']);
        }
        if (\array_key_exists('DGPaperImage', $data) && $data['DGPaperImage'] !== null) {
            $values_3 = [];
            foreach ($data['DGPaperImage'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->dGPaperImage = $values_3;
            unset($data['DGPaperImage']);
        }
        elseif (\array_key_exists('DGPaperImage', $data)) {
            $object->dGPaperImage = null;
            unset($data['DGPaperImage']);
        }
        if (\array_key_exists('MasterCartonID', $data) && $data['MasterCartonID'] !== null) {
            $object->masterCartonID = $data['MasterCartonID'];
            unset($data['MasterCartonID']);
        }
        elseif (\array_key_exists('MasterCartonID', $data)) {
            $object->masterCartonID = null;
            unset($data['MasterCartonID']);
        }
        if (\array_key_exists('RoarRatedIndicator', $data) && $data['RoarRatedIndicator'] !== null) {
            $object->roarRatedIndicator = $data['RoarRatedIndicator'];
            unset($data['RoarRatedIndicator']);
        }
        elseif (\array_key_exists('RoarRatedIndicator', $data)) {
            $object->roarRatedIndicator = null;
            unset($data['RoarRatedIndicator']);
        }
        foreach ($data as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('disclaimer', get_object_vars($data)) && null !== ($data->disclaimer ?? null)) {
            $values = [];
            foreach ($data->disclaimer as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['Disclaimer'] = $values;
        }
        if (array_key_exists('shipmentCharges', get_object_vars($data)) && null !== ($data->shipmentCharges ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->shipmentCharges, 'json', $context);
            $dataArray['ShipmentCharges'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('negotiatedRateCharges', get_object_vars($data)) && null !== ($data->negotiatedRateCharges ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->negotiatedRateCharges, 'json', $context);
            $dataArray['NegotiatedRateCharges'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('fRSShipmentData', get_object_vars($data)) && null !== ($data->fRSShipmentData ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->fRSShipmentData, 'json', $context);
            $dataArray['FRSShipmentData'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('ratingMethod', get_object_vars($data)) && null !== ($data->ratingMethod ?? null)) {
            $dataArray['RatingMethod'] = $data->ratingMethod;
        }
        if (array_key_exists('billableWeightCalculationMethod', get_object_vars($data)) && null !== ($data->billableWeightCalculationMethod ?? null)) {
            $dataArray['BillableWeightCalculationMethod'] = $data->billableWeightCalculationMethod;
        }
        $normalized_4 = $data->billingWeight === null ? null : $this->normalizer->normalize($data->billingWeight, 'json', $context);
        $dataArray['BillingWeight'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (array_key_exists('shipmentIdentificationNumber', get_object_vars($data)) && null !== ($data->shipmentIdentificationNumber ?? null)) {
            $dataArray['ShipmentIdentificationNumber'] = $data->shipmentIdentificationNumber;
        }
        if (array_key_exists('mIDualReturnShipmentKey', get_object_vars($data)) && null !== ($data->mIDualReturnShipmentKey ?? null)) {
            $dataArray['MIDualReturnShipmentKey'] = $data->mIDualReturnShipmentKey;
        }
        if (array_key_exists('barCodeImage', get_object_vars($data)) && null !== ($data->barCodeImage ?? null)) {
            $dataArray['BarCodeImage'] = $data->barCodeImage;
        }
        if (array_key_exists('packageResults', get_object_vars($data)) && null !== ($data->packageResults ?? null)) {
            $values_1 = [];
            foreach ($data->packageResults as $value_1) {
                $normalized_5 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['PackageResults'] = $values_1;
        }
        if (array_key_exists('controlLogReceipt', get_object_vars($data)) && null !== ($data->controlLogReceipt ?? null)) {
            $values_2 = [];
            foreach ($data->controlLogReceipt as $value_2) {
                $normalized_6 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
            }
            $dataArray['ControlLogReceipt'] = $values_2;
        }
        if (array_key_exists('form', get_object_vars($data)) && null !== ($data->form ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->form, 'json', $context);
            $dataArray['Form'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('cODTurnInPage', get_object_vars($data)) && null !== ($data->cODTurnInPage ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->cODTurnInPage, 'json', $context);
            $dataArray['CODTurnInPage'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('highValueReport', get_object_vars($data)) && null !== ($data->highValueReport ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->highValueReport, 'json', $context);
            $dataArray['HighValueReport'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('labelURL', get_object_vars($data)) && null !== ($data->labelURL ?? null)) {
            $dataArray['LabelURL'] = $data->labelURL;
        }
        if (array_key_exists('localLanguageLabelURL', get_object_vars($data)) && null !== ($data->localLanguageLabelURL ?? null)) {
            $dataArray['LocalLanguageLabelURL'] = $data->localLanguageLabelURL;
        }
        if (array_key_exists('receiptURL', get_object_vars($data)) && null !== ($data->receiptURL ?? null)) {
            $dataArray['ReceiptURL'] = $data->receiptURL;
        }
        if (array_key_exists('localLanguageReceiptURL', get_object_vars($data)) && null !== ($data->localLanguageReceiptURL ?? null)) {
            $dataArray['LocalLanguageReceiptURL'] = $data->localLanguageReceiptURL;
        }
        if (array_key_exists('dGPaperImage', get_object_vars($data)) && null !== ($data->dGPaperImage ?? null)) {
            $values_3 = [];
            foreach ($data->dGPaperImage as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['DGPaperImage'] = $values_3;
        }
        if (array_key_exists('masterCartonID', get_object_vars($data)) && null !== ($data->masterCartonID ?? null)) {
            $dataArray['MasterCartonID'] = $data->masterCartonID;
        }
        if (array_key_exists('roarRatedIndicator', get_object_vars($data)) && null !== ($data->roarRatedIndicator ?? null)) {
            $dataArray['RoarRatedIndicator'] = $data->roarRatedIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ShipmentResponseShipmentResults::class => false];
    }
}