<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Skos\Concept;
use Zerotoprod\Skos\ConceptScheme;
use Zerotoprod\Skos\Vocabulary;

final class ConceptSchemeTest extends TestCase
{
    public function testHydratesExample5(): void
    {
        // Example 5 (consistent — https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes):
        // <MyScheme> rdf:type skos:ConceptScheme ; skos:hasTopConcept <MyConcept> .
        // <MyConcept> skos:topConceptOf <MyScheme> .
        $scheme = ConceptScheme::from([
            'iri' => 'urn:MyScheme',
            Vocabulary::hasTopConcept => ['urn:MyConcept'],
        ]);
        self::assertSame(['urn:MyConcept'], $scheme->hasTopConcept);
        self::assertSame([], $scheme->prefLabel);
        self::assertSame([], $scheme->annotations);

        // The S8 inverse (skos:topConceptOf) is asserted on the *concept*
        // side, never mirrored here (§1.5).
        $concept = Concept::from([
            'iri' => 'urn:MyConcept',
            Vocabulary::topConceptOf => ['urn:MyScheme'],
        ]);
        self::assertSame(['urn:MyScheme'], $concept->topConceptOf);
        self::assertSame([], $concept->inScheme); // skos:topConceptOf ⊑ skos:inScheme is entailment, not asserted
    }

    public function testMissingIriThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        ConceptScheme::from([]);
    }
}
