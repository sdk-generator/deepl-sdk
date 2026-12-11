<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Specifies which DeepL model should be used for translation.
 *
 * Used by:
 * - ModelType
 */
enum ModelTypeEnum: string
{
    case LatencyOptimized = 'latency_optimized';
    case PreferQualityOptimized = 'prefer_quality_optimized';
    case QualityOptimized = 'quality_optimized';
}
