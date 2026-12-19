<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:scopeNote — §5.8.5.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#scopeNote
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class ScopeNote extends SkosAnnotation
{
    public const IRI = Vocabulary::scopeNote;
}
