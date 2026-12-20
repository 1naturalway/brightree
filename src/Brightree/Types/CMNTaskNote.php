<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;

/**
 * Generated from the CMNTaskNote type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNTaskNote {
  public ?string $ActualDate = null;

  public ?string $CreateDate = null;

  public ?LookupValue $CreatedBy = null;

  public ?string $Note = null;
}
