<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateTranslationMemoryImportBody extends DTO
{
    public CreateTranslationMemoryImportBodyParameters $parameters;

    #[Required]
    public CreateTranslationMemoryImportBodySourceFile $source_file;
}
