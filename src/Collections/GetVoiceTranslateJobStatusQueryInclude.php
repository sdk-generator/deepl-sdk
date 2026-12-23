<?php
declare(strict_types=1);

namespace DeepLSDK\Collections;

use \DeepLSDK\Enums\V1\Jobs\Voice\Translate\ByJobId\Get\QueryIncludeModel;
use \TypedArray\TypedCollection;

final class GetVoiceTranslateJobStatusQueryInclude extends TypedCollection
{
    protected QueryIncludeModel $type;
}
