<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:altLabel — Table 1, §5.6.2 (alternative labels); sub-property of skos:prefLabel is NOT asserted (S13 keeps them independent).
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#altLabel
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class AltLabel extends SkosAnnotation
{
    public const IRI = Vocabulary::altLabel;
}
