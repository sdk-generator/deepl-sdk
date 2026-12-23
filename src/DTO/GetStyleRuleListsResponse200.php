<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\GetStyleRuleListsResponse200StyleRules;
use \SDKRuntime\Models\DTO;

final class GetStyleRuleListsResponse200 extends DTO
{
    public GetStyleRuleListsResponse200StyleRules $style_rules;
}
