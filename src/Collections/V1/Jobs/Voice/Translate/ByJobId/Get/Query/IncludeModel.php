<?php
declare(strict_types=1);

namespace DeepLSDK\Collections\V1\Jobs\Voice\Translate\ByJobId\Get\Query;

use \DeepLSDK\Enums\VoiceTranslateJobIncludeParamIncludeModel;
use \TypedArray\TypedCollection;

final class IncludeModel extends TypedCollection
{
    protected VoiceTranslateJobIncludeParamIncludeModel $type;
}
