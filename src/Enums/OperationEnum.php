<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Which kind of job this is.
 *
 * Used by:
 * - TranslationMemoryJob.Operation
 */
enum OperationEnum: string
{
    case Export = 'export';
    case Import = 'import';
}
