<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;
use Brightree\Enums\UserTaskSeverity;
use Brightree\Enums\UserTaskState;
use Brightree\Enums\UserTaskStatus;

/**
 * Generated from the CMNTask type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNTask {
  public ?string $ActualDate = null;

  public ?LookupValue $AssignedTo = null;

  public ?int $BrightreeID = null;

  public ?string $CompletedDate = null;

  public ?LookupValue $CreatedBy = null;

  public ?string $CreatedDate = null;

  public ?string $Description = null;

  public ?bool $Inactive = null;

  public ?string $LockDate = null;

  public ?LookupValue $LockedBy = null;

  public ?string $NeededDate = null;

  /** @var CMNTaskNote[] */
  public array $Notes = [];

  public ?UserTaskReason $Reason = null;

  public ?UserTaskSeverity $Severity = null;

  public ?UserTaskState $State = null;

  public ?UserTaskStatus $Status = null;

  public ?string $Subject = null;

  public ?string $UserDefined1 = null;

  public ?string $UserDefined2 = null;
}
