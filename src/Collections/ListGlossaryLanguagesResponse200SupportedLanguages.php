<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\DTOs\V2\GlossaryLanguagePairs\Get\Response200\SupportedLanguages\Item;
use \TypedArray\TypedCollection;

final class ListGlossaryLanguagesResponse200SupportedLanguages extends TypedCollection
{
    protected Item $type;
}
