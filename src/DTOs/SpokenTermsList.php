<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SpokenTermsList extends DTO
{
    public int $entry_count;

    public string $lang;
}
