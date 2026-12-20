<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;

/**
 * Generated from the PARSearchRequest type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PARSearchRequest {
  public ?LookupValue $CreatedBy = null;

  public ?string $CreatedDateEnd = null;

  public ?string $CreatedDateStart = null;

  public ?string $ExpirationDateEnd = null;

  public ?string $ExpirationDateStart = null;

  public ?string $ExternalID = null;

  public ?string $InitialDateEnd = null;

  public ?string $InitialDateStart = null;

  public ?LookupValue $LoggedBy = null;

  public ?string $LoggedDateEnd = null;

  public ?string $LoggedDateStart = null;

  public ?int $PatientBrightreeID = null;

  public ?string $PatientExternalID = null;

  public ?int $PayorBrightreeID = null;

  public ?int $SalesOrderBrightreeID = null;

  public ?int $SalesOrderTemplateBrightreeID = null;
}
