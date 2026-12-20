<?php

namespace Brightree\Types;

use Brightree\Enums\Documentation\PriceType;

/**
 * Generated from the PARItemInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PARItemInfo extends PARItem {
  public ?int $PickedUpQty = null;

  public ?PriceType $PriceType = null;

  public ?string $ProcCode = null;

  public ?int $SalesOrderBrightreeID = null;

  public ?string $ServiceDt = null;
}
