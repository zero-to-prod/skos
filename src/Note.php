<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:note — §5.8 (the super-property of the note family).
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#note
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class Note extends SkosAnnotation
{
    public const IRI = Vocabulary::note;
}
