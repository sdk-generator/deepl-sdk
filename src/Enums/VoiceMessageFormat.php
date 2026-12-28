<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum VoiceMessageFormat: string
{
    case Json = 'json';
    case Msgpack = 'msgpack';
}
