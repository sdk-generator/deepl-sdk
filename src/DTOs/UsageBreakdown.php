<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UsageBreakdown extends DTO
{
    public int $document_translation_characters;

    public float $speech_to_text_minutes;

    public int $text_improvement_characters;

    public int $text_translation_characters;

    public int $total_characters;
}
