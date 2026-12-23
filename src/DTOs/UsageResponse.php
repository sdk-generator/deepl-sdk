<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs;

use \DeepLSDK\Collections\UsageResponseProducts;
use \SDKRuntime\Models\DTO;

final class UsageResponse extends DTO
{
    public int $api_key_character_count;

    public int $api_key_character_limit;

    public int $character_count;

    public int $character_limit;

    public int $document_count;

    public int $document_limit;

    public string $end_time;

    public UsageResponseProducts $products;

    public int $speech_to_speech_minutes_count;

    public int $speech_to_speech_minutes_limit;

    public int $speech_to_text_milliseconds_count;

    public int $speech_to_text_milliseconds_limit;

    public int $speech_to_text_minutes_count;

    public int $speech_to_text_minutes_limit;

    public string $start_time;

    public int $team_document_count;

    public int $team_document_limit;
}
