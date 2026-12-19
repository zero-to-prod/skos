<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

/**
 * The four SKOS classes (§2 Table 1) as the vocabulary-class kinds a
 * resource can carry via rdf:type, valued with their IRIs.
 *
 * Cases are ordered most-specific first: skos:OrderedCollection is a
 * sub-class of skos:Collection (S29), so a term typed
 * skos:OrderedCollection also satisfies skos:Collection. The other three
 * classes are pairwise disjoint (S9: skos:Concept with skos:ConceptScheme;
 * S37: skos:Collection with each of skos:Concept and skos:ConceptScheme), so
 * no further ordering holds — a resource typed skos:Concept cannot also be
 * typed skos:ConceptScheme or skos:Collection without contradicting the SKOS
 * data model.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#vocab
 */
enum ClassKind: string
{
    /** An instance of skos:OrderedCollection — the most specific SKOS class
     * kind (S28/S29: "skos:OrderedCollection is a sub-class of
     * skos:Collection"); the ordered-collection assertion set lives in
     * {@see OrderedCollection}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    case OrderedCollection = 'http://www.w3.org/2004/02/skos/core#OrderedCollection';

    /** An instance of skos:Collection (S28) — "labeled and/or ordered groups
     * of SKOS concepts" (§9.1); the collection assertion set lives in
     * {@see Collection}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections
     */
    case Collection = 'http://www.w3.org/2004/02/skos/core#Collection';

    /** An instance of skos:ConceptScheme (S2) — "an aggregation of one or
     * more SKOS concepts" (§4.1); the scheme assertion set lives in
     * {@see ConceptScheme}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes
     */
    case ConceptScheme = 'http://www.w3.org/2004/02/skos/core#ConceptScheme';

    /** An instance of skos:Concept (S1) — "an idea or notion; a unit of
     * thought" (§3.1); the concept assertion set lives in {@see Concept}.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#concepts
     */
    case Concept = 'http://www.w3.org/2004/02/skos/core#Concept';

    /**
     * True when the SKOS data model directly states the two class kinds are
     * disjoint: skos:Concept with skos:ConceptScheme (S9) and skos:Collection
     * with each of skos:Concept and skos:ConceptScheme (S37).
     *
     * Only the *directly stated* pairs answer true — Appendix A.1 lists
     * disjoint classes exactly this way, and the pairs entailed through the
     * class-inclusion of skos:OrderedCollection (S29: disjointness of a
     * superclass reaches its subclasses) belong to an inference layer, not to
     * this direct snapshot. {@see Integrity::typesDisjoint()} is the graph-side
     * checker over asserted rdf:type lists.
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes (S9)
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections (S37)
     */
    public function directlyDisjointWith(self $other): bool
    {
        return in_array(
            [min($this->name, $other->name), max($this->name, $other->name)],
            [
                ['Collection', 'Concept'],          // S37
                ['Collection', 'ConceptScheme'],    // S37
                ['Concept', 'ConceptScheme'],       // S9
            ],
            true,
        );
    }
}
