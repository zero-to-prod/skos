<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:prefLabel — §5.6.1 (preferred label; at most one per language tag, S13).
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#prefLabel
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class PrefLabel extends SkosAnnotation
{
    public const IRI = Vocabulary::prefLabel;
}
