<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ConfiguredRules, ErrorResponse, StyleRuleList};
use \DeepLSDK\Headers\UpdateStyleRuleConfiguredRulesResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3StyleRulesConfiguredRulesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see UpdateStyleRuleConfiguredRulesResponse200Headers::fromResponse() HTTP 200
     */
    public static function putByStyleId(
        string $style_id,
        ConfiguredRules $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleRuleList {
        /** @var StyleRuleList $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/style_rules/{style_id}/configured_rules',
            path: new UriParams(['style_id' => $style_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => StyleRuleList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
