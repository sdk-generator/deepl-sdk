<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The audio format for synthesized target media streaming.
 *  Specifies container, codec, and encoding parameters for the audio returned in target_media_chunk messages.
 *  If not specified, defaults to audio/webm;codecs=opus.
 *  Only applies when target_media_languages is specified.
 *
 *  | Content Type | Container | Codec |
 *  | :--- | :--- | :--- |
 *  | `audio/flac` | FLAC (flac) | FLAC 24000 Hz |
 *  | `video/mp2t;codecs=aac` | MPEG Transport Stream (Audio only) | AAC 70 kbit/s |
 *  | `video/mp2t;codecs=opus` | MPEG Transport Stream (Audio only) | OPUS 32 kbit/s |
 *  | `audio/ogg` | Ogg (ogg/oga) | OPUS 32 kbit/s |
 *  | `audio/ogg;codecs=flac` | Ogg (ogg/oga) | FLAC 24000 Hz |
 *  | `audio/ogg;codecs=opus` | Ogg (ogg/oga) | OPUS 32 kbit/s |
 *  | `audio/opus` | - | OPUS 32 kbit/s |
 *  | `audio/pcm;encoding=alaw;rate=8000` | - | PCM A-Law 8000 Hz (G.711) |
 *  | `audio/pcm;encoding=ulaw;rate=8000` | - | PCM µ-Law 8000 Hz (G.711) |
 *  | `audio/pcm;encoding=s16le;rate=16000` | - | PCM signed 16-bit little-endian 16000 Hz |
 *  | `audio/pcm;encoding=s16le;rate=24000` | - | PCM signed 16-bit little-endian 24000 Hz |
 *  | `audio/webm` | WebM (webm) | OPUS 32 kbit/s  |
 *  | `audio/webm;codecs=opus` | WebM (webm) | OPUS 32 kbit/s |
 *  | `audio/x-matroska;codecs=aac` | Matroska (mkv/mka) | AAC 70 kbit/s |
 *  | `audio/x-matroska;codecs=flac` | Matroska (mkv/mka) | FLAC 24000 Hz |
 *  | `audio/x-matroska;codecs=opus` | Matroska (mkv/mka) | OPUS 32 kbit/s |
 *
 *  We recommend the following formats as good tradeoffs between quality and bandwidth:
 *  - OPUS (WebM): 32 kbps, recommended for low bandwidth scenarios (default)
 *  - PCM 24kHz: 384 kbps, high quality
 *
 * Used by:
 * - VoiceTargetMediaContentType
 */
enum TargetMediaContentTypeEnum: string
{
    case Audioflac = 'audio/flac';
    case Audioogg = 'audio/ogg';
    case Audiooggcodecsflac = 'audio/ogg;codecs=flac';
    case Audiooggcodecsopus = 'audio/ogg;codecs=opus';
    case Audioopus = 'audio/opus';
    case Audiopcmencodingalawrate8000 = 'audio/pcm;encoding=alaw;rate=8000';
    case Audiopcmencodings16lerate16000 = 'audio/pcm;encoding=s16le;rate=16000';
    case Audiopcmencodings16lerate24000 = 'audio/pcm;encoding=s16le;rate=24000';
    case Audiopcmencodingulawrate8000 = 'audio/pcm;encoding=ulaw;rate=8000';
    case Audiowebm = 'audio/webm';
    case Audiowebmcodecsopus = 'audio/webm;codecs=opus';
    case AudioxMatroskacodecsaac = 'audio/x-matroska;codecs=aac';
    case AudioxMatroskacodecsflac = 'audio/x-matroska;codecs=flac';
    case AudioxMatroskacodecsopus = 'audio/x-matroska;codecs=opus';
    case Videomp2tcodecsaac = 'video/mp2t;codecs=aac';
    case Videomp2tcodecsopus = 'video/mp2t;codecs=opus';
}
