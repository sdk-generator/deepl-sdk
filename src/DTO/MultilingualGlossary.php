<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \DeepLSDK\Collections\MultilingualGlossaryDictionaries;
use \SDKRuntime\Models\DTO;

final class MultilingualGlossary extends DTO
{
    public string $creation_time;

    public MultilingualGlossaryDictionaries $dictionaries;

    public string $glossary_id;

    public string $name;
}
