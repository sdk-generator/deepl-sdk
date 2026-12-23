<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\ListMultilingualGlossariesResponse200Glossaries;
use \SDKRuntime\Models\DTO;

final class ListMultilingualGlossariesResponse200 extends DTO
{
    public ListMultilingualGlossariesResponse200Glossaries $glossaries;
}
