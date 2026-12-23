<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Collections\CreateVoiceTranslateJobQueryInclude;
use \SDKRuntime\Request\QueryParams;

final class CreateVoiceTranslateJobQuery extends QueryParams
{
    public CreateVoiceTranslateJobQueryInclude $include;
}
