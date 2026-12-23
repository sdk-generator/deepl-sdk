<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{CustomTagUsageReport, ErrorResponse};
use \DeepLSDK\DTOs\V2\Admin\Analytics\CustomTags\Get\Response400;
use \DeepLSDK\Headers\{AdminGetCustomTagAnalyticsResponse200Headers, AdminGetCustomTagAnalyticsResponse400Headers};
use \DeepLSDK\Query\AdminGetCustomTagAnalyticsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2AdminAnalyticsCustomTagsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see AdminGetCustomTagAnalyticsResponse200Headers::fromResponse() HTTP 200
     * @see AdminGetCustomTagAnalyticsResponse400Headers::fromResponse() HTTP 400
     */
    public static function get(
        AdminGetCustomTagAnalyticsQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CustomTagUsageReport {
        /** @var CustomTagUsageReport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/admin/analytics/custom-tags',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => CustomTagUsageReport::class, 400 => Response400::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 500 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
