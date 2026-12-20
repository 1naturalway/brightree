<?php

namespace Brightree\Enums;

/**
 * Generated from the FaxStatus type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum FaxStatus: string {
  case None = 'None';
  case Complete = 'Complete';
  case Processing = 'Processing';
  case Failed = 'Failed';
}
