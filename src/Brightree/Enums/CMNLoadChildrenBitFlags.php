<?php

namespace Brightree\Enums;

/**
 * Generated from the vAPICMN.CMNLoadChildrenBitFlags type in DocumentationService.wsdl.
 *
 * The WSDL declares this as a restricted string; the properties that use it accept either a case of this enum or a raw string.
 *
 * Regenerate with: php tools/generate-types.php
 */
enum CMNLoadChildrenBitFlags: string {
  case LoadNone = 'LoadNone';
  case LoadDetails = 'LoadDetails';
  case LoadBillableItems = 'LoadBillableItems';
  case LoadTemplateItems = 'LoadTemplateItems';
  case LoadTasks = 'LoadTasks';
  case LoadDetailsAndBillableItems = 'LoadDetailsAndBillableItems';
  case LoadDetailsAndTemplateItems = 'LoadDetailsAndTemplateItems';
  case LoadBillableItemsAndTemplateItems = 'LoadBillableItemsAndTemplateItems';
  case LoadDetailsAndBillableItemsAndTemplateItems = 'LoadDetailsAndBillableItemsAndTemplateItems';
  case LoadDetailsAndTasks = 'LoadDetailsAndTasks';
  case LoadBillableItemsAndTasks = 'LoadBillableItemsAndTasks';
  case LoadDetailsAndBillableItemsAndTasks = 'LoadDetailsAndBillableItemsAndTasks';
  case LoadTemplateItemsAndTasks = 'LoadTemplateItemsAndTasks';
  case LoadDetailsAndTemplateItemsAndTasks = 'LoadDetailsAndTemplateItemsAndTasks';
  case LoadBillableItemsAndTemplateItemsAndTasks = 'LoadBillableItemsAndTemplateItemsAndTasks';
  case LoadAll = 'LoadAll';
}
