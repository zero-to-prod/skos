<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Skos\ClassKind;

final class ClassKindTest extends TestCase
{
    public function testKindValuesAreTheVocabularyClassIris(): void
    {
        // §2 Table 1 (https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab).
        self::assertSame('http://www.w3.org/2004/02/skos/core#OrderedCollection', ClassKind::OrderedCollection->value);
        self::assertSame('http://www.w3.org/2004/02/skos/core#Collection', ClassKind::Collection->value);
        self::assertSame('http://www.w3.org/2004/02/skos/core#ConceptScheme', ClassKind::ConceptScheme->value);
        self::assertSame('http://www.w3.org/2004/02/skos/core#Concept', ClassKind::Concept->value);
    }

    public function testDirectlyStatedDisjointPairs(): void
    {
        // S9 (https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes):
        // "skos:ConceptScheme is disjoint with skos:Concept".
        self::assertTrue(ClassKind::Concept->directlyDisjointWith(ClassKind::ConceptScheme));
        // S37 (https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections):
        // "skos:Collection is disjoint with each of skos:Concept and
        // skos:ConceptScheme".
        self::assertTrue(ClassKind::Collection->directlyDisjointWith(ClassKind::Concept));
        self::assertTrue(ClassKind::Collection->directlyDisjointWith(ClassKind::ConceptScheme));
        self::assertTrue(ClassKind::Concept->directlyDisjointWith(ClassKind::Collection));
        self::assertTrue(ClassKind::ConceptScheme->directlyDisjointWith(ClassKind::Collection));
    }

    public function testSubclassPairIsNotDirectlyDisjoint(): void
    {
        // S29 makes skos:OrderedCollection a subclass of skos:Collection — a
        // pair whose disjointness (if any) is entailed through S37, not
        // stated; the direct snapshot answers false.
        self::assertFalse(ClassKind::OrderedCollection->directlyDisjointWith(ClassKind::Concept));
        self::assertFalse(ClassKind::OrderedCollection->directlyDisjointWith(ClassKind::ConceptScheme));
        self::assertFalse(ClassKind::OrderedCollection->directlyDisjointWith(ClassKind::Collection));
    }
}
