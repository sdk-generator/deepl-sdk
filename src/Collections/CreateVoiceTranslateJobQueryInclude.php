<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\V1\Jobs\Voice\Translate\Post\QueryIncludeModel;
use \TypedArray\TypedCollection;

final class CreateVoiceTranslateJobQueryInclude extends TypedCollection
{
    protected QueryIncludeModel $type;
}
