<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\ListGlossariesResponse200Glossaries;
use \SDKRuntime\Models\DTO;

final class ListGlossariesResponse200 extends DTO
{
    public ListGlossariesResponse200Glossaries $glossaries;
}
