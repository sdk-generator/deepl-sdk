<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\StyleRules\ByStyleId;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{CustomInstruction, ErrorResponse};
use \DeepLSDK\DTOs\V3\StyleRules\ByStyleId\CustomInstructions\Post;
use \DeepLSDK\DTOs\V3\StyleRules\ByStyleId\CustomInstructions\ByInstructionId\Put;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\CustomInstructions\ByInstructionId\Delete\Response204;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\CustomInstructions\ByInstructionId\Get\Response200;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\CustomInstructions\ByInstructionId\Put\Response200 as PutResponse200;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\CustomInstructions\Post\Response201;
use \DeepLSDK\Path\V3\StyleRules\ByStyleId\CustomInstructions\ByInstructionId;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CustomInstructionsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function postByStyleId(
        string $style_id,
        Post $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CustomInstruction {
        /** @var CustomInstruction $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/style_rules/{style_id}/custom_instructions',
            path: new UriParams(['style_id' => $style_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [201 => CustomInstruction::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response204::fromResponse() HTTP 204
     */
    public static function deleteByStyleIdAndInstructionId(
        ByInstructionId $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/style_rules/{style_id}/custom_instructions/{instruction_id}',
            path: $path,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByStyleIdAndInstructionId(
        ByInstructionId $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CustomInstruction {
        /** @var CustomInstruction $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/style_rules/{style_id}/custom_instructions/{instruction_id}',
            path: $path,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => CustomInstruction::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PutResponse200::fromResponse() HTTP 200
     */
    public static function putByStyleIdAndInstructionId(
        ByInstructionId $path,
        Put $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CustomInstruction {
        /** @var CustomInstruction $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/style_rules/{style_id}/custom_instructions/{instruction_id}',
            path: $path,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => CustomInstruction::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
