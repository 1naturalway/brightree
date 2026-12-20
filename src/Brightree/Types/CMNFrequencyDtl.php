<?php

namespace Brightree\Types;

use Brightree\Enums\Period;

/**
 * Generated from the CMNFrequencyDtl type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNFrequencyDtl {
  public ?int $CMNBrightreeID = null;

  public ?int $CMNDtlBrightreeID = null;

  public ?int $HowMany = null;

  public ?int $Interval = null;

  public ?Period $Period = null;
}
