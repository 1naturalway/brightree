<?php

namespace Brightree\Types;

/**
 * Generated from the CMNSectionBInfo type in DocumentationService.wsdl.
 *
 * Regenerate with: php tools/generate-types.php
 */
class CMNSectionBInfo {
  /** @var CMNDetail[] */
  public array $CMNDetail = [];

  /** @var CMNQuestionAnswer[] */
  public array $CMNQuestionAnswer = [];

  public ?string $Employer = null;

  public ?int $LengthOfNeed = null;

  public ?string $Name = null;

  public ?string $Title = null;
}
