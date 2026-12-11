<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The audio format for streaming, which specifies container, codec, and encoding parameters. See the table below for supported formats. If `audio/auto` is specified, the server will auto-detect the container and codec for all supported combinations, except PCM. That requires explicit encoding parameters. All formats need to be single channel audio.
 *
 *  | Content Type                          | Container                                         | Codec                                     |
 *  | :------------------------------------ | :------------------------------------------------ | :---------------------------------------- |
 *  | `audio/auto`                          | Auto-detect: FLAC / Matroska / MPEG / Ogg / WebM  | Auto-detect AAC / FLAC / MP3 / OPUS       |
 *  | `audio/flac`                          | FLAC (flac)                                       | FLAC                                      |
 *  | `audio/mpeg`                          | MPEG (mp3/m4a)                                    | MP3                                       |
 *  | `audio/ogg`                           | Ogg (ogg/oga)                                     | Auto-detect FLAC / OPUS                   |
 *  | `audio/webm`                          | WebM (webm)                                       | OPUS                                      |
 *  | `audio/x-matroska`                    | Matroska (mkv/mka)                                | Auto-detect: AAC / FLAC / MP3 / OPUS      |
 *  | `audio/ogg;codecs=flac`               | Ogg (ogg/oga)                                     | FLAC                                      |
 *  | `audio/ogg;codecs=opus`               | Ogg (ogg/oga)                                     | OPUS                                      |
 *  | `audio/pcm;encoding=alaw;rate=8000`   | -                                                 | PCM A-Law 8000 Hz (G.711)                 |
 *  | `audio/pcm;encoding=ulaw;rate=8000`   | -                                                 | PCM µ-Law 8000 Hz (G.711)                 |
 *  | `audio/pcm;encoding=s16le;rate=8000`  | -                                                 | PCM signed 16-bit little-endian 8000 Hz   |
 *  | `audio/pcm;encoding=s16le;rate=16000` | -                                                 | PCM signed 16-bit little-endian 16000 Hz  |
 *  | `audio/pcm;encoding=s16le;rate=44100` | -                                                 | PCM signed 16-bit little-endian 44100 Hz  |
 *  | `audio/pcm;encoding=s16le;rate=48000` | -                                                 | PCM signed 16-bit little-endian 48000 Hz  |
 *  | `audio/webm;codecs=opus`              | WebM (webm)                                       | OPUS                                      |
 *  | `audio/x-matroska;codecs=aac`         | Matroska (mkv/mka)                                | AAC                                       |
 *  | `audio/x-matroska;codecs=flac`        | Matroska (mkv/mka)                                | FLAC                                      |
 *  | `audio/x-matroska;codecs=mp3`         | Matroska (mkv/mka)                                | MP3                                       |
 *  | `audio/x-matroska;codecs=opus`        | Matroska (mkv/mka)                                | OPUS                                      |
 *
 *
 * We recommend the following bitrates as good tradeoff between quality and bandwidth:
 *  - AAC: 96 kbps
 *  - FLAC: 256 kbps  (16000 Hz)
 *  - MP3: 128 kbps
 *  - OPUS: 32 kbps (recommendation for low bandwidth scenarios)
 *  - PCM: 256 kbps (16000 Hz, default recommendation)
 *
 * Used by:
 * - VoiceSourceMediaContentType
 */
enum SourceMediaContentTypeEnum: string
{
    case Audioauto = 'audio/auto';
    case Audioflac = 'audio/flac';
    case Audiompeg = 'audio/mpeg';
    case Audioogg = 'audio/ogg';
    case Audiooggcodecsflac = 'audio/ogg;codecs=flac';
    case Audiooggcodecsopus = 'audio/ogg;codecs=opus';
    case Audiopcmencodingalawrate8000 = 'audio/pcm;encoding=alaw;rate=8000';
    case Audiopcmencodings16lerate16000 = 'audio/pcm;encoding=s16le;rate=16000';
    case Audiopcmencodings16lerate44100 = 'audio/pcm;encoding=s16le;rate=44100';
    case Audiopcmencodings16lerate48000 = 'audio/pcm;encoding=s16le;rate=48000';
    case Audiopcmencodings16lerate8000 = 'audio/pcm;encoding=s16le;rate=8000';
    case Audiopcmencodingulawrate8000 = 'audio/pcm;encoding=ulaw;rate=8000';
    case Audiowebm = 'audio/webm';
    case Audiowebmcodecsopus = 'audio/webm;codecs=opus';
    case AudioxMatroska = 'audio/x-matroska';
    case AudioxMatroskacodecsaac = 'audio/x-matroska;codecs=aac';
    case AudioxMatroskacodecsflac = 'audio/x-matroska;codecs=flac';
    case AudioxMatroskacodecsmp3 = 'audio/x-matroska;codecs=mp3';
    case AudioxMatroskacodecsopus = 'audio/x-matroska;codecs=opus';
}
