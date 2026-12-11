<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Target audio voice selection for synthesized speech. The default voice is language dependent.
 * Use `match` for speaker match, which produces translated speech with a voice close to the speaker's voice. Speaker match is only available for target languages whose translated speech is provided by DeepL, not for languages provided through external service partners. See the [supported languages table](/docs/voice/supported-voice-languages) for details.
 * Requesting `match` for a target language that does not support it is not an error: the session is created and that language's translated speech uses a preset voice instead.
 *
 * Used by:
 * - VoiceTargetMediaVoice
 */
enum TargetMediaVoiceEnum: string
{
    case Female = 'female';
    case Male = 'male';
    case Match_ = 'match';
}
