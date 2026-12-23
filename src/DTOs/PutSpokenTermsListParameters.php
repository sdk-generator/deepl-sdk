<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PutSpokenTermsListParameters extends DTO
{
    #[Required, Length(max: 300)]
    public string $entries;

    #[Required]
    public string $lang;
}
