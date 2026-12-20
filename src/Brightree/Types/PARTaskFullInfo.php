<?php

namespace Brightree\Types;

use Brightree\ApiMessageServices\LookupValue;
use Brightree\Enums\PARStatus;
use Brightree\Enums\UserTaskSeverity;
use Brightree\Enums\UserTaskState;
use Brightree\Enums\UserTaskStatus;

/**
 * Generated from the PARTaskFullInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PARTaskFullInfo {
  public ?string $ActualDate = null;

  public ?LookupValue $AssignedTo = null;

  public ?int $BrightreeID = null;

  public ?LookupValue $Company = null;

  public ?string $CreateDt = null;

  public ?LookupValue $CreatedBy = null;

  public ?string $DateCompleted = null;

  public ?string $DateNeeded = null;

  public ?string $Description = null;

  public ?bool $Inactive = null;

  public ?string $LockDate = null;

  public ?LookupValue $LockedBy = null;

  public ?int $PARBrightreeID = null;

  public ?string $PARNumber = null;

  public ?PARStatus $PARStatus = null;

  public ?int $PARTaskKey = null;

  public ?UserTaskReason $PARTaskReason = null;

  public ?string $PatientFullName = null;

  public ?LookupValue $PayorCompany = null;

  public ?string $Subject = null;

  public ?UserTaskSeverity $TaskSeverity = null;

  public ?UserTaskState $TaskState = null;

  public ?UserTaskStatus $TaskStatus = null;

  public ?int $TaskTypeKey = null;

  public ?string $User1 = null;

  public ?string $User2 = null;
}
