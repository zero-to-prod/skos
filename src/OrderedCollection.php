<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;
use Zerotoprod\Rdf\Literal;

/**
 * Represents one skos:OrderedCollection assertion set — a twin of
 * {@see Collection} (S29: "skos:OrderedCollection is a sub-class of
 * skos:Collection", so every collection field is available) plus the
 * skos:memberList link (S33–S35). The subclass fact is recorded by the
 * {@see ClassKind} ordering and the docblocks, not by PHP inheritance: the
 * family's value objects are per-assertion-set twins (like
 * `RdfsClass`/`RdfsProperty`), keeping each hydration single-class.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
 *
 * Also usable as an attribute on interfaces/classes whose identity is the
 * ordered collection's IRI.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final readonly class OrderedCollection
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
        array $member = [],
        ?array $memberList = null,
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
            self::member => $member,
            ...($memberList !== null ? [self::memberList => $memberList] : []),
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
        $this->member = $self->member;
        $this->memberList = $self->memberList;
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
     * The ordered collection's IRI. `required` throws
     * PropertyRequiredException when the key is absent.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    #[Describe(['required' => true])]
    public string $iri;

    public const member = Vocabulary::member;

    /**
     * skos:member (S30–S32) — the {@see Collection::$member} field, available
     * to ordered collections because of S29's class inclusion. The S36
     * entailment (the skos:memberList's items are also skos:member values)
     * is not applied — inference (§1.5), and Example 42 works it as one.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    #[Describe(['from' => self::member, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $member;

    public const memberList = Vocabulary::memberList;

    /**
     * skos:memberList (S33: "the rdfs:domain … is the class
     * skos:OrderedCollection"; S34: "the rdfs:range … is the class
     * rdf:List"; S35: "an instance of owl:FunctionalProperty"). Held as the
     * ordered item IRIs of the list: the list's internal cell structure
     * (rdf:first/rdf:rest/rdf:nil) is the rdf package's domain (Tier 1
     * candidate #3); order survives the flat list. S35's functionality makes
     * this a single value — absent ⇒ `null` (open world, §1.5; the cast owns
     * absence, because DataModel runs `cast` even when the key is absent
     * while `nullable` only fires when there is no cast and `default =>
     * null` is not allowed). §9.6.2 (Example 43): two values are consistent
     * but "entails nonsense" — a per-instance check cannot see it without
     * RDF-SEMANTICS's syntactic well-formedness extensions, so none runs.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    #[Describe(['from' => self::memberList, 'cast' => [self::class, 'nullableIris']])]
    public ?array $memberList;

    public const prefLabel = Vocabulary::prefLabel;

    /**
     * skos:prefLabel — same definitions as on {@see Collection} (S10–S12;
     * §5.6.1 open domain).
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
     * skos:notation (S15) — held as {@see Literal} value objects per the
     * §6.5.1 typed-literal convention; no domain stated (§6.5.5).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notations
     */
    #[Describe(['from' => self::notation, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $notation;

    public const note = Vocabulary::note;

    /**
     * skos:note (S16) — no domain or range stated (§7.5.1, §7.5.2); values
     * recorded as carried strings.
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
        self::iri, self::member, self::memberList,
        self::prefLabel, self::altLabel, self::hiddenLabel, self::notation,
        self::note, self::changeNote, self::definition, self::editorialNote, self::example, self::historyNote, self::scopeNote,
    ];

    /**
     * Every non-resolved predicate (e.g. skos:inScheme per §4.6.5's open
     * domain, rdfs:seeAlso, extension vocabularies) — an open-ended metadata
     * bag, exactly as on {@see Concept}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
     */
    #[Describe(['assign' => [self::class, 'collectAnnotations']])]
    public array $annotations;

    /**
     * Object-property values as carried: skos:member and skos:memberList are
     * owl:ObjectProperty (S30).
     *
     * @return list<string>
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    public static function iris(mixed $values): array
    {
        return array_values(array_map('strval', (array) $values));
    }

    /**
     * Absent skos:memberList ⇒ `null` (open world, S35 functionality);
     * presence ⇒ the ordered item IRIs (S34).
     *
     * @return list<string>|null
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    public static function nullableIris(mixed $values): ?array
    {
        return $values === null ? null : self::iris($values);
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

    /** The attribute attached to a generated interface/class whose identity is the ordered collection's IRI.
     * @param class-string $class */
    public static function of(string $class): self
    {
        $a = (new \ReflectionClass($class))->getAttributes(self::class)[0]
            ?? throw new \LogicException("$class is not a skos:OrderedCollection assertion set");

        return $a->newInstance();
    }
}
