<?php

declare(strict_types=1);

namespace DeepLSDK\Resources\V2;

final class Languages extends \DeepLSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/v2/languages',
        'security' => [
            [
                'auth_header' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
            413 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
            456 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\DeepLSDK\\Responses\\Errors\\V2\\Languages\\LanguagesStatus500Response',
                'schemaNullable' => false,
            ],
            504 => [
                'type' => '\\DeepLSDK\\Responses\\Errors\\V2\\Languages\\LanguagesStatus504Response',
                'schemaNullable' => false,
            ],
            529 => [
                'type' => '\\DeepLSDK\\DTOs\\ErrorResponse',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\DeepLSDK\\Collections\\Responses\\V2\\Languages\\Get\\LanguagesResponseArray',
        'responseHeaders' => [
            200 => [
                'X-Trace-ID' => [
                    'type' => 'string',
                ],
            ],
        ],
    ];

    /**
     * Retrieve Supported Languages
     *
     * **Deprecated.** Use `GET /v3/languages?resource=translate_text` (or the appropriate resource)
     * instead. See the [migration guide](https://developers.deepl.com/docs/languages/migrating-from-v2-languages)
     * for details.
     *
     * @deprecated
     */
    public function get(?\DeepLSDK\Params\Query\V2\Languages\Get $query = null): \DeepLSDK\Collections\Responses\V2\Languages\Get\LanguagesResponseArray
    {
        /** @var \DeepLSDK\Collections\Responses\V2\Languages\Get\LanguagesResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
