<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The billing unit for this product type.
 *
 * Used by:
 * - UsageResponse.ProductsItem.Billing_unit
 */
enum BillingUnitEnum: string
{
    case Characters = 'characters';
    case Minutes = 'minutes';
}
