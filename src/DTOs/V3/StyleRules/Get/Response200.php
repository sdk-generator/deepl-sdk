<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\StyleRules\Get;

use \DeepLSDK\Collections\GetStyleRuleListsResponse200StyleRules;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public GetStyleRuleListsResponse200StyleRules $style_rules;
}
