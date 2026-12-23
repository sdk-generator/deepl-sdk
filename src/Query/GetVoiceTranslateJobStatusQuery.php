<?php
declare(strict_types=1);

namespace DeepLSDK\Query;

use \DeepLSDK\Collections\GetVoiceTranslateJobStatusQueryInclude;
use \SDKRuntime\Request\QueryParams;

final class GetVoiceTranslateJobStatusQuery extends QueryParams
{
    public GetVoiceTranslateJobStatusQueryInclude $include;
}
