<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:notation — §5.7.2.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notation
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class Notation extends SkosAnnotation
{
    public const IRI = Vocabulary::notation;
}
