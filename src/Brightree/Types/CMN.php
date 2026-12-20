<?php

namespace Brightree\Types;

/**
 * Generated from the CMN type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMN {
  public ?int $BrightreeID = null;

  public ?CMNExtendedInfo $CMNExtendedInfo = null;

  public ?CMNGeneralInfo $CMNGeneralInfo = null;

  public ?CMNSectionAInfo $CMNSectionAInfo = null;

  public ?CMNSectionBInfo $CMNSectionBInfo = null;

  public ?CMNSectionDInfo $CMNSectionDInfo = null;

  /** @var CMNTask[] */
  public array $CMNTaskInfo = [];

  public ?string $ExternalID = null;

  public ?int $NextCMNBrightreeID = null;

  public ?int $PreviousCMNBrightreeID = null;
}
