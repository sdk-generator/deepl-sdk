<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum TranslationMemoryJobOperation: string
{
    case Export = 'export';
    case Import = 'import';
}
