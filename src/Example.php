<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:example — §5.8.3.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#example
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class Example extends SkosAnnotation
{
    public const IRI = Vocabulary::example;
}
