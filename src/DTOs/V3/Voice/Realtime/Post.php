<?php
declare(strict_types=1);

namespace DeepLSDK\DTOs\V3\Voice\Realtime;

use \DeepLSDK\Collections\{Strings, VoiceTargetLanguages, VoiceTargetMediaLanguages};
use \DeepLSDK\Enums\{
    VoiceFormality, VoiceMessageFormat, VoiceSourceLanguage, VoiceSourceLanguageMode, VoiceSourceMediaContentType,
    VoiceTargetMediaContentType, VoiceTargetMediaVoice
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public VoiceFormality $formality;

    public string $glossary_id;

    public Strings $glossary_ids;

    public VoiceMessageFormat $message_format;

    public VoiceSourceLanguage $source_language;

    public VoiceSourceLanguageMode $source_language_mode;

    #[Required]
    public VoiceSourceMediaContentType $source_media_content_type;

    public string $spoken_terms_id;

    #[Length(max: 5)]
    public VoiceTargetLanguages $target_languages;

    public VoiceTargetMediaContentType $target_media_content_type;

    #[Length(max: 1)]
    public VoiceTargetMediaLanguages $target_media_languages;

    public VoiceTargetMediaVoice $target_media_voice;
}
