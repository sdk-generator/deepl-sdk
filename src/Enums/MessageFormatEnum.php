<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Message encoding format for WebSocket communication. Determines how messages are serialized and transmitted.
 * Using `json`,  messages are JSON-encoded and sent as TEXT WebSocket frames. All binary fields (such as audio data) are base64-encoded strings.
 * Using `msgpack`, messages are MessagePack-encoded and sent as BINARY WebSocket frames. All binary fields (such as audio data) contain raw binary data.
 *
 * For more details, see [Message Encoding](/docs/voice/message-encoding).
 *
 * Used by:
 * - VoiceMessageFormat
 */
enum MessageFormatEnum: string
{
    case Json = 'json';
    case Msgpack = 'msgpack';
}
