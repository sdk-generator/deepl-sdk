<?php

declare(strict_types=1);

namespace DeepLSDK\V3;

final class Languages extends \DeepLSDK\DeepLAPIDocumentationSDK
{
    /** GET /v3/languages [operationId: getLanguages] */
    /**
     * Retrieve Languages
     *
     * Returns languages supported by the specified DeepL API resource. Each language indicates whether it can
     * be used as a source language, a target language, or both, along with the features it supports for that
     * resource.
     */
    public static function get(?\DeepLSDK\Params\Query\V3\Languages\Get $query = null): \DeepLSDK\Collections\Responses\V3\Languages\Get\LanguagesResponseArray
    {
        return self::client()->resource(\DeepLSDK\Resources\V3\Languages::class)->get($query);
    }
}
