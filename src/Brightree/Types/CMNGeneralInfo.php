<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;

/**
 * Generated from the CMNGeneralInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNGeneralInfo {
  public ?LookupValue $ApprovedBy = null;

  public ?string $ApprovedDate = null;

  public ?bool $AutoRenewal = null;

  public ?LookupValue $Branch = null;

  public ?LookupValue $CMNForm = null;

  public ?bool $ExcludeFromCMNReport = null;

  public ?string $ExpirationDate = null;

  public ?LookupValue $LoggedBy = null;

  public ?string $LoggedDate = null;

  public ?bool $PlaceHolderCMN = null;

  public ?LookupValue $PrintedBy = null;

  public ?string $PrintedDate = null;

  public ?bool $ReviewAutoRenewal = null;
}
