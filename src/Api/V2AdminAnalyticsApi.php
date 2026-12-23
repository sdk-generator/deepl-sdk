<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{AdminGetAnalyticsResponse400, AdminUsageReport, ErrorResponse};
use \DeepLSDK\Headers\{AdminGetAnalyticsResponse200Headers, AdminGetAnalyticsResponse400Headers};
use \DeepLSDK\Query\AdminGetAnalyticsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2AdminAnalyticsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see AdminGetAnalyticsResponse200Headers::fromResponse() HTTP 200
     * @see AdminGetAnalyticsResponse400Headers::fromResponse() HTTP 400
     */
    public static function get(
        AdminGetAnalyticsQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AdminUsageReport {
        /** @var AdminUsageReport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/admin/analytics',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => AdminUsageReport::class, 400 => AdminGetAnalyticsResponse400::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 500 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
