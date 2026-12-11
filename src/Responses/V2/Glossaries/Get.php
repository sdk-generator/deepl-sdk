<?php

declare(strict_types=1);

namespace DeepLSDK\Responses\V2\Glossaries;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \DeepLSDK\Collections\MonolingualGlossaryArray $glossaries;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'glossaries' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->glossaries = new \DeepLSDK\Collections\MonolingualGlossaryArray(\SDKGenerator\Runtime\Hydrator::models($value, \DeepLSDK\DTOs\MonolingualGlossary::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
