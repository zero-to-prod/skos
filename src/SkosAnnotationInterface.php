<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/**
 * Interface for \Zerotoprod\Skos\SkosAnnotation.
 *
 * Exposes each readonly property of
 * {@see \Zerotoprod\Skos\SkosAnnotation} as a method named exactly
 * after the property (no `get` prefix). Every concrete SKOS annotation
 * attribute satisfies it through the abstract base.
 */
interface SkosAnnotationInterface
{
    /**
     * The IRI of the SKOS annotation property this value asserts; each concrete
     * annotation overrides it, defined in terms of {@see Vocabulary}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/
     */
    public const IRI = '';

    /**
     * One asserted value of the SKOS annotation property.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/
     */
    public function value(): string;
}