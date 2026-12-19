<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;
use Zerotoprod\Rdf\Literal;

/**
 * Represents one skos:Concept assertion set (§3: "an idea or notion; a unit
 * of thought") as a readonly value object: the scheme containment, semantic
 * relations (§8), mapping relations (§10), lexical labels (§5), notation
 * (§6) and documentation properties (§7) asserted on one resource.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#concepts
 *
 * Also usable as an attribute on interfaces/classes whose identity is the
 * concept's IRI. The SKOS data model is an OWL Full ontology defined under
 * the open world assumption (§1.5), so every field records *asserted* values
 * only: the entailments the definitions license (§1.5's
 * skos:semanticRelation example, the S25/S26 inverses, the S21/S22/S40–S42
 * sub-property chains) belong to an inference layer, not to this snapshot.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class Concept
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly
     * instance. Every parameter is optional because DataModel::from()
     * instantiates with `new static()` (no arguments) before hydrating, and
     * the `$iri === null` guard keeps that instantiation path from
     * re-entering hydration. `$annotations` (predicate IRI => values) is
     * spread into the context so the assign callable collects it back; keys
     * naming resolved predicates are consumed by their own properties
     * instead.
     *
     * @param array<string, list<string>> $annotations non-resolved predicate IRI => asserted values
     */
    public function __construct(
        ?string $iri = null,
        array $inScheme = [],
        array $topConceptOf = [],
        array $semanticRelation = [],
        array $broader = [],
        array $narrower = [],
        array $related = [],
        array $broaderTransitive = [],
        array $narrowerTransitive = [],
        array $broadMatch = [],
        array $narrowMatch = [],
        array $relatedMatch = [],
        array $closeMatch = [],
        array $exactMatch = [],
        array $mappingRelation = [],
        array $prefLabel = [],
        array $altLabel = [],
        array $hiddenLabel = [],
        array $notation = [],
        array $note = [],
        array $changeNote = [],
        array $definition = [],
        array $editorialNote = [],
        array $example = [],
        array $historyNote = [],
        array $scopeNote = [],
        array $annotations = [],
    ) {
        if ($iri === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([
            self::iri => $iri,
            self::inScheme => $inScheme,
            self::topConceptOf => $topConceptOf,
            self::semanticRelation => $semanticRelation,
            self::broader => $broader,
            self::narrower => $narrower,
            self::related => $related,
            self::broaderTransitive => $broaderTransitive,
            self::narrowerTransitive => $narrowerTransitive,
            self::broadMatch => $broadMatch,
            self::narrowMatch => $narrowMatch,
            self::relatedMatch => $relatedMatch,
            self::closeMatch => $closeMatch,
            self::exactMatch => $exactMatch,
            self::mappingRelation => $mappingRelation,
            self::prefLabel => $prefLabel,
            self::altLabel => $altLabel,
            self::hiddenLabel => $hiddenLabel,
            self::notation => $notation,
            self::note => $note,
            self::changeNote => $changeNote,
            self::definition => $definition,
            self::editorialNote => $editorialNote,
            self::example => $example,
            self::historyNote => $historyNote,
            self::scopeNote => $scopeNote,
            ...$annotations,
        ]);
        $this->iri = $self->iri;
        $this->inScheme = $self->inScheme;
        $this->topConceptOf = $self->topConceptOf;
        $this->semanticRelation = $self->semanticRelation;
        $this->broader = $self->broader;
        $this->narrower = $self->narrower;
        $this->related = $self->related;
        $this->broaderTransitive = $self->broaderTransitive;
        $this->narrowerTransitive = $self->narrowerTransitive;
        $this->broadMatch = $self->broadMatch;
        $this->narrowMatch = $self->narrowMatch;
        $this->relatedMatch = $self->relatedMatch;
        $this->closeMatch = $self->closeMatch;
        $this->exactMatch = $self->exactMatch;
        $this->mappingRelation = $self->mappingRelation;
        $this->prefLabel = $self->prefLabel;
        $this->altLabel = $self->altLabel;
        $this->hiddenLabel = $self->hiddenLabel;
        $this->notation = $self->notation;
        $this->note = $self->note;
        $this->changeNote = $self->changeNote;
        $this->definition = $self->definition;
        $this->editorialNote = $self->editorialNote;
        $this->example = $self->example;
        $this->historyNote = $self->historyNote;
        $this->scopeNote = $self->scopeNote;
        $this->annotations = $self->annotations;
    }

    /** The context key for the resource's IRI. */
    public const iri = 'iri';

    /**
     * The resource's IRI. `required` throws PropertyRequiredException when
     * the key is absent — SKOS resources are identified by URIs (§2).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
     */
    #[Describe(['required' => true])]
    public string $iri;

    public const inScheme = Vocabulary::inScheme;

    /**
     * skos:inScheme (S3: an instance of owl:ObjectProperty; S4: "the
     * rdfs:range … is the class skos:ConceptScheme"). Repeatable — §4.6.1:
     * "there are no conditions preventing a SKOS concept from taking part in
     * zero, one, or more than one concept scheme" (Example 6). No domain is
     * stated (§4.6.5) — the field lives on the conventional subject type.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    #[Describe(['from' => self::inScheme, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $inScheme;

    public const topConceptOf = Vocabulary::topConceptOf;

    /**
     * skos:topConceptOf (S7: "a sub-property of skos:inScheme"; S8:
     * "owl:inverseOf the property skos:hasTopConcept"). Repeatable — nothing
     * precludes a concept being a top concept of more than one scheme.
     * Absent skos:topConceptOf does not deny top-hood, and the
     * skos:hasTopConcept/S8 mirror values are entailments (§1.5), not
     * asserted data.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    #[Describe(['from' => self::topConceptOf, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $topConceptOf;

    public const semanticRelation = Vocabulary::semanticRelation;

    /**
     * skos:semanticRelation (S18: an instance of owl:ObjectProperty; S19/S20:
     * rdfs:domain and rdfs:range skos:Concept). §1.5: using it "gives license
     * to inferences" — the skos:Concept typings of both ends are entailed,
     * never asserted by this field.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    #[Describe(['from' => self::semanticRelation, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $semanticRelation;

    public const broader = Vocabulary::broader;

    /**
     * skos:broader (S22: a sub-property of skos:broaderTransitive). By
     * convention only used to assert a direct (immediate) hierarchical link,
     * and deliberately "not declared as transitive properties" (§8.1) — the
     * transitive closure is the skos:broaderTransitive layer (inference).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    #[Describe(['from' => self::broader, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $broader;

    public const narrower = Vocabulary::narrower;

    /**
     * skos:narrower (S22: a sub-property of skos:narrowerTransitive; S25:
     * "owl:inverseOf the property skos:broader"). The S25 inverse values are
     * entailments (§1.5), not asserted data.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    #[Describe(['from' => self::narrower, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $narrower;

    public const related = Vocabulary::related;

    /**
     * skos:related (S21: a sub-property of skos:semanticRelation; S23: "an
     * instance of owl:SymmetricProperty"). S27 declares it "disjoint with the
     * property skos:broaderTransitive" (hence, via the S27 note's
     * derivation, with skos:narrowerTransitive) — {@see Integrity::relatedDisjointWithHierarchical()}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    #[Describe(['from' => self::related, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $related;

    public const broaderTransitive = Vocabulary::broaderTransitive;

    /**
     * skos:broaderTransitive (S21/S22; S24: "an instance of
     * owl:TransitiveProperty"). By convention "not used to make assertions"
     * — it holds the transitive closure of the hierarchical links (§8.1),
     * which is inference-layer work this snapshot does not perform.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    #[Describe(['from' => self::broaderTransitive, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $broaderTransitive;

    public const narrowerTransitive = Vocabulary::narrowerTransitive;

    /**
     * skos:narrowerTransitive (S21; S24: an instance of
     * owl:TransitiveProperty; S26: "owl:inverseOf the property
     * skos:broaderTransitive"). Same inference-layer note as
     * {@see self::$broaderTransitive}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    #[Describe(['from' => self::narrowerTransitive, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $narrowerTransitive;

    public const broadMatch = Vocabulary::broadMatch;

    /**
     * skos:broadMatch (S40: a sub-property of skos:mappingRelation; S41: "a
     * sub-property of skos:broader"). S46 declares skos:exactMatch "disjoint
     * with each of the properties skos:broadMatch" (hence, via the S46
     * note's derivation, with skos:narrowMatch) — {@see Integrity::exactMatchDisjointWithOthers()}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    #[Describe(['from' => self::broadMatch, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $broadMatch;

    public const narrowMatch = Vocabulary::narrowMatch;

    /**
     * skos:narrowMatch (S40/S41: a sub-property of skos:narrower; S43:
     * "owl:inverseOf the property skos:broadMatch").
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    #[Describe(['from' => self::narrowMatch, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $narrowMatch;

    public const relatedMatch = Vocabulary::relatedMatch;

    /**
     * skos:relatedMatch (S40/S41: a sub-property of skos:related; S44: "an
     * instance of owl:SymmetricProperty").
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    #[Describe(['from' => self::relatedMatch, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $relatedMatch;

    public const closeMatch = Vocabulary::closeMatch;

    /**
     * skos:closeMatch (S40; S44: "an instance of owl:SymmetricProperty"). §10.1:
     * "in order to avoid the possibility of 'compound errors' when combining
     * mappings across more than two concept schemes, skos:closeMatch is not
     * declared to be a transitive property" — this model does not infer one.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    #[Describe(['from' => self::closeMatch, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $closeMatch;

    public const exactMatch = Vocabulary::exactMatch;

    /**
     * skos:exactMatch (S42: "a sub-property of skos:closeMatch"; S44: "an
     * instance of owl:SymmetricProperty"; S45: "an instance of
     * owl:TransitiveProperty").
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    #[Describe(['from' => self::exactMatch, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $exactMatch;

    public const mappingRelation = Vocabulary::mappingRelation;

    /**
     * skos:mappingRelation (S38: an instance of owl:ObjectProperty; S39: "a
     * sub-property of skos:semanticRelation").
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    #[Describe(['from' => self::mappingRelation, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $mappingRelation;

    public const prefLabel = Vocabulary::prefLabel;

    /**
     * skos:prefLabel (S10: an instance of owl:AnnotationProperty; S11: "a
     * sub-property of rdfs:label"; S12: "the rdfs:range … is the class of RDF
     * plain literals" [RDF-CONCEPTS] — lexical form + optional language tag
     * (§5.1)), held as {@see Literal} value objects so the language tags S14
     * governs survive hydration. No domain is stated (§5.6.1); S14's
     * "no more than one value … per language tag" is checked by
     * {@see Integrity::prefLabelUniquePerLanguage()}, S13's pairwise
     * disjointness by {@see Integrity::labelFamiliesDisjoint()}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    #[Describe(['from' => self::prefLabel, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $prefLabel;

    public const altLabel = Vocabulary::altLabel;

    /**
     * skos:altLabel — same definitions as {@see self::$prefLabel} (S10–S12);
     * for "human-readable representations" alongside the preferred label
     * (§5.1).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    #[Describe(['from' => self::altLabel, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $altLabel;

    public const hiddenLabel = Vocabulary::hiddenLabel;

    /**
     * skos:hiddenLabel — same definitions as {@see self::$prefLabel}
     * (S10–S12); "useful when a user is interacting with a knowledge
     * organization system via a text-based search function" (§5.1).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    #[Describe(['from' => self::hiddenLabel, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $hiddenLabel;

    public const notation = Vocabulary::notation;

    /**
     * skos:notation (S15: "an instance of owl:DatatypeProperty"). Held as
     * {@see Literal} value objects: "by convention, the property skos:notation
     * is only used with a typed literal in the object position of the triple"
     * (§6.5.1) — the datatype IRI denotes the notation system. No cardinality
     * constraint (§6.5.2) and no domain stated (§6.5.5).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notations
     */
    #[Describe(['from' => self::notation, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $notation;

    public const note = Vocabulary::note;

    /**
     * skos:note (S16: "an instance of owl:AnnotationProperty"). "No domain is
     * stated" (§7.5.1) and "no range is stated" (§7.5.2 — effectively
     * rdfs:Resource): a value may be an RDF literal (Example 22, "documentation
     * as an RDF literal") or an IRI (Example 23, "documentation as a document
     * reference" — §7.1's three usage patterns). Values are recorded as
     * carried strings; no SKOS integrity condition depends on their tags or
     * datatype IRIs (S13/S14 govern the label family only).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::note, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $note;

    public const changeNote = Vocabulary::changeNote;

    /**
     * skos:changeNote — "a sub-property of skos:note" (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::changeNote, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $changeNote;

    public const definition = Vocabulary::definition;

    /**
     * skos:definition — "a sub-property of skos:note" (S17); the default
     * `definitionProperty` of ontology-gen's Config, usable on "any type of
     * resource" (§7.5.1, Example 24).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::definition, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $definition;

    public const editorialNote = Vocabulary::editorialNote;

    /**
     * skos:editorialNote — "a sub-property of skos:note" (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::editorialNote, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $editorialNote;

    public const example = Vocabulary::example;

    /**
     * skos:example — "a sub-property of skos:note" (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::example, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $example;

    public const historyNote = Vocabulary::historyNote;

    /**
     * skos:historyNote — "a sub-property of skos:note" (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::historyNote, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $historyNote;

    public const scopeNote = Vocabulary::scopeNote;

    /**
     * skos:scopeNote — "a sub-property of skos:note" (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    #[Describe(['from' => self::scopeNote, 'cast' => [self::class, 'strings'], 'default' => []])]
    public array $scopeNote;

    /** Every context key this model resolves itself; everything else lands in $annotations. */
    private const known = [
        self::iri, self::inScheme, self::topConceptOf,
        self::semanticRelation, self::broader, self::narrower, self::related,
        self::broaderTransitive, self::narrowerTransitive,
        self::broadMatch, self::narrowMatch, self::relatedMatch, self::closeMatch, self::exactMatch, self::mappingRelation,
        self::prefLabel, self::altLabel, self::hiddenLabel, self::notation,
        self::note, self::changeNote, self::definition, self::editorialNote, self::example, self::historyNote, self::scopeNote,
    ];

    /**
     * Every non-resolved predicate (e.g. rdfs:seeAlso, owl:sameAs, extension
     * vocabularies). §1.3: SKOS "can, in more advanced applications, also be
     * used side-by-side with OWL" — those assertions stay here, unmodeled.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#L1045
     */
    #[Describe(['assign' => [self::class, 'collectAnnotations']])]
    public array $annotations;

    /**
     * Object-property and label values as carried: object-property values are
     * IRIs (S3/S18/S30/S38 make the relation properties owl:ObjectProperty),
     * documentation values are literals-or-IRIs (§7.5.2).
     *
     * @return list<string>
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public static function iris(mixed $values): array
    {
        return array_values(array_map('strval', (array) $values));
    }

    /**
     * The skos:note family (§7.5.2): "no range is stated … effectively the
     * class of all resources" — literal lexical forms and IRI strings alike,
     * as carried.
     *
     * @return list<string>
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public static function strings(mixed $values): array
    {
        return self::iris($values);
    }

    /**
     * The lexical-label and notation ranges (S12, §6.5.1): RDF literals [RDF-CONCEPTS],
     * hydrated to {@see Literal} value objects so language tags (S14) and
     * datatype IRIs (notation systems, §6.5.1) survive. A scalar string is a
     * simple literal (no language tag); an array is an RDF/PHP term context
     * (`['value' => …, 'lang' => …]`); an existing {@see Literal} passes
     * through.
     *
     * @return list<Literal>
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    public static function literals(mixed $values): array
    {
        return array_values(array_map(
            static fn ($v) => $v instanceof Literal
                ? $v
                : (is_array($v) ? Literal::from($v) : Literal::from([Literal::value => (string) $v])),
            (array) $values,
        ));
    }

    /**
     * assign callable: $value is always null (data_model.md); the 4-parameter
     * form matches the documented assign signature.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
     */
    public static function collectAnnotations(
        mixed $value,
        array $context,
        ?\ReflectionAttribute $Attribute,
        \ReflectionProperty $Property
    ): array {
        return array_filter($context, static fn ($key) => !in_array($key, self::known, true), ARRAY_FILTER_USE_KEY);
    }

    /** The attribute attached to a generated interface/class whose identity is the concept's IRI.
     * @param class-string $class */
    public static function of(string $class): self
    {
        $a = (new \ReflectionClass($class))->getAttributes(self::class)[0]
            ?? throw new \LogicException("$class is not a skos:Concept assertion set");

        return $a->newInstance();
    }
}
