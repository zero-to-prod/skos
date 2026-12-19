<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:definition — §5.3.2; the generator's default `Config::$definitionProperty`.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#definition
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class Definition extends SkosAnnotation
{
    public const IRI = Vocabulary::definition;
}
