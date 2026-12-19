<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Skos\Integrity;
use Zerotoprod\Skos\Vocabulary;

final class IntegrityTest extends TestCase
{
    public function testClassDisjointnessS9S37(): void
    {
        // S9 (https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes).
        self::assertFalse(Integrity::typesDisjoint(Vocabulary::Concept, Vocabulary::ConceptScheme));
        // S37 (https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections).
        self::assertFalse(Integrity::typesDisjoint(Vocabulary::Collection, Vocabulary::Concept));
        self::assertFalse(Integrity::typesDisjoint(Vocabulary::Collection, Vocabulary::ConceptScheme));
        // Single or repeated same kind: consistent.
        self::assertTrue(Integrity::typesDisjoint(Vocabulary::Concept));
        self::assertTrue(Integrity::typesDisjoint(Vocabulary::Concept, Vocabulary::Concept));
        // Example 3 (consistent, §3.5.1): skos:Concept and owl:Class — the
        // unrecognized owl:Class IRI is not a clash.
        self::assertTrue(Integrity::typesDisjoint(
            Vocabulary::Concept,
            'http://www.w3.org/2002/07/owl#Class',
        ));
    }

    public function testPrefLabelUniquenessS14(): void
    {
        // Example 12 (not consistent — https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels):
        // two @en preferred labels.
        self::assertFalse(Integrity::prefLabelUniquePerLanguage([
            ['value' => 'love', 'lang' => 'en'],
            ['value' => 'adoration', 'lang' => 'en'],
        ]));
        // Example 11 (consistent): four scripts/variants, all distinct tags.
        self::assertTrue(Integrity::prefLabelUniquePerLanguage([
            ['value' => '東', 'lang' => 'ja-Hani'],
            ['value' => 'ひがし', 'lang' => 'ja-Hira'],
            ['value' => 'ヒガシ', 'lang' => 'ja-Kana'],
            ['value' => 'higashi', 'lang' => 'ja-Latn'],
        ]));
        // Two untagged preferred labels clash under the untagged-as-one-group reading.
        self::assertFalse(Integrity::prefLabelUniquePerLanguage(['love', 'adoration']));
    }

    public function testLabelFamilyDisjointnessS13(): void
    {
        // Example 13 (not consistent): prefLabel/altLabel clash.
        self::assertFalse(Integrity::labelFamiliesDisjoint(
            [['value' => 'love', 'lang' => 'en']],
            [['value' => 'love', 'lang' => 'en']],
            [],
        ));
        // Example 14 (not consistent): altLabel/hiddenLabel clash.
        self::assertFalse(Integrity::labelFamiliesDisjoint(
            [],
            [['value' => 'love', 'lang' => 'en']],
            [['value' => 'love', 'lang' => 'en']],
        ));
        // Example 15 (not consistent): prefLabel/hiddenLabel clash.
        self::assertFalse(Integrity::labelFamiliesDisjoint(
            [['value' => 'love', 'lang' => 'en']],
            [],
            [['value' => 'love', 'lang' => 'en']],
        ));
        // Example 10 (consistent): each family spans two languages, and no
        // lexical form appears in two families.
        self::assertTrue(Integrity::labelFamiliesDisjoint(
            [['value' => 'animals', 'lang' => 'en'], ['value' => 'animaux', 'lang' => 'fr']],
            [['value' => 'fauna', 'lang' => 'en']],
            [['value' => 'aminals', 'lang' => 'en']],
        ));
    }

    public function testRelatedDisjointnessS27(): void
    {
        // Example 26 (not consistent — https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations):
        // <A> skos:broader <B> ; skos:related <B> — broader ⊑ broaderTransitive (S22).
        self::assertFalse(Integrity::relatedDisjointWithHierarchical(
            ['urn:B'],
            ['urn:B'],
        ));
        // Example 25 (consistent).
        self::assertTrue(Integrity::relatedDisjointWithHierarchical(
            ['urn:C'],
            ['urn:B'],
        ));
        // The S27 note's derived pair (skos:narrowerTransitive).
        self::assertFalse(Integrity::relatedDisjointWithHierarchical(
            ['urn:B'],
            [],
            ['urn:B'],
        ));
    }

    public function testExactMatchDisjointnessS46(): void
    {
        // Example 52 (not consistent — https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping):
        // exactMatch + broadMatch on the same pair.
        self::assertFalse(Integrity::exactMatchDisjointWithOthers(
            ['urn:B'],
            ['urn:B'],
        ));
        // Example 53 (not consistent): exactMatch + relatedMatch.
        self::assertFalse(Integrity::exactMatchDisjointWithOthers(
            ['urn:B'],
            [],
            [],
            ['urn:B'],
        ));
        // The S46 note's derived pair (skos:narrowMatch).
        self::assertFalse(Integrity::exactMatchDisjointWithOthers(
            ['urn:B'],
            [],
            ['urn:B'],
        ));
        // Example 51 (consistent): broadMatch + relatedMatch — only exactMatch is constrained.
        self::assertTrue(Integrity::exactMatchDisjointWithOthers(
            [],
            ['urn:B'],
            [],
            ['urn:C'],
        ));
    }
}
