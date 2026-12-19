<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/**
 * One asserted value of a SKOS annotation property, emitted as its own attribute (one per value).
 * Read all of them with `getAttributes(SkosAnnotation::class, \ReflectionAttribute::IS_INSTANCEOF)`.
 * The same values also stay in the entity attribute's `annotations` bag (sub-property inheritance
 * lives there). The IRI of each concrete property is its `IRI` constant, defined in terms of
 * {@see Vocabulary} — the SKOS vocabulary's single home (representing-skos-in-php.md §2.2).
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
 */
abstract class SkosAnnotation implements SkosAnnotationInterface
{
    public const IRI = '';

    final public function __construct(public readonly string $value) {}

    /**
     * The interface method below exposes the readonly property through a
     * method named exactly after the property (no `get` prefix), satisfying
     * {@see SkosAnnotationInterface}.
     */

    public function value(): string
    {
        return $this->value;
    }
}