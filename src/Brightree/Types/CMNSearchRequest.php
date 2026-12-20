<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;

/**
 * Generated from the CMNSearchRequest type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNSearchRequest {
  public ?LookupValue $Branch = null;

  public ?LookupValue $BranchGroup = null;

  public ?LookupValue $CMNForm = null;

  public ?bool $CMNHasBeenFaxed = null;

  public ?bool $CMNHasBeenPrinted = null;

  public ?LookupValue $CMNStatus = null;

  public ?LookupValue $CMNType = null;

  public ?int $DoctorBrightreeID = null;

  public ?string $ExpirationDateEnd = null;

  public ?string $ExpirationDateStart = null;

  public ?string $ExternalID = null;

  public ?bool $FaxCMNRequested = null;

  public ?LookupValue $FaxReason = null;

  public ?LookupValue $FaxStatus = null;

  public ?LookupValue $FaxedBy = null;

  public ?string $FaxedDateEnd = null;

  public ?string $FaxedDateStart = null;

  public ?string $InitialDateEnd = null;

  public ?string $InitialDateStart = null;

  public ?bool $IsAutoRenewal = null;

  public ?LookupValue $LastPrintFaxedBy = null;

  public ?string $LastPrintFaxedDateEnd = null;

  public ?string $LastPrintFaxedDateStart = null;

  public ?LookupValue $LoggedBy = null;

  public ?int $PatientBrightreeID = null;

  public ?string $PatientExternalID = null;

  public ?int $PayorBrightreeID = null;

  public ?bool $PrintCMNRequested = null;

  public ?LookupValue $PrintedBy = null;

  public ?string $PrintedDateEnd = null;

  public ?string $PrintedDateStart = null;

  public ?string $RecertificationDateEnd = null;

  public ?string $RecertificationDateStart = null;

  public ?string $RevisedDateEnd = null;

  public ?string $RevisedDateStart = null;
}
