<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SpokenTermsEntries extends DTO
{
    public string $entries;

    public string $lang;
}
