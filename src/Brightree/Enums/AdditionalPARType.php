<?php

namespace Brightree\Enums;

/**
 * Generated from the AdditionalPARType type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum AdditionalPARType: string {
  case None = 'None';
  case First = 'First';
  case Second = 'Second';
}
