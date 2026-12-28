<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CustomTagBreakdown extends DTO
{
    public float $speech_to_speech_minutes;

    public float $speech_to_text_minutes;

    public int $text_improvement_characters;

    public int $text_translation_characters;

    public int $total_characters;
}
