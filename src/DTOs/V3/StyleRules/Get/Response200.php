<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleRules\Get;

use \DeepLSDK\Collections\StyleRuleListArray;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public StyleRuleListArray $style_rules;
}
