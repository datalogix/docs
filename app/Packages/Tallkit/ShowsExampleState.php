<?php

namespace App\Packages\Tallkit;

use Illuminate\Support\Str;
use ReflectionClass;
use ReflectionProperty;

/**
 * The public properties of a live example (LiveExamples), as short JSON, for the line under it: the
 * example's own, not those of the traits it uses (a package's internals).
 */
trait ShowsExampleState
{
    /**
     * @return array<string, string>
     */
    public function exampleState(): array
    {
        $fromTraits = collect(class_uses_recursive($this))
            ->flatMap(fn (string $trait) => array_map(fn (ReflectionProperty $property) => $property->getName(), (new ReflectionClass($trait))->getProperties()))
            ->all();

        return collect($this->all())
            ->except($fromTraits)
            ->map(fn (mixed $value) => Str::limit((string) json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 120))
            ->all();
    }
}
