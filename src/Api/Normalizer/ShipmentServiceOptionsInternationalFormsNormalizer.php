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
class ShipmentServiceOptionsInternationalFormsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ShipStream\Ups\Api\Model\ShipmentServiceOptionsInternationalForms::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ShipStream\Ups\Api\Model\ShipmentServiceOptionsInternationalForms::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ShipStream\Ups\Api\Model\ShipmentServiceOptionsInternationalForms();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('FormType', $data)) {
            $values = [];
            foreach ($data['FormType'] as $value) {
                $values[] = $value;
            }
            $object->formType = $values;
            unset($data['FormType']);
        }
        if (\array_key_exists('UserCreatedForm', $data)) {
            $object->userCreatedForm = $this->denormalizer->denormalize($data['UserCreatedForm'], \ShipStream\Ups\Api\Model\InternationalFormsUserCreatedForm::class, 'json', $context);
            unset($data['UserCreatedForm']);
        }
        if (\array_key_exists('UPSPremiumCareForm', $data)) {
            $object->uPSPremiumCareForm = $this->denormalizer->denormalize($data['UPSPremiumCareForm'], \ShipStream\Ups\Api\Model\InternationalFormsUPSPremiumCareForm::class, 'json', $context);
            unset($data['UPSPremiumCareForm']);
        }
        if (\array_key_exists('CN22Form', $data)) {
            $object->cN22Form = $this->denormalizer->denormalize($data['CN22Form'], \ShipStream\Ups\Api\Model\InternationalFormsCN22Form::class, 'json', $context);
            unset($data['CN22Form']);
        }
        if (\array_key_exists('AdditionalDocumentIndicator', $data)) {
            $object->additionalDocumentIndicator = $data['AdditionalDocumentIndicator'];
            unset($data['AdditionalDocumentIndicator']);
        }
        if (\array_key_exists('FormGroupIdName', $data)) {
            $object->formGroupIdName = $data['FormGroupIdName'];
            unset($data['FormGroupIdName']);
        }
        if (\array_key_exists('EEIFilingOption', $data)) {
            $object->eEIFilingOption = $this->denormalizer->denormalize($data['EEIFilingOption'], \ShipStream\Ups\Api\Model\InternationalFormsEEIFilingOption::class, 'json', $context);
            unset($data['EEIFilingOption']);
        }
        if (\array_key_exists('Contacts', $data)) {
            $object->contacts = $this->denormalizer->denormalize($data['Contacts'], \ShipStream\Ups\Api\Model\InternationalFormsContacts::class, 'json', $context);
            unset($data['Contacts']);
        }
        if (\array_key_exists('Product', $data) && $data['Product'] !== null) {
            $values_1 = [];
            foreach ($data['Product'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \ShipStream\Ups\Api\Model\InternationalFormsProduct::class, 'json', $context);
            }
            $object->product = $values_1;
            unset($data['Product']);
        }
        elseif (\array_key_exists('Product', $data)) {
            $object->product = null;
            unset($data['Product']);
        }
        if (\array_key_exists('InvoiceNumber', $data)) {
            $object->invoiceNumber = $data['InvoiceNumber'];
            unset($data['InvoiceNumber']);
        }
        if (\array_key_exists('InvoiceDate', $data)) {
            $object->invoiceDate = $data['InvoiceDate'];
            unset($data['InvoiceDate']);
        }
        if (\array_key_exists('PurchaseOrderNumber', $data)) {
            $object->purchaseOrderNumber = $data['PurchaseOrderNumber'];
            unset($data['PurchaseOrderNumber']);
        }
        if (\array_key_exists('TermsOfShipment', $data)) {
            $object->termsOfShipment = $data['TermsOfShipment'];
            unset($data['TermsOfShipment']);
        }
        if (\array_key_exists('ReasonForExport', $data)) {
            $object->reasonForExport = $data['ReasonForExport'];
            unset($data['ReasonForExport']);
        }
        if (\array_key_exists('Comments', $data)) {
            $object->comments = $data['Comments'];
            unset($data['Comments']);
        }
        if (\array_key_exists('DeclarationStatement', $data)) {
            $object->declarationStatement = $data['DeclarationStatement'];
            unset($data['DeclarationStatement']);
        }
        if (\array_key_exists('Discount', $data)) {
            $object->discount = $this->denormalizer->denormalize($data['Discount'], \ShipStream\Ups\Api\Model\InternationalFormsDiscount::class, 'json', $context);
            unset($data['Discount']);
        }
        if (\array_key_exists('FreightCharges', $data)) {
            $object->freightCharges = $this->denormalizer->denormalize($data['FreightCharges'], \ShipStream\Ups\Api\Model\InternationalFormsFreightCharges::class, 'json', $context);
            unset($data['FreightCharges']);
        }
        if (\array_key_exists('InsuranceCharges', $data)) {
            $object->insuranceCharges = $this->denormalizer->denormalize($data['InsuranceCharges'], \ShipStream\Ups\Api\Model\InternationalFormsInsuranceCharges::class, 'json', $context);
            unset($data['InsuranceCharges']);
        }
        if (\array_key_exists('OtherCharges', $data)) {
            $object->otherCharges = $this->denormalizer->denormalize($data['OtherCharges'], \ShipStream\Ups\Api\Model\InternationalFormsOtherCharges::class, 'json', $context);
            unset($data['OtherCharges']);
        }
        if (\array_key_exists('CurrencyCode', $data)) {
            $object->currencyCode = $data['CurrencyCode'];
            unset($data['CurrencyCode']);
        }
        if (\array_key_exists('BlanketPeriod', $data)) {
            $object->blanketPeriod = $this->denormalizer->denormalize($data['BlanketPeriod'], \ShipStream\Ups\Api\Model\InternationalFormsBlanketPeriod::class, 'json', $context);
            unset($data['BlanketPeriod']);
        }
        if (\array_key_exists('ExportDate', $data)) {
            $object->exportDate = $data['ExportDate'];
            unset($data['ExportDate']);
        }
        if (\array_key_exists('ExportingCarrier', $data)) {
            $object->exportingCarrier = $data['ExportingCarrier'];
            unset($data['ExportingCarrier']);
        }
        if (\array_key_exists('CarrierID', $data)) {
            $object->carrierID = $data['CarrierID'];
            unset($data['CarrierID']);
        }
        if (\array_key_exists('InBondCode', $data)) {
            $object->inBondCode = $data['InBondCode'];
            unset($data['InBondCode']);
        }
        if (\array_key_exists('EntryNumber', $data)) {
            $object->entryNumber = $data['EntryNumber'];
            unset($data['EntryNumber']);
        }
        if (\array_key_exists('PointOfOrigin', $data)) {
            $object->pointOfOrigin = $data['PointOfOrigin'];
            unset($data['PointOfOrigin']);
        }
        if (\array_key_exists('PointOfOriginType', $data)) {
            $object->pointOfOriginType = $data['PointOfOriginType'];
            unset($data['PointOfOriginType']);
        }
        if (\array_key_exists('ModeOfTransport', $data)) {
            $object->modeOfTransport = $data['ModeOfTransport'];
            unset($data['ModeOfTransport']);
        }
        if (\array_key_exists('PortOfExport', $data)) {
            $object->portOfExport = $data['PortOfExport'];
            unset($data['PortOfExport']);
        }
        if (\array_key_exists('PortOfUnloading', $data)) {
            $object->portOfUnloading = $data['PortOfUnloading'];
            unset($data['PortOfUnloading']);
        }
        if (\array_key_exists('LoadingPier', $data)) {
            $object->loadingPier = $data['LoadingPier'];
            unset($data['LoadingPier']);
        }
        if (\array_key_exists('PartiesToTransaction', $data)) {
            $object->partiesToTransaction = $data['PartiesToTransaction'];
            unset($data['PartiesToTransaction']);
        }
        if (\array_key_exists('RoutedExportTransactionIndicator', $data)) {
            $object->routedExportTransactionIndicator = $data['RoutedExportTransactionIndicator'];
            unset($data['RoutedExportTransactionIndicator']);
        }
        if (\array_key_exists('ContainerizedIndicator', $data)) {
            $object->containerizedIndicator = $data['ContainerizedIndicator'];
            unset($data['ContainerizedIndicator']);
        }
        if (\array_key_exists('OverridePaperlessIndicator', $data)) {
            $object->overridePaperlessIndicator = $data['OverridePaperlessIndicator'];
            unset($data['OverridePaperlessIndicator']);
        }
        if (\array_key_exists('ShipperMemo', $data)) {
            $object->shipperMemo = $data['ShipperMemo'];
            unset($data['ShipperMemo']);
        }
        if (\array_key_exists('HazardousMaterialsIndicator', $data)) {
            $object->hazardousMaterialsIndicator = $data['HazardousMaterialsIndicator'];
            unset($data['HazardousMaterialsIndicator']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = null;
        if (null !== $data->formType) {
            $values = [];
            foreach ($data->formType as $value) {
                $values[] = $value;
            }
        }
        $dataArray['FormType'] = $values;
        if (array_key_exists('userCreatedForm', get_object_vars($data)) && null !== ($data->userCreatedForm ?? null)) {
            $normalized = $this->normalizer->normalize($data->userCreatedForm, 'json', $context);
            $dataArray['UserCreatedForm'] = \is_iterable($normalized) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('uPSPremiumCareForm', get_object_vars($data)) && null !== ($data->uPSPremiumCareForm ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->uPSPremiumCareForm, 'json', $context);
            $dataArray['UPSPremiumCareForm'] = \is_iterable($normalized_1) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('cN22Form', get_object_vars($data)) && null !== ($data->cN22Form ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->cN22Form, 'json', $context);
            $dataArray['CN22Form'] = \is_iterable($normalized_2) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('additionalDocumentIndicator', get_object_vars($data)) && null !== ($data->additionalDocumentIndicator ?? null)) {
            $dataArray['AdditionalDocumentIndicator'] = $data->additionalDocumentIndicator;
        }
        if (array_key_exists('formGroupIdName', get_object_vars($data)) && null !== ($data->formGroupIdName ?? null)) {
            $dataArray['FormGroupIdName'] = $data->formGroupIdName;
        }
        if (array_key_exists('eEIFilingOption', get_object_vars($data)) && null !== ($data->eEIFilingOption ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->eEIFilingOption, 'json', $context);
            $dataArray['EEIFilingOption'] = \is_iterable($normalized_3) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('contacts', get_object_vars($data)) && null !== ($data->contacts ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->contacts, 'json', $context);
            $dataArray['Contacts'] = \is_iterable($normalized_4) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        $values_1 = null;
        if (null !== $data->product) {
            $values_1 = [];
            foreach ($data->product as $value_1) {
                $normalized_5 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_5) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
        }
        $dataArray['Product'] = $values_1;
        if (array_key_exists('invoiceNumber', get_object_vars($data)) && null !== ($data->invoiceNumber ?? null)) {
            $dataArray['InvoiceNumber'] = $data->invoiceNumber;
        }
        if (array_key_exists('invoiceDate', get_object_vars($data)) && null !== ($data->invoiceDate ?? null)) {
            $dataArray['InvoiceDate'] = $data->invoiceDate;
        }
        if (array_key_exists('purchaseOrderNumber', get_object_vars($data)) && null !== ($data->purchaseOrderNumber ?? null)) {
            $dataArray['PurchaseOrderNumber'] = $data->purchaseOrderNumber;
        }
        if (array_key_exists('termsOfShipment', get_object_vars($data)) && null !== ($data->termsOfShipment ?? null)) {
            $dataArray['TermsOfShipment'] = $data->termsOfShipment;
        }
        if (array_key_exists('reasonForExport', get_object_vars($data)) && null !== ($data->reasonForExport ?? null)) {
            $dataArray['ReasonForExport'] = $data->reasonForExport;
        }
        if (array_key_exists('comments', get_object_vars($data)) && null !== ($data->comments ?? null)) {
            $dataArray['Comments'] = $data->comments;
        }
        if (array_key_exists('declarationStatement', get_object_vars($data)) && null !== ($data->declarationStatement ?? null)) {
            $dataArray['DeclarationStatement'] = $data->declarationStatement;
        }
        if (array_key_exists('discount', get_object_vars($data)) && null !== ($data->discount ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->discount, 'json', $context);
            $dataArray['Discount'] = \is_iterable($normalized_6) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('freightCharges', get_object_vars($data)) && null !== ($data->freightCharges ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->freightCharges, 'json', $context);
            $dataArray['FreightCharges'] = \is_iterable($normalized_7) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('insuranceCharges', get_object_vars($data)) && null !== ($data->insuranceCharges ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->insuranceCharges, 'json', $context);
            $dataArray['InsuranceCharges'] = \is_iterable($normalized_8) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('otherCharges', get_object_vars($data)) && null !== ($data->otherCharges ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->otherCharges, 'json', $context);
            $dataArray['OtherCharges'] = \is_iterable($normalized_9) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('currencyCode', get_object_vars($data)) && null !== ($data->currencyCode ?? null)) {
            $dataArray['CurrencyCode'] = $data->currencyCode;
        }
        if (array_key_exists('blanketPeriod', get_object_vars($data)) && null !== ($data->blanketPeriod ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->blanketPeriod, 'json', $context);
            $dataArray['BlanketPeriod'] = \is_iterable($normalized_10) ? new \ShipStream\Ups\Api\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('exportDate', get_object_vars($data)) && null !== ($data->exportDate ?? null)) {
            $dataArray['ExportDate'] = $data->exportDate;
        }
        if (array_key_exists('exportingCarrier', get_object_vars($data)) && null !== ($data->exportingCarrier ?? null)) {
            $dataArray['ExportingCarrier'] = $data->exportingCarrier;
        }
        if (array_key_exists('carrierID', get_object_vars($data)) && null !== ($data->carrierID ?? null)) {
            $dataArray['CarrierID'] = $data->carrierID;
        }
        if (array_key_exists('inBondCode', get_object_vars($data)) && null !== ($data->inBondCode ?? null)) {
            $dataArray['InBondCode'] = $data->inBondCode;
        }
        if (array_key_exists('entryNumber', get_object_vars($data)) && null !== ($data->entryNumber ?? null)) {
            $dataArray['EntryNumber'] = $data->entryNumber;
        }
        if (array_key_exists('pointOfOrigin', get_object_vars($data)) && null !== ($data->pointOfOrigin ?? null)) {
            $dataArray['PointOfOrigin'] = $data->pointOfOrigin;
        }
        if (array_key_exists('pointOfOriginType', get_object_vars($data)) && null !== ($data->pointOfOriginType ?? null)) {
            $dataArray['PointOfOriginType'] = $data->pointOfOriginType;
        }
        if (array_key_exists('modeOfTransport', get_object_vars($data)) && null !== ($data->modeOfTransport ?? null)) {
            $dataArray['ModeOfTransport'] = $data->modeOfTransport;
        }
        if (array_key_exists('portOfExport', get_object_vars($data)) && null !== ($data->portOfExport ?? null)) {
            $dataArray['PortOfExport'] = $data->portOfExport;
        }
        if (array_key_exists('portOfUnloading', get_object_vars($data)) && null !== ($data->portOfUnloading ?? null)) {
            $dataArray['PortOfUnloading'] = $data->portOfUnloading;
        }
        if (array_key_exists('loadingPier', get_object_vars($data)) && null !== ($data->loadingPier ?? null)) {
            $dataArray['LoadingPier'] = $data->loadingPier;
        }
        if (array_key_exists('partiesToTransaction', get_object_vars($data)) && null !== ($data->partiesToTransaction ?? null)) {
            $dataArray['PartiesToTransaction'] = $data->partiesToTransaction;
        }
        if (array_key_exists('routedExportTransactionIndicator', get_object_vars($data)) && null !== ($data->routedExportTransactionIndicator ?? null)) {
            $dataArray['RoutedExportTransactionIndicator'] = $data->routedExportTransactionIndicator;
        }
        if (array_key_exists('containerizedIndicator', get_object_vars($data)) && null !== ($data->containerizedIndicator ?? null)) {
            $dataArray['ContainerizedIndicator'] = $data->containerizedIndicator;
        }
        if (array_key_exists('overridePaperlessIndicator', get_object_vars($data)) && null !== ($data->overridePaperlessIndicator ?? null)) {
            $dataArray['OverridePaperlessIndicator'] = $data->overridePaperlessIndicator;
        }
        if (array_key_exists('shipperMemo', get_object_vars($data)) && null !== ($data->shipperMemo ?? null)) {
            $dataArray['ShipperMemo'] = $data->shipperMemo;
        }
        if (array_key_exists('hazardousMaterialsIndicator', get_object_vars($data)) && null !== ($data->hazardousMaterialsIndicator ?? null)) {
            $dataArray['HazardousMaterialsIndicator'] = $data->hazardousMaterialsIndicator;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ShipStream\Ups\Api\Model\ShipmentServiceOptionsInternationalForms::class => false];
    }
}