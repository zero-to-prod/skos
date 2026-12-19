<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\Literal;
use Zerotoprod\Skos\Concept;
use Zerotoprod\Skos\Vocabulary;

#[Concept('urn:concept:animals', inScheme: ['urn:scheme:zoo'], prefLabel: ['animals'])]
interface AnimalsConcept {}

final class ConceptTest extends TestCase
{
    public function testHydratesTheSpecExampleGraphs(): void
    {
        // Example 25 (consistent — https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations):
        // <A> skos:broader <B> ; skos:related <C> .
        $a = Concept::from([
            'iri' => 'urn:A',
            Vocabulary::broader => ['urn:B'],
            Vocabulary::related => ['urn:C'],
        ]);
        self::assertSame(['urn:B'], $a->broader);
        self::assertSame(['urn:C'], $a->related);
        self::assertSame([], $a->narrower);          // S25's inverse is entailment, not asserted
        self::assertSame([], $a->broaderTransitive); // the closure is inference, not asserted
        self::assertSame([], $a->annotations);       // nothing unmodeled in this graph

        // Example 6 (consistent — #schemes, §4.6.1): <MyConcept>
        // skos:inScheme <MyScheme> , <AnotherScheme> — a concept may take
        // part in more than one concept scheme.
        $multi = Concept::from([
            'iri' => 'urn:MyConcept',
            Vocabulary::inScheme => ['urn:MyScheme', 'urn:AnotherScheme'],
        ]);
        self::assertSame(['urn:MyScheme', 'urn:AnotherScheme'], $multi->inScheme);
    }

    public function testLabelsHydrateToRdfLiterals(): void
    {
        // Example 10 (consistent — #labels): two languages of preferred and
        // alternative labels plus the hidden label, carried as RDF plain
        // literals (S12) so the language tags S14 governs survive.
        $c = Concept::from([
            'iri' => 'urn:MyResource',
            Vocabulary::prefLabel => [
                ['value' => 'animals', 'lang' => 'en'],
                ['value' => 'animaux', 'lang' => 'fr'],
            ],
            Vocabulary::altLabel => [
                ['value' => 'fauna', 'lang' => 'en'],
                ['value' => 'faune', 'lang' => 'fr'],
            ],
            Vocabulary::hiddenLabel => [['value' => 'aminals', 'lang' => 'en']],
        ]);
        self::assertSame('animals', $c->prefLabel[0]->value);
        self::assertSame('en', $c->prefLabel[0]->language);
        self::assertSame('fr', $c->prefLabel[1]->language);
        self::assertSame('fauna', $c->altLabel[0]->value);
        self::assertSame('en', $c->hiddenLabel[0]->language);
        self::assertSame([], $c->notation);
    }

    public function testNotationHydratesTheTypedList(): void
    {
        // Example 20 (consistent — #notations): the notation is a typed
        // literal (§6.5.1) whose datatype IRI denotes the notation system.
        $c = Concept::from([
            'iri' => 'http://example.com/ns/MyConcept',
            Vocabulary::notation => [
                ['value' => '303.4833', 'datatype' => 'http://example.com/ns/MyNotationDatatype'],
            ],
        ]);
        self::assertSame('303.4833', $c->notation[0]->value);
        self::assertSame('http://example.com/ns/MyNotationDatatype', $c->notation[0]->datatype);
        self::assertNull($c->notation[0]->language);
    }

    public function testDocumentationPropertiesCarryAnyRange(): void
    {
        // Example 24 (consistent — #notes, §7.5.1): skos:definition on a
        // resource of type owl:Class — no domain is stated, and this repo's
        // own WebsiteUserOntology.ttl asserts the same predicate. The
        // definition string is Example 24's own; the strings cast carries the
        // lexical form (the @en tag is not modeled, §7.5.2's open range).
        $c = Concept::from([
            'iri' => 'urn:Protein',
            Vocabulary::definition => [
                'A physical entity consisting of a sequence of amino-acids; a protein monomer; a single polypeptide chain. An example is the EGFR protein.',
            ],
            Vocabulary::note => ['urn:MyNote'],      // Example 23: a document reference (IRI) is a consistent value
        ]);
        self::assertSame(['A physical entity consisting of a sequence of amino-acids; a protein monomer; a single polypeptide chain. An example is the EGFR protein.'], $c->definition);
        self::assertSame(['urn:MyNote'], $c->note);
    }

    public function testSideBySideOwlRidesTheAnnotationsBag(): void
    {
        // Example 3 (consistent — #concepts, §3.5.1): <MyConcept> rdf:type
        // skos:Concept , owl:Class — §1.3: SKOS "can … be used side-by-side
        // with OWL" — the OWL-side assertions are unmodeled metadata.
        $c = Concept::from([
            'iri' => 'urn:MyConcept',
            'http://www.w3.org/1999/02/22-rdf-syntax-ns#type' => ['http://www.w3.org/2002/07/owl#Class'],
        ]);
        self::assertSame(['http://www.w3.org/2002/07/owl#Class'], $c->annotations['http://www.w3.org/1999/02/22-rdf-syntax-ns#type']);
    }

    public function testAttributeRoute(): void
    {
        $a = Concept::of(AnimalsConcept::class);
        self::assertSame('urn:concept:animals', $a->iri);
        self::assertSame(['urn:scheme:zoo'], $a->inScheme);
        self::assertSame('animals', $a->prefLabel[0]->value);
    }

    public function testConstructorRoute(): void
    {
        $c = new Concept(
            iri: 'urn:love',
            broader: ['urn:emotion'],
            prefLabel: [new Literal('love', 'en')],
        );
        self::assertSame(['urn:emotion'], $c->broader);
        self::assertSame('love', $c->prefLabel[0]->value);
        self::assertSame('en', $c->prefLabel[0]->language);
        self::assertSame([], $c->topConceptOf);
        self::assertSame([], $c->annotations);
    }

    public function testMissingIriThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        Concept::from([]);
    }
}
