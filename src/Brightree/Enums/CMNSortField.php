<?php

namespace Brightree\Enums;

/**
 * Generated from the CMNSortField type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum CMNSortField: string {
  case BrightreeID = 'BrightreeID';
  case CMNForm = 'CMNForm';
  case InitialDate = 'InitialDate';
  case RevisedDate = 'RevisedDate';
  case RecertificationDate = 'RecertificationDate';
  case PatientFullName = 'PatientFullName';
  case DoctorFullName = 'DoctorFullName';
  case ExternalID = 'ExternalID';
  case PatientExternalID = 'PatientExternalID';
}
