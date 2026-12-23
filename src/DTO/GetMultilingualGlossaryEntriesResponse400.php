<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetMultilingualGlossaryEntriesResponse400 extends DTO
{
    public string $detail;

    public string $message;
}
