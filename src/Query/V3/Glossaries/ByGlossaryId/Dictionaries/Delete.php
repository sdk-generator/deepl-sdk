<?php
declare(strict_types=1);

namespace DeepLSDK\Query\V3\Glossaries\ByGlossaryId\Dictionaries;

use \DeepLSDK\Enums\{GlossarySourceLanguage, MultilingualGlossaryTargetLanguage};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public GlossarySourceLanguage $source_lang;

    #[Required]
    public MultilingualGlossaryTargetLanguage $target_lang;
}
