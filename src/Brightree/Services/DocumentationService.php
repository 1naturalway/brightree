<?php

namespace Brightree\Services;

use Brightree\Enums\AdditionalPARType;
use Brightree\Enums\CMNLoadChildrenBitFlags;
use Brightree\Enums\PARLoadChildrenBitFlags;
use Brightree\Types\CMN;
use Brightree\Types\CMNDetail;
use Brightree\Types\CMNFrequencyDtl;
use Brightree\Types\CMNSearchRequest;
use Brightree\Types\CMNSortParameter;
use Brightree\Types\CMNTask;
use Brightree\Types\PAR;
use Brightree\Types\PARPurchaseQuantityLimitInfo;
use Brightree\Types\PARSearchRequest;
use Brightree\Types\PARSortParameter;
use Brightree\Types\PARTaskFullInfo;

/**
 * Certificates of medical necessity (CMNs) and prior authorization requests
 * (PARs): creating and updating them, and linking either to the items of a
 * sales order.
 *
 * Not DocumentManagementService. That one stores scanned documents and happens
 * to live under the same DocumentationService path on Brightree's host.
 */
class DocumentationService extends BaseService {
  public function __construct(array $params) {
    $this->params = $params;
    $this->wsdl_path = "https://webservices.brightree.net/v0100-2602/DocumentationService/DocumentationService.svc?singleWsdl";
  }

  public function cMNCreateFromPatient(?int $PatientBrightreeID = null, ?int $CMNFormBrightreeID = null): mixed {
    return $this->apiCall('CMNCreateFromPatient', [
      'PatientBrightreeID' => $PatientBrightreeID,
      'CMNFormBrightreeID' => $CMNFormBrightreeID
    ]);
  }

  public function cMNDetailCreate(?int $CMNBrightreeID = null, ?CMNDetail $CMNDetailItem = null): mixed {
    return $this->apiCall('CMNDetailCreate', [
      'CMNBrightreeID' => $CMNBrightreeID,
      'CMNDetailItem' => $CMNDetailItem
    ]);
  }

  public function cMNDetailDelete(?int $CMNDetailBrightreeID = null): mixed {
    return $this->apiCall('CMNDetailDelete', ['CMNDetailBrightreeID' => $CMNDetailBrightreeID]);
  }

  public function cMNDetailUpdate(?int $CMNBrightreeID = null, ?int $CMNDetailBrightreeID = null, ?CMNDetail $CMNDetailItem = null): mixed {
    return $this->apiCall('CMNDetailUpdate', [
      'CMNBrightreeID' => $CMNBrightreeID,
      'CMNDetailBrightreeID' => $CMNDetailBrightreeID,
      'CMNDetailItem' => $CMNDetailItem
    ]);
  }

  public function cMNFetchByBrightreeID(?int $BrightreeID = null, CMNLoadChildrenBitFlags|string|null $CMNLoadChildrenBitMask = null): mixed {
    return $this->apiCall('CMNFetchByBrightreeID', [
      'BrightreeID' => $BrightreeID,
      'CMNLoadChildrenBitMask' => $CMNLoadChildrenBitMask
    ]);
  }

  public function cMNFetchByExternalID(?string $ExternalID = null, CMNLoadChildrenBitFlags|string|null $CMNLoadChildrenBitMask = null): mixed {
    return $this->apiCall('CMNFetchByExternalID', [
      'ExternalID' => $ExternalID,
      'CMNLoadChildrenBitMask' => $CMNLoadChildrenBitMask
    ]);
  }

  public function cMNFetchByPatientBrightreeID(?int $PatientBrightreeID = null, CMNLoadChildrenBitFlags|string|null $CMNLoadChildrenBitMask = null): mixed {
    return $this->apiCall('CMNFetchByPatientBrightreeID', [
      'PatientBrightreeID' => $PatientBrightreeID,
      'CMNLoadChildrenBitMask' => $CMNLoadChildrenBitMask
    ]);
  }

  public function cMNFetchBySalesOrderBrightreeID(?int $SalesOrderBrightreeID = null, CMNLoadChildrenBitFlags|string|null $CMNLoadChildrenBitMask = null): mixed {
    return $this->apiCall('CMNFetchBySalesOrderBrightreeID', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'CMNLoadChildrenBitMask' => $CMNLoadChildrenBitMask
    ]);
  }

  public function cMNFrequencyFetchbyBrightreeID(?int $BrightreeID = null): mixed {
    return $this->apiCall('CMNFrequencyFetchbyBrightreeID', ['BrightreeID' => $BrightreeID]);
  }

  public function cMNFrequencyUpdate(?int $BrightreeID = null, ?int $BrightreeDtlID = null, ?CMNFrequencyDtl $CMNItemFrequency = null): mixed {
    return $this->apiCall('CMNFrequencyUpdate', [
      'BrightreeID' => $BrightreeID,
      'BrightreeDtlID' => $BrightreeDtlID,
      'CMNItemFrequency' => $CMNItemFrequency
    ]);
  }

  public function cMNLog(?int $BrightreeID = null): mixed {
    return $this->apiCall('CMNLog', ['BrightreeID' => $BrightreeID]);
  }

  public function cMNPreview(?int $BrightreeID = null, ?bool $IncludeCMNCoverLetter = null): mixed {
    return $this->apiCall('CMNPreview', [
      'BrightreeID' => $BrightreeID,
      'IncludeCMNCoverLetter' => $IncludeCMNCoverLetter
    ]);
  }

  public function cMNPrint(?int $BrightreeID = null, ?bool $IncludeCMNCoverLetter = null): mixed {
    return $this->apiCall('CMNPrint', [
      'BrightreeID' => $BrightreeID,
      'IncludeCMNCoverLetter' => $IncludeCMNCoverLetter
    ]);
  }

  public function cMNQuestionAnswerConfiguration(?int $CMNFormBrightreeID = null): mixed {
    return $this->apiCall('CMNQuestionAnswerConfiguration', ['CMNFormBrightreeID' => $CMNFormBrightreeID]);
  }

  public function cMNReasonFetchAll(): mixed {
    return $this->apiCall('CMNReasonFetchAll', []);
  }

  public function cMNRenew(?int $BrightreeID = null): mixed {
    return $this->apiCall('CMNRenew', ['BrightreeID' => $BrightreeID]);
  }

  public function cMNRevise(?int $BrightreeID = null): mixed {
    return $this->apiCall('CMNRevise', ['BrightreeID' => $BrightreeID]);
  }

  /**
   * @param CMNSortParameter[]|null $sortRequest
   */
  public function cMNSearch(?CMNSearchRequest $searchRequest = null, ?array $sortRequest = null, ?int $pageSize = null, ?int $page = null): mixed {
    return $this->apiCall('CMNSearch', [
      'searchRequest' => $searchRequest,
      'sortRequest' => $sortRequest,
      'pageSize' => $pageSize,
      'page' => $page
    ]);
  }

  public function cMNTaskCreate(?int $CMNBrightreeID = null, ?CMNTask $CMNTaskItem = null): mixed {
    return $this->apiCall('CMNTaskCreate', [
      'CMNBrightreeID' => $CMNBrightreeID,
      'CMNTaskItem' => $CMNTaskItem
    ]);
  }

  public function cMNTaskUpdate(?int $CMNBrightreeID = null, ?CMNTask $CMNTaskItem = null): mixed {
    return $this->apiCall('CMNTaskUpdate', [
      'CMNBrightreeID' => $CMNBrightreeID,
      'CMNTaskItem' => $CMNTaskItem
    ]);
  }

  public function cMNUpdate(?int $BrightreeID = null, ?CMN $CMN = null): mixed {
    return $this->apiCall('CMNUpdate', [
      'BrightreeID' => $BrightreeID,
      'CMN' => $CMN
    ]);
  }

  /**
   * One call per procedure code.
   */
  public function pARAddPurchaseLimit(?int $PARBrightreeID = null, ?PARPurchaseQuantityLimitInfo $PurchaseLimit = null): mixed {
    return $this->apiCall('PARAddPurchaseLimit', [
      'PARBrightreeID' => $PARBrightreeID,
      'PurchaseLimit' => $PurchaseLimit
    ]);
  }

  /**
   * PARGeneralInfo->PatientPayor names which of the patient's payors the PAR is
   * for. Set ExternalID to your own key and the PAR can be looked up again with
   * pARFetchByExternalID() before a create is retried.
   */
  public function pARCreateFromPatient(?int $PatientBrightreeID = null, ?PAR $PAR = null): mixed {
    return $this->apiCall('PARCreateFromPatient', [
      'PatientBrightreeID' => $PatientBrightreeID,
      'PAR' => $PAR
    ]);
  }

  public function pARDelete(?int $BrightreeID = null): mixed {
    return $this->apiCall('PARDelete', ['BrightreeID' => $BrightreeID]);
  }

  public function pARFetchByBrightreeID(?int $BrightreeID = null, PARLoadChildrenBitFlags|string|null $PARLoadChildrenBitMask = null): mixed {
    return $this->apiCall('PARFetchByBrightreeID', [
      'BrightreeID' => $BrightreeID,
      'PARLoadChildrenBitMask' => $PARLoadChildrenBitMask
    ]);
  }

  public function pARFetchByExternalID(?string $ExternalID = null, PARLoadChildrenBitFlags|string|null $PARLoadChildrenBitMask = null): mixed {
    return $this->apiCall('PARFetchByExternalID', [
      'ExternalID' => $ExternalID,
      'PARLoadChildrenBitMask' => $PARLoadChildrenBitMask
    ]);
  }

  public function pARFetchByPatientBrightreeID(?int $PatientBrightreeID = null, PARLoadChildrenBitFlags|string|null $PARLoadChildrenBitMask = null): mixed {
    return $this->apiCall('PARFetchByPatientBrightreeID', [
      'PatientBrightreeID' => $PatientBrightreeID,
      'PARLoadChildrenBitMask' => $PARLoadChildrenBitMask
    ]);
  }

  public function pARFetchBySalesOrderBrightreeID(?int $BrightreeID = null, PARLoadChildrenBitFlags|string|null $PARLoadChildrenBitMask = null): mixed {
    return $this->apiCall('PARFetchBySalesOrderBrightreeID', [
      'BrightreeID' => $BrightreeID,
      'PARLoadChildrenBitMask' => $PARLoadChildrenBitMask
    ]);
  }

  public function pARFetchBySalesOrderTemplateBrightreeID(?int $BrightreeID = null, PARLoadChildrenBitFlags|string|null $PARLoadChildrenBitMask = null): mixed {
    return $this->apiCall('PARFetchBySalesOrderTemplateBrightreeID', [
      'BrightreeID' => $BrightreeID,
      'PARLoadChildrenBitMask' => $PARLoadChildrenBitMask
    ]);
  }

  public function pARLog(?int $BrightreeID = null): mixed {
    return $this->apiCall('PARLog', ['BrightreeID' => $BrightreeID]);
  }

  public function pARRenew(?int $BrightreeID = null): mixed {
    return $this->apiCall('PARRenew', ['BrightreeID' => $BrightreeID]);
  }

  /**
   * @param PARSortParameter[]|null $sortRequest
   */
  public function pARSearch(?PARSearchRequest $searchRequest = null, ?array $sortRequest = null, ?int $pageSize = null, ?int $page = null): mixed {
    return $this->apiCall('PARSearch', [
      'searchRequest' => $searchRequest,
      'sortRequest' => $sortRequest,
      'pageSize' => $pageSize,
      'page' => $page
    ]);
  }

  public function pARTaskCreate(?int $PARBrightreeID = null, ?PARTaskFullInfo $PARTaskItem = null): mixed {
    return $this->apiCall('PARTaskCreate', [
      'PARBrightreeID' => $PARBrightreeID,
      'PARTaskItem' => $PARTaskItem
    ]);
  }

  public function pARTaskFetchByPARBrightreeID(?int $PARBrightreeID = null): mixed {
    return $this->apiCall('PARTaskFetchByPARBrightreeID', ['PARBrightreeID' => $PARBrightreeID]);
  }

  public function pARTaskReasonFetchAll(): mixed {
    return $this->apiCall('PARTaskReasonFetchAll', []);
  }

  public function pARTaskUpdate(?int $PARBrightreeID = null, ?int $BrightreeID = null, ?PARTaskFullInfo $PARTaskItem = null): mixed {
    return $this->apiCall('PARTaskUpdate', [
      'PARBrightreeID' => $PARBrightreeID,
      'BrightreeID' => $BrightreeID,
      'PARTaskItem' => $PARTaskItem
    ]);
  }

  public function pARUpdate(?int $BrightreeID = null, ?PAR $PAR = null): mixed {
    return $this->apiCall('PARUpdate', [
      'BrightreeID' => $BrightreeID,
      'PAR' => $PAR
    ]);
  }

  public function pARUpdatePurchaseLimit(?int $PARBrightreeID = null, ?int $PurchaseLimitBrightreeID = null, ?PARPurchaseQuantityLimitInfo $PurchaseLimit = null): mixed {
    return $this->apiCall('PARUpdatePurchaseLimit', [
      'PARBrightreeID' => $PARBrightreeID,
      'PurchaseLimitBrightreeID' => $PurchaseLimitBrightreeID,
      'PurchaseLimit' => $PurchaseLimit
    ]);
  }

  public function salesOrderItemLinkCMN(?int $SalesOrderItemBrightreeID = null, ?int $CMNBrightreeID = null, ?bool $blnAdditionalCMN = null, ?int $CMNFormBrightreeID = null): mixed {
    return $this->apiCall('SalesOrderItemLinkCMN', [
      'SalesOrderItemBrightreeID' => $SalesOrderItemBrightreeID,
      'CMNBrightreeID' => $CMNBrightreeID,
      'blnAdditionalCMN' => $blnAdditionalCMN,
      'CMNFormBrightreeID' => $CMNFormBrightreeID
    ]);
  }

  public function salesOrderItemLinkNewCMN(?int $SalesOrderItemBrightreeID = null, ?bool $blnAdditionalCMN = null, ?int $CMNFormBrightreeID = null): mixed {
    return $this->apiCall('SalesOrderItemLinkNewCMN', [
      'SalesOrderItemBrightreeID' => $SalesOrderItemBrightreeID,
      'blnAdditionalCMN' => $blnAdditionalCMN,
      'CMNFormBrightreeID' => $CMNFormBrightreeID
    ]);
  }

  public function salesOrderItemLinkToNewPAR(?int $SalesOrderBrightreeDetailID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderItemLinkToNewPAR', [
      'SalesOrderBrightreeDetailID' => $SalesOrderBrightreeDetailID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderItemLinkToPAR(?int $SalesOrderBrightreeDetailID = null, ?int $PARBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderItemLinkToPAR', [
      'SalesOrderBrightreeDetailID' => $SalesOrderBrightreeDetailID,
      'PARBrightreeID' => $PARBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderItemsLinkCMN(?int $SalesOrderBrightreeID = null, ?int $CMNBrightreeID = null, ?bool $blnAdditionalCMN = null, ?int $CMNFormBrightreeID = null): mixed {
    return $this->apiCall('SalesOrderItemsLinkCMN', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'CMNBrightreeID' => $CMNBrightreeID,
      'blnAdditionalCMN' => $blnAdditionalCMN,
      'CMNFormBrightreeID' => $CMNFormBrightreeID
    ]);
  }

  public function salesOrderItemsLinkNewCMN(?int $SalesOrderBrightreeID = null, ?bool $blnAdditionalCMN = null, ?int $CMNFormBrightreeID = null): mixed {
    return $this->apiCall('SalesOrderItemsLinkNewCMN', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'blnAdditionalCMN' => $blnAdditionalCMN,
      'CMNFormBrightreeID' => $CMNFormBrightreeID
    ]);
  }

  public function salesOrderItemsLinkToNewPAR(?int $SalesOrderBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderItemsLinkToNewPAR', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderItemsLinkToPAR(?int $SalesOrderBrightreeID = null, ?int $PARBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderItemsLinkToPAR', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'PARBrightreeID' => $PARBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderItemsUnlinkCMN(?int $SalesOrderBrightreeID = null, ?bool $blnAdditionalCMN = null): mixed {
    return $this->apiCall('SalesOrderItemsUnlinkCMN', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'blnAdditionalCMN' => $blnAdditionalCMN
    ]);
  }

  public function salesOrderItemsUnlinkPAR(?int $SalesOrderBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderItemsUnlinkPAR', [
      'SalesOrderBrightreeID' => $SalesOrderBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderItemUnlinkCMN(?int $SalesOrderItemBrightreeID = null, ?bool $blnAdditionalCMN = null): mixed {
    return $this->apiCall('SalesOrderItemUnlinkCMN', [
      'SalesOrderItemBrightreeID' => $SalesOrderItemBrightreeID,
      'blnAdditionalCMN' => $blnAdditionalCMN
    ]);
  }

  public function salesOrderItemUnlinkPAR(?int $SalesOrderBrightreeDetailID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderItemUnlinkPAR', [
      'SalesOrderBrightreeDetailID' => $SalesOrderBrightreeDetailID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  /**
   * The schema spells the first parameter SalesOrderTemaplateBrightreeDetailID.
   * It is sent that way; corrected, the value would be dropped on the wire.
   */
  public function salesOrderTemplateItemLinkToPAR(?int $SalesOrderTemaplateBrightreeDetailID = null, ?int $PARBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderTemplateItemLinkToPAR', [
      'SalesOrderTemaplateBrightreeDetailID' => $SalesOrderTemaplateBrightreeDetailID,
      'PARBrightreeID' => $PARBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  /**
   * The schema spells the first parameter SalesOrderTemaplateBrightreeID.
   * It is sent that way; corrected, the value would be dropped on the wire.
   */
  public function salesOrderTemplateItemsLinkToPAR(?int $SalesOrderTemaplateBrightreeID = null, ?int $PARBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderTemplateItemsLinkToPAR', [
      'SalesOrderTemaplateBrightreeID' => $SalesOrderTemaplateBrightreeID,
      'PARBrightreeID' => $PARBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderTemplateItemsUnlinkPAR(?int $SalesOrderTemplateBrightreeID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderTemplateItemsUnlinkPAR', [
      'SalesOrderTemplateBrightreeID' => $SalesOrderTemplateBrightreeID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  public function salesOrderTemplateItemUnlinkPAR(?int $SalesOrderTemplateBrightreeDetailID = null, AdditionalPARType|string|null $AdditionalPARType = null): mixed {
    return $this->apiCall('SalesOrderTemplateItemUnlinkPAR', [
      'SalesOrderTemplateBrightreeDetailID' => $SalesOrderTemplateBrightreeDetailID,
      'AdditionalPARType' => $AdditionalPARType
    ]);
  }

  /**
   * @param string|null $stream The RAW bytes. SoapClient base64-encodes them for
   *        the schema's StreamBody element, so do not encode them yourself.
   */
  public function setParticipantComplianceDate(?string $stream = null): mixed {
    return $this->apiCall('SetParticipantComplianceDate', ['stream' => $stream]);
  }
}
