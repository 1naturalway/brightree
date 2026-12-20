<?php

namespace Brightree\Enums;

/**
 * Generated from the PARSortField type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum PARSortField: string {
  case BrightreeID = 'BrightreeID';
  case PatientExternalID = 'PatientExternalID';
  case PARStatus = 'PARStatus';
  case ExpirationDate = 'ExpirationDate';
  case ExternalID = 'ExternalID';
}
