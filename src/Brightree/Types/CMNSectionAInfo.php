<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\ICDCodeInfo;
use Brightree\ApiMessageServices\LookupValue;
use Brightree\CommonServices\Address;
use Brightree\CommonServices\BasePayorInfo;

/**
 * Generated from the CMNSectionAInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNSectionAInfo {
  /** @var ICDCodeInfo[] */
  public array $DiagnosisCodes = [];

  public ?LookupValue $Doctor = null;

  public ?LookupValue $Facility = null;

  public ?string $InitialDateTime = null;

  public ?Address $ManualFacilityAddress = null;

  public ?LookupValue $Patient = null;

  public ?LookupValue $PlaceOfService = null;

  public ?BasePayorInfo $PolicyInfo = null;

  public ?string $RecertificationDateTime = null;

  public ?string $RevisedDateTime = null;
}
