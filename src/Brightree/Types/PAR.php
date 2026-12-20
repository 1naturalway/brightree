<?php

namespace Brightree\Types;

/**
 * Generated from the PAR type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class PAR {
  public ?int $BrightreeID = null;

  public ?string $ExternalID = null;

  public ?int $FirstPARID = null;

  public ?int $NextPARID = null;

  public ?PARGeneralInfo $PARGeneralInfo = null;

  public ?PARAuditInfo $PARHistoryInfo = null;

  /** @var PARItemInfo[] */
  public array $PARItemInfo = [];

  /** @var PARPurchaseQuantityLimitInfo[] */
  public array $PARPurchaseLimitInfo = [];

  /** @var PARTaskInfo[] */
  public array $PARTaskInfo = [];

  /** @var PARTemplateItemInfo[] */
  public array $PARTemplateItemInfo = [];

  public ?int $PreviousPARID = null;
}
