<?php

namespace Brightree\Types;

use Brightree\Enums\UserTaskSeverity;
use Brightree\Enums\UserTaskStatus;

/**
 * Generated from the PARTaskInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PARTaskInfo {
  public ?string $CreatedDate = null;

  public ?string $NeededDate = null;

  public ?UserTaskReason $PARTaskReason = null;

  public ?UserTaskSeverity $PARTaskSeverity = null;

  public ?UserTaskStatus $PARTaskStatus = null;

  public ?int $TaskID = null;
}
