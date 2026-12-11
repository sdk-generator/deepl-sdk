<?php

declare(strict_types=1);

namespace DeepLSDK\Collections;

/** @extends \TypedArray\TypedArray<\DeepLSDK\DTOs\CustomInstruction> */
final class CustomInstructionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \DeepLSDK\DTOs\CustomInstruction::class;
}
