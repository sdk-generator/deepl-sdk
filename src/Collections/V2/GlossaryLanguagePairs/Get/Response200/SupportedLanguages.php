<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\V2\GlossaryLanguagePairs\Get\Response200;

use \DeepLSDK\DTOs\V2\GlossaryLanguagePairs\Get\Response200\SupportedLanguages\Item;
use \TypedArray\TypedCollection;

final class SupportedLanguages extends TypedCollection
{
    protected Item $type;
}
