<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/**
 * The SKOS vocabulary: every class and property IRI of the SKOS namespace
 * (§2, Table 1), grouped by the section of the spec that defines each term —
 * the "system of record" snapshot of
 * docs/skos.html (W3C Recommendation 18 August 2009).
 *
 * All URIs in the vocabulary "are constructed by appending a local name
 * (e.g., 'prefLabel') to the SKOS namespace URI" (§2) — so every constant is
 * namespace + local name, resolved by tests/VocabularyTest.php against the
 * table.
 *
 * The SKOS-XL vocabulary (skosxl:, Appendix B, Table 2) is a separate
 * namespace deliberately not carried here (see the design doc's
 * non-representations): its labelRelation mechanism extends the lexical
 * labeling section (§5.6.3) but no candidate object consumes it.
 *
 * The value objects (`Concept`, `ConceptScheme`, `Collection`,
 * `OrderedCollection`) define their field constants in terms of these, so
 * the vocabulary has a single home.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
 */
final class Vocabulary
{
    /** The SKOS namespace URI (§2).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
     */
    public const skos = 'http://www.w3.org/2004/02/skos/core#';

    // Classes — Table 1 rows naming the four SKOS classes, in table order.

    /** The class of SKOS concepts: "an idea or notion; a unit of thought"
     * (§3.1) — an instance of owl:Class (S1); disjoint with
     * skos:ConceptScheme (S9) and, with skos:Collection, (S37).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#concepts
     */
    public const Concept = self::skos . 'Concept';

    /** The class of SKOS concept schemes: "an aggregation of one or more
     * SKOS concepts" (§4.1) — an instance of owl:Class (S2); disjoint with
     * skos:Concept (S9) and skos:Collection (S37).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    public const ConceptScheme = self::skos . 'ConceptScheme';

    /** The class of SKOS collections: "labeled and/or ordered groups of SKOS
     * concepts" (§9.1) — an instance of owl:Class (S28); disjoint with each
     * of skos:Concept and skos:ConceptScheme (S37).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    public const Collection = self::skos . 'Collection';

    /** The class of ordered SKOS collections — a sub-class of skos:Collection
     * (S29), which takes part in S37's disjointness by class inclusion.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    public const OrderedCollection = self::skos . 'OrderedCollection';

    // Properties — Table 1 rows naming the scheme-containment properties.

    /** The subject is in the concept scheme (§4.3 S4: rdfs:range
     * skos:ConceptScheme; no domain is stated — §4.6.5).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    public const inScheme = self::skos . 'inScheme';

    /** The scheme has a top concept (§4.3 S5: rdfs:domain
     * skos:ConceptScheme; S6: rdfs:range skos:Concept).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    public const hasTopConcept = self::skos . 'hasTopConcept';

    /** The concept is a top concept in the scheme — a sub-property of
     * skos:inScheme (S7) and owl:inverseOf skos:hasTopConcept (S8).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    public const topConceptOf = self::skos . 'topConceptOf';

    // Lexical labels (§5).

    /** Alternative lexical label — an instance of owl:AnnotationProperty
     * (S10), a sub-property of rdfs:label (S11) whose rdfs:range is the class
     * of RDF plain literals (S12).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    public const altLabel = self::skos . 'altLabel';

    /** Hidden lexical label — same definitions as skos:altLabel (S10–S12);
     * useful for text-search, not displayed to users (§5.1).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    public const hiddenLabel = self::skos . 'hiddenLabel';

    /** Preferred lexical label — same definitions as skos:altLabel (S10–S12);
     * "a resource has no more than one value of skos:prefLabel per language
     * tag" (S14).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels
     */
    public const prefLabel = self::skos . 'prefLabel';

    // Notations (§6).

    /** A notation — an instance of owl:DatatypeProperty (S15); "by
     * convention, … only used with a typed literal in the object position"
     * (§6.5.1), with no cardinality constraint (§6.5.2) and no domain stated
     * (§6.5.5).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notations
     */
    public const notation = self::skos . 'notation';

    // Documentation properties (§7).

    /** A note — an instance of owl:AnnotationProperty (S16); no domain or
     * range is stated (§7.5.1, §7.5.2), so the super-property of the six
     * specific note types below.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const note = self::skos . 'note';

    /** A change note — a sub-property of skos:note (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const changeNote = self::skos . 'changeNote';

    /** A definition — a sub-property of skos:note (S17); the default
     * definition property of ontology-gen's Config.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const definition = self::skos . 'definition';

    /** An editorial note — a sub-property of skos:note (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const editorialNote = self::skos . 'editorialNote';

    /** An example — a sub-property of skos:note (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const example = self::skos . 'example';

    /** A history note — a sub-property of skos:note (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const historyNote = self::skos . 'historyNote';

    /** A scope note — a sub-property of skos:note (S17).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#notes
     */
    public const scopeNote = self::skos . 'scopeNote';

    // Semantic relations (§8).

    /** A semantic relation — an instance of owl:ObjectProperty (S18) with
     * rdfs:domain skos:Concept (S19) and rdfs:range skos:Concept (S20); the
     * super-property of every SKOS semantic relation (S21).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public const semanticRelation = self::skos . 'semanticRelation';

    /** A direct broader concept — a sub-property of skos:broaderTransitive
     * (S22); by convention only used for direct (immediate) hierarchical
     * links, hence not declared transitive (§8.1).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public const broader = self::skos . 'broader';

    /** A direct narrower concept — a sub-property of skos:narrowerTransitive
     * (S22) and owl:inverseOf skos:broader (S25).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public const narrower = self::skos . 'narrower';

    /** An associative (as opposed to hierarchical) link — a sub-property of
     * skos:semanticRelation (S21) and an instance of owl:SymmetricProperty
     * (S23); disjoint with skos:broaderTransitive (S27) and, by the S27
     * note's symmetry/inverse derivation, with skos:narrowerTransitive.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public const related = self::skos . 'related';

    /** A direct or indirect broader concept — a sub-property of
     * skos:semanticRelation (S21) and an instance of owl:TransitiveProperty
     * (S24); by convention used only for inference, not assertion (§8.1).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public const broaderTransitive = self::skos . 'broaderTransitive';

    /** A direct or indirect narrower concept — a sub-property of
     * skos:semanticRelation (S21), an instance of owl:TransitiveProperty
     * (S24) and owl:inverseOf skos:broaderTransitive (S26); disjoint with
     * skos:related by the S27 note's derivation.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations
     */
    public const narrowerTransitive = self::skos . 'narrowerTransitive';

    // Concept collections (§9).

    /** A member of the collection (S30: an instance of owl:ObjectProperty;
     * S31: rdfs:domain skos:Collection; S32: rdfs:range the union of classes
     * skos:Concept and skos:Collection).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    public const member = self::skos . 'member';

    /** The rdf:List of members of an ordered collection (S33: rdfs:domain
     * skos:OrderedCollection; S34: rdfs:range rdf:List; S35: an instance of
     * owl:FunctionalProperty — at most one value; S36: every item of the
     * list is also a value of skos:member).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    public const memberList = self::skos . 'memberList';

    // Mapping properties (§10).

    /** A mapping relation — an instance of owl:ObjectProperty (S38) and a
     * sub-property of skos:semanticRelation (S39); the super-property of the
     * four mapping properties below (S40).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    public const mappingRelation = self::skos . 'mappingRelation';

    /** A hierarchical mapping link — a sub-property of skos:broader (S41) and
     * of skos:mappingRelation (S40).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    public const broadMatch = self::skos . 'broadMatch';

    /** A close mapping link — a sub-property of skos:mappingRelation (S40)
     * and an instance of owl:SymmetricProperty (S44); "not declared to be a
     * transitive property" to avoid compound errors (§10.1). skos:exactMatch
     * is a sub-property of it (S42).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    public const closeMatch = self::skos . 'closeMatch';

    /** An exact equivalence mapping link — a sub-property of skos:closeMatch
     * (S42), an instance of owl:SymmetricProperty (S44) and
     * owl:TransitiveProperty (S45); disjoint with skos:broadMatch and
     * skos:relatedMatch (S46) and, by the S46 note's derivation, with
     * skos:narrowMatch.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    public const exactMatch = self::skos . 'exactMatch';

    /** A hierarchical mapping link (narrower direction) — a sub-property of
     * skos:narrower (S41) and of skos:mappingRelation (S40), and
     * owl:inverseOf skos:broadMatch (S43).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    public const narrowMatch = self::skos . 'narrowMatch';

    /** An associative mapping link — a sub-property of skos:related (S41) and
     * of skos:mappingRelation (S40), and an instance of
     * owl:SymmetricProperty (S44).
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping
     */
    public const relatedMatch = self::skos . 'relatedMatch';
}
