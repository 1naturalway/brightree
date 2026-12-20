<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;
use Brightree\CommonServices\BasePayorInfo;
use Brightree\Enums\PARStatus;

/**
 * Generated from the PARGeneralInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PARGeneralInfo {
  public ?LookupValue $Branch = null;

  public ?bool $ExcludeFromPARReport = null;

  public ?string $PARDescription = null;

  public ?string $PARInitialDate = null;

  public ?string $PARNumber = null;

  public ?PARStatus $PARStatus = null;

  public ?string $PARexpirationDate = null;

  public ?int $PatientKey = null;

  public ?string $PatientName = null;

  public ?BasePayorInfo $PatientPayor = null;
}
