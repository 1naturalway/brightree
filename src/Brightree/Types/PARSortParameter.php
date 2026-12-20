<?php

namespace Brightree\Types;

use Brightree\Enums\PARSortField;
use Brightree\Enums\SortOrder;

/**
 * Generated from the PARSortParameter type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PARSortParameter {
  public ?PARSortField $SortField = null;

  public ?SortOrder $SortOrder = null;
}
