<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Skos\AltLabel;
use Zerotoprod\Skos\ChangeNote;
use Zerotoprod\Skos\Definition;
use Zerotoprod\Skos\EditorialNote;
use Zerotoprod\Skos\Example;
use Zerotoprod\Skos\HiddenLabel;
use Zerotoprod\Skos\HistoryNote;
use Zerotoprod\Skos\Notation;
use Zerotoprod\Skos\Note;
use Zerotoprod\Skos\PrefLabel;
use Zerotoprod\Skos\ScopeNote;
use Zerotoprod\Skos\SkosAnnotation;
use Zerotoprod\Skos\Vocabulary;

final class AnnotationTest extends TestCase
{
    private const CLASSES = [AltLabel::class, ChangeNote::class, Definition::class, EditorialNote::class,
        Example::class, HiddenLabel::class, HistoryNote::class, Notation::class, Note::class,
        PrefLabel::class, ScopeNote::class];

    public function testEachIriConstantIsItsVocabularyConstantAndTheSkosIri(): void
    {
        foreach (self::CLASSES as $c) {
            $iri = $c::IRI;
            self::assertSame(Vocabulary::skos . lcfirst(substr($c, strrpos($c, '\\') + 1)), $iri, $c);
            self::assertSame(constant(Vocabulary::class . '::' . lcfirst(substr($c, strrpos($c, '\\') + 1))), $iri, $c);
            self::assertInstanceOf(SkosAnnotation::class, new $c('x'));
            self::assertSame('x', (new $c('x'))->value);
        }
    }

    public function testBaseAttributeHasNoIriOfItsOwn(): void
    {
        self::assertSame('', SkosAnnotation::IRI);
    }
}