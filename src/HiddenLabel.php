<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:hiddenLabel — §5.6.4.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#hiddenLabel
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class HiddenLabel extends SkosAnnotation
{
    public const IRI = Vocabulary::hiddenLabel;
}
