<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:changeNote — §5.8.1 (notes about modifications).
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#changeNote
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class ChangeNote extends SkosAnnotation
{
    public const IRI = Vocabulary::changeNote;
}
