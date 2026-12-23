<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\RephraseTextResponse200Improvements;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class RephraseTextResponse200 extends DTO
{
    #[Items(min: 1)]
    public RephraseTextResponse200Improvements $improvements;
}
