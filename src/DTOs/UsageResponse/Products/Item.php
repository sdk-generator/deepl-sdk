<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\UsageResponse\Products;

use \DeepLSDK\Enums\BillingUnit;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $account_unit_count;

    public int $api_key_character_count;

    public int $api_key_unit_count;

    public BillingUnit $billing_unit;

    public int $character_count;

    public string $product_type;
}
