<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;
use Brightree\Enums\CMNStatus;
use Brightree\Enums\FaxStatus;

/**
 * Generated from the CMNExtendedInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNExtendedInfo {
  public ?bool $FaxCMN = null;

  public ?string $FaxStatReason = null;

  public ?FaxStatus $FaxStatus = null;

  public ?LookupValue $FaxedBy = null;

  public ?string $FaxedDate = null;

  public ?bool $IncludeCMNCoverLetter = null;

  public ?bool $IncludeFaxCoverSheet = null;

  public ?bool $PrintCMN = null;

  public ?CMNStatus $Status = null;

  public ?LookupValue $Type = null;
}
