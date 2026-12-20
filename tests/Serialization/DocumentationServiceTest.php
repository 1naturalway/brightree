<?php

namespace Brightree\Tests\Serialization;

use Brightree\Enums\AdditionalPARType;
use Brightree\Enums\PARLoadChildrenBitFlags;
use Brightree\Enums\PARStatus;
use Brightree\Services\BaseService;
use Brightree\Services\DocumentationService;
use Brightree\Tests\TestCase;
use Brightree\Types\PAR;
use Brightree\Types\PARGeneralInfo;
use Brightree\Types\PARPurchaseQuantityLimitInfo;

/**
 * What a prior authorization request looks like on the wire.
 *
 * A PAR number that does not arrive is a claim denied weeks later, with
 * nothing in between to say why. So each of these reads the request ext-soap
 * really builds from Brightree's own schema.
 */
final class DocumentationServiceTest extends TestCase {
  private function service(): DocumentationService {
    $service = new DocumentationService([]);
    $service->wsdl_path = $this->wsdl('DocumentationService');

    return $service;
  }

  public function testCreatingAParSendsTheNumberTheDatesTheStatusAndOurKey(): void {
    $par = new PAR();
    $par->ExternalID = 'our-key-1';
    $par->PARGeneralInfo = new PARGeneralInfo();
    $par->PARGeneralInfo->PARNumber = 'AUTH-100';
    $par->PARGeneralInfo->PARInitialDate = '2027-01-01T00:00:00';
    $par->PARGeneralInfo->PARexpirationDate = '2027-12-31T00:00:00';
    $par->PARGeneralInfo->PARStatus = PARStatus::Active;

    $xml = $this->capture($this->service(), static fn(BaseService $s): mixed => $s->pARCreateFromPatient(4321, $par));

    $this->assertSame(['4321'], $this->textContentsOf($xml, 'PatientBrightreeID'));
    $this->assertSame(['our-key-1'], $this->textContentsOf($xml, 'ExternalID'));
    $this->assertSame(['AUTH-100'], $this->textContentsOf($xml, 'PARNumber'));
    $this->assertSame(['2027-01-01T00:00:00'], $this->textContentsOf($xml, 'PARInitialDate'));
    $this->assertSame(['2027-12-31T00:00:00'], $this->textContentsOf($xml, 'PARexpirationDate'));
    $this->assertSame(['Active'], $this->textContentsOf($xml, 'PARStatus'));
  }

  /**
   * An untouched PAR carries four empty lists and a dozen unset fields. Sent
   * as nils or empty collections, they would read as instructions.
   */
  public function testCreatingAParSendsNothingThatWasNotSet(): void {
    $par = new PAR();
    $par->PARGeneralInfo = new PARGeneralInfo();
    $par->PARGeneralInfo->PARNumber = 'AUTH-100';

    $xml = $this->capture($this->service(), static fn(BaseService $s): mixed => $s->pARCreateFromPatient(4321, $par));

    $this->assertSame(0, substr_count($xml, 'xsi:nil="true"'));

    foreach (['PARItemInfo', 'PARPurchaseLimitInfo', 'PARTaskInfo', 'PARTemplateItemInfo', 'PatientPayor', 'PARStatus', 'BrightreeID'] as $unset) {
      $this->assertSame(0, $this->elementCount($xml, $unset), $unset . ' was never set and should not be sent.');
    }
  }

  public function testAPurchaseLimitSendsTheProcedureCodeAndTheApprovedQuantity(): void {
    $limit = new PARPurchaseQuantityLimitInfo();
    $limit->Procedurecode = 'E0603';
    $limit->ApprovedQty = 2;

    $xml = $this->capture($this->service(), static fn(BaseService $s): mixed => $s->pARAddPurchaseLimit(55, $limit));

    $this->assertSame(['55'], $this->textContentsOf($xml, 'PARBrightreeID'));
    $this->assertSame(['E0603'], $this->textContentsOf($xml, 'Procedurecode'));
    $this->assertSame(['2'], $this->textContentsOf($xml, 'ApprovedQty'));
    $this->assertSame(0, $this->elementCount($xml, 'UsedQty'), 'A quantity that was not set must not be sent as zero.');
  }

  /**
   * Zero is a quantity. A used count corrected back to nothing has to arrive.
   */
  public function testAQuantityOfZeroIsSent(): void {
    $limit = new PARPurchaseQuantityLimitInfo();
    $limit->UsedQty = 0;

    $xml = $this->capture($this->service(), static fn(BaseService $s): mixed => $s->pARUpdatePurchaseLimit(55, 7, $limit));

    $this->assertSame(['7'], $this->textContentsOf($xml, 'PurchaseLimitBrightreeID'));
    $this->assertSame(['0'], $this->textContentsOf($xml, 'UsedQty'));
  }

  public function testTheLoadFlagIsSentAsItsValueFromACaseOrAString(): void {
    $fromCase = $this->capture(
        $this->service(),
        static fn(BaseService $s): mixed => $s->pARFetchByExternalID('our-key-1', PARLoadChildrenBitFlags::LoadQTYLimits)
    );
    $fromString = $this->capture(
        $this->service(),
        static fn(BaseService $s): mixed => $s->pARFetchByExternalID('our-key-1', 'LoadQTYLimits')
    );

    $this->assertSame(['our-key-1'], $this->textContentsOf($fromCase, 'ExternalID'));
    $this->assertSame(['LoadQTYLimits'], $this->textContentsOf($fromCase, 'PARLoadChildrenBitMask'));
    $this->assertSame(['LoadQTYLimits'], $this->textContentsOf($fromString, 'PARLoadChildrenBitMask'));
  }

  public function testLinkingASalesOrderItemSendsTheItemTheParAndWhichParItIs(): void {
    $xml = $this->capture(
        $this->service(),
        static fn(BaseService $s): mixed => $s->salesOrderItemLinkToPAR(900, 55, AdditionalPARType::None)
    );

    $this->assertSame(['900'], $this->textContentsOf($xml, 'SalesOrderBrightreeDetailID'));
    $this->assertSame(['55'], $this->textContentsOf($xml, 'PARBrightreeID'));
    $this->assertSame(['None'], $this->textContentsOf($xml, 'AdditionalPARType'));
  }

  /**
   * Brightree's schema misspells this parameter. Spelled correctly it is not
   * in the schema, and ext-soap drops what the schema does not name.
   */
  public function testTheTemplateLinkKeepsTheSchemasOwnSpelling(): void {
    $xml = $this->capture(
        $this->service(),
        static fn(BaseService $s): mixed => $s->salesOrderTemplateItemLinkToPAR(900, 55, AdditionalPARType::None)
    );

    $this->assertSame(['900'], $this->textContentsOf($xml, 'SalesOrderTemaplateBrightreeDetailID'));
  }

  public function testTheComplianceStreamIsEncodedOnce(): void {
    $xml = $this->capture($this->service(), static fn(BaseService $s): mixed => $s->setParticipantComplianceDate('abc'));

    $this->assertSame([base64_encode('abc')], $this->textContentsOf($xml, 'stream'));
  }
}
