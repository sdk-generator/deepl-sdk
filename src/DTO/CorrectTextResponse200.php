<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\CorrectTextResponse200Improvements;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CorrectTextResponse200 extends DTO
{
    #[Items(min: 1)]
    public CorrectTextResponse200Improvements $improvements;
}
