<?php

namespace Brightree\Enums;

/**
 * Generated from the CMNStatus type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum CMNStatus: string {
  case Unknown = 'Unknown';
  case Pending = 'Pending';
  case Active = 'Active';
  case Expired = 'Expired';
  case Superseded = 'Superseded';
  case Review = 'Review';
}
