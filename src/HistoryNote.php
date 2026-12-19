<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/** skos:historyNote — §5.8.4.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#historyNote
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_CLASS_CONSTANT | \Attribute::IS_REPEATABLE)]
final class HistoryNote extends SkosAnnotation
{
    public const IRI = Vocabulary::historyNote;
}
