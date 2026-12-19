<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Skos\Vocabulary;

final class VocabularyTest extends TestCase
{
    public function testNamespace(): void
    {
        // §2 (https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab):
        // "The SKOS namespace URI is: http://www.w3.org/2004/02/skos/core#".
        self::assertSame('http://www.w3.org/2004/02/skos/core#', Vocabulary::skos);
    }

    public function testClassTermsResolveAgainstTheVocabularyTable(): void
    {
        // §2 Table 1 class rows + the A.1 (overview) URI snapshots — every
        // class IRI is namespace + local name.
        self::assertSame(Vocabulary::skos . 'Concept', Vocabulary::Concept);
        self::assertSame(Vocabulary::skos . 'ConceptScheme', Vocabulary::ConceptScheme);
        self::assertSame(Vocabulary::skos . 'Collection', Vocabulary::Collection);
        self::assertSame(Vocabulary::skos . 'OrderedCollection', Vocabulary::OrderedCollection);
    }

    public function testPropertyTermsResolveAgainstTheVocabularyTable(): void
    {
        // §2 Table 1 property rows + the A.2 (overview) URI snapshots — every
        // property IRI is namespace + local name.
        self::assertSame(Vocabulary::skos . 'inScheme', Vocabulary::inScheme);
        self::assertSame(Vocabulary::skos . 'hasTopConcept', Vocabulary::hasTopConcept);
        self::assertSame(Vocabulary::skos . 'topConceptOf', Vocabulary::topConceptOf);
        self::assertSame(Vocabulary::skos . 'altLabel', Vocabulary::altLabel);
        self::assertSame(Vocabulary::skos . 'hiddenLabel', Vocabulary::hiddenLabel);
        self::assertSame(Vocabulary::skos . 'prefLabel', Vocabulary::prefLabel);
        self::assertSame(Vocabulary::skos . 'notation', Vocabulary::notation);
        self::assertSame(Vocabulary::skos . 'changeNote', Vocabulary::changeNote);
        self::assertSame(Vocabulary::skos . 'definition', Vocabulary::definition);
        self::assertSame(Vocabulary::skos . 'editorialNote', Vocabulary::editorialNote);
        self::assertSame(Vocabulary::skos . 'example', Vocabulary::example);
        self::assertSame(Vocabulary::skos . 'historyNote', Vocabulary::historyNote);
        self::assertSame(Vocabulary::skos . 'note', Vocabulary::note);
        self::assertSame(Vocabulary::skos . 'scopeNote', Vocabulary::scopeNote);
        self::assertSame(Vocabulary::skos . 'semanticRelation', Vocabulary::semanticRelation);
        self::assertSame(Vocabulary::skos . 'broader', Vocabulary::broader);
        self::assertSame(Vocabulary::skos . 'narrower', Vocabulary::narrower);
        self::assertSame(Vocabulary::skos . 'related', Vocabulary::related);
        self::assertSame(Vocabulary::skos . 'broaderTransitive', Vocabulary::broaderTransitive);
        self::assertSame(Vocabulary::skos . 'narrowerTransitive', Vocabulary::narrowerTransitive);
        self::assertSame(Vocabulary::skos . 'member', Vocabulary::member);
        self::assertSame(Vocabulary::skos . 'memberList', Vocabulary::memberList);
        self::assertSame(Vocabulary::skos . 'mappingRelation', Vocabulary::mappingRelation);
        self::assertSame(Vocabulary::skos . 'broadMatch', Vocabulary::broadMatch);
        self::assertSame(Vocabulary::skos . 'closeMatch', Vocabulary::closeMatch);
        self::assertSame(Vocabulary::skos . 'exactMatch', Vocabulary::exactMatch);
        self::assertSame(Vocabulary::skos . 'narrowMatch', Vocabulary::narrowMatch);
        self::assertSame(Vocabulary::skos . 'relatedMatch', Vocabulary::relatedMatch);
    }
}
