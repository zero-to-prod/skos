<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:editorialNote — §5.8.2.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#editorialNote
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class EditorialNote extends SkosAnnotation
{
    public const IRI = Vocabulary::editorialNote;
}
