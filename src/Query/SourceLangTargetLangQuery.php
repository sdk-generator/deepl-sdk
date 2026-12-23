<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Enums\{GlossarySourceLanguage, MultilingualGlossaryTargetLanguage};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class SourceLangTargetLangQuery extends QueryParams
{
    #[Required]
    public GlossarySourceLanguage $source_lang;

    #[Required]
    public MultilingualGlossaryTargetLanguage $target_lang;
}
