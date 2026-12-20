<?php

namespace Brightree\Types;

use Brightree\Enums\CMNSortField;
use Brightree\Enums\SortOrder;

/**
 * Generated from the CMNSortParameter type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNSortParameter {
  public ?CMNSortField $SortField = null;

  public ?SortOrder $SortOrder = null;
}
