<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\PatchMultilingualGlossaryParametersDictionaries;
use \SDKRuntime\Models\DTO;

final class PatchMultilingualGlossaryParameters extends DTO
{
    public PatchMultilingualGlossaryParametersDictionaries $dictionaries;

    public string $name;
}
