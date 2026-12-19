<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;
use Zerotoprod\Rdf\Literal;

/**
 * Represents one skos:ConceptScheme assertion set (§4.1: "an aggregation of
 * one or more SKOS concepts") as a readonly value object: the top-concept
 * links plus the lexical labels (§5), notation (§6) and documentation
 * properties (§7) asserted on the scheme itself.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
 *
 * Also usable as an attribute on interfaces/classes whose identity is the
 * scheme's IRI. Disjoint with skos:Concept (S9) and skos:Collection (S37) —
 * {@see ClassKind::directlyDisjointWith()}. §4.6.2: the specification "does
 * not make any statement about the formal relationship between the class of
 * SKOS concept schemes and the class of OWL ontologies", so no OWL-side
 * modeling is attempted here.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class ConceptScheme
{
    use DataModel;

    /**
     * Convenience constructor (see {@see Concept::__construct()} for the
     * optional-parameters/guard/copy pattern the DataModel::from()
     * instantiation path requires).
     *
     * @param array<string, list<string>> $annotations non-resolved predicate IRI => asserted values
     */
    public function __construct(
        ?string $iri = null,
        array $hasTopConcept = [],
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
            self::hasTopConcept => $hasTopConcept,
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
        $this->hasTopConcept = $self->hasTopConcept;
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
     * The scheme's IRI. `required` throws PropertyRequiredException when the
     * key is absent.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    #[Describe(['required' => true])]
    public string $iri;

    public const hasTopConcept = Vocabulary::hasTopConcept;

    /**
     * skos:hasTopConcept (S3: an instance of owl:ObjectProperty; S5: "the
     * rdfs:domain … is the class skos:ConceptScheme"; S6: "the rdfs:range …
     * is the class skos:Concept"). Repeatable — Example 5 is one of a
     * conventionally plural set ("the SKOS concept(s) which are topmost",
     * §4.6.3). The skos:topConceptOf/S8 inverse values are entailments
     * (§1.5), not asserted data. §4.6.3: by convention the top concepts are
     * "topmost in the hierarchical relations for that scheme", but the data
     * model itself does not link skos:hasTopConcept to skos:broader (§4.6.3).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    #[Describe(['from' => self::hasTopConcept, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $hasTopConcept;

    public const prefLabel = Vocabulary::prefLabel;

    /**
     * skos:prefLabel — same definitions as on {@see Concept} (S10–S12: an
     * owl:AnnotationProperty sub-property of rdfs:label whose rdfs:range is
     * the class of RDF plain literals); §5.6.1: "no domain is stated", so
     * labeling any type of resource — a scheme included — is consistent.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    #[Describe(['from' => self::prefLabel, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $prefLabel;

    public const altLabel = Vocabulary::altLabel;

    /**
     * skos:altLabel — same definitions (S10–S12).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    #[Describe(['from' => self::altLabel, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $altLabel;

    public const hiddenLabel = Vocabulary::hiddenLabel;

    /**
     * skos:hiddenLabel — same definitions (S10–S12).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    #[Describe(['from' => self::hiddenLabel, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $hiddenLabel;

    public const notation = Vocabulary::notation;

    /**
     * skos:notation (S15: an instance of owl:DatatypeProperty) — held as
     * {@see Literal} value objects per the §6.5.1 typed-literal convention;
     * no domain is stated (§6.5.5).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notations
     */
    #[Describe(['from' => self::notation, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $notation;

    public const note = Vocabulary::note;

    /**
     * skos:note (S16) — no domain or range stated (§7.5.1, §7.5.2); values
     * recorded as carried strings (literal lexical forms and IRI strings
     * alike).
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
     * skos:definition — "a sub-property of skos:note" (S17).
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
        self::iri, self::hasTopConcept,
        self::prefLabel, self::altLabel, self::hiddenLabel, self::notation,
        self::note, self::changeNote, self::definition, self::editorialNote, self::example, self::historyNote, self::scopeNote,
    ];

    /**
     * Every non-resolved predicate (e.g. rdfs:seeAlso, extension
     * vocabularies) — an open-ended metadata bag, exactly as on {@see Concept}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
     */
    #[Describe(['assign' => [self::class, 'collectAnnotations']])]
    public array $annotations;

    /**
     * Object-property values as carried: skos:hasTopConcept is an
     * owl:ObjectProperty (S3).
     *
     * @return list<string>
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    public static function iris(mixed $values): array
    {
        return array_values(array_map('strval', (array) $values));
    }

    /**
     * The skos:note family (§7.5.2): "no range is stated … effectively the
     * class of all resources".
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
     * The lexical-label and notation ranges (S12, §6.5.1) — see
     * {@see Concept::literals()}.
     *
     * @return list<Literal>
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    public static function literals(mixed $values): array
    {
        return Concept::literals($values);
    }

    /**
     * assign callable (4-parameter form, data_model.md).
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

    /** The attribute attached to a generated interface/class whose identity is the scheme's IRI.
     * @param class-string $class */
    public static function of(string $class): self
    {
        $a = (new \ReflectionClass($class))->getAttributes(self::class)[0]
            ?? throw new \LogicException("$class is not a skos:ConceptScheme assertion set");

        return $a->newInstance();
    }
}
