<?php

namespace Brightree\Enums;

/**
 * Generated from the vAPIPAR.PARLoadChildrenBitFlags type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum PARLoadChildrenBitFlags: string {
  case LoadNone = 'LoadNone';
  case LoadQTYLimits = 'LoadQTYLimits';
  case LoadItems = 'LoadItems';
  case LoadQTYLimitsAndItems = 'LoadQTYLimitsAndItems';
  case LoadTemplateItems = 'LoadTemplateItems';
  case LoadQTYLimitsAndTemplateItems = 'LoadQTYLimitsAndTemplateItems';
  case LoadItemsAndTemplateItems = 'LoadItemsAndTemplateItems';
  case LoadQtyLimitsAndItemsTemplateItems = 'LoadQtyLimitsAndItemsTemplateItems';
  case LoadTasks = 'LoadTasks';
  case LoadQtyLimitsAndTasks = 'LoadQtyLimitsAndTasks';
  case LoadItemsAndTasks = 'LoadItemsAndTasks';
  case LoadQtyLimitsAndItemsAndTasks = 'LoadQtyLimitsAndItemsAndTasks';
  case LoadTemplateItemsAndTasks = 'LoadTemplateItemsAndTasks';
  case LoadQtyLimitsAndTemplateItemsAndTask = 'LoadQtyLimitsAndTemplateItemsAndTask';
  case LoadItemsAndTemplateItemsAndTask = 'LoadItemsAndTemplateItemsAndTask';
  case LoadAll = 'LoadAll';
}
