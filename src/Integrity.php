<?php

declare(strict_types=1);

namespace Zerotoprod\Skos;

use Zerotoprod\Rdf\Literal;

/**
 * The SKOS data model's six integrity conditions (§1.8: an RDF graph is
 * "inconsistent with the SKOS data model if that graph and the SKOS data
 * model … taken together lead to a logical contradiction"; §1.4: integrity
 * conditions "serve primarily to establish whether given data are consistent
 * with the SKOS data model") as static
 * checkers over asserted values: S9 and S37 (class disjointness), S13 and
 * S14 (label disjointness and per-language uniqueness), S27 and S46
 * (semantic-relation and mapping-property disjointness).
 *
 * Every checker answers for the values it is *given* — the asserted snapshot
 * of one resource — and answers `true` (consistent) when nothing clashes.
 * The clashes that only surface after entailments are drawn (Examples 27–29:
 * related × broader through the transitive closures; the §10.6 cycles
 * involving skos:exactMatch/skos:broadMatch/skos:closeMatch) are invisible
 * to an asserted-value check and are deliberately not computed here — they
 * belong to the inference layer (§1.5); each method's docblock names what it
 * cannot see.
 *
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#L434 (§1.8 Conformance)
 * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#L831 (§1.4 Consistency and Integrity)
 */
final class Integrity
{
    /**
     * S9 and S37: `skos:ConceptScheme` is disjoint with `skos:Concept` (S9)
     * and `skos:Collection` is disjoint with each of `skos:Concept` and
     * `skos:ConceptScheme` (S37) — the pairwise check over one resource's
     * asserted rdf:type IRIs.
     *
     * Unrecognized type IRIs are ignored, not clashing: §3.5.1 (Example 3)
     * types one resource `skos:Concept` **and** `owl:Class` and the graph is
     * consistent ("this specification does not make any additional statement
     * about the formal relationship between the class of SKOS concepts and
     * the class of OWL classes"). Pairs entailed through S29's class
     * inclusion (e.g. skos:OrderedCollection with skos:Concept) are *not*
     * checked here — the disjointness of a superclass reaches its subclass
     * only by inference ({@see ClassKind::directlyDisjointWith()} carries the
     * same direct-pairs scope).
     *
     * @param string ...$typeIris one resource's asserted rdf:type IRIs
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#schemes (S9)
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections (S37)
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#concepts (§3.5.1, Example 3)
     */
    public static function typesDisjoint(string ...$typeIris): bool
    {
        $kinds = array_values(array_filter(array_map(
            static fn (string $iri): ?ClassKind => ClassKind::tryFrom($iri),
            $typeIris,
        )));
        foreach ($kinds as $i => $kind) {
            foreach (array_slice($kinds, $i + 1) as $other) {
                if ($kind->directlyDisjointWith($other)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * S13: `skos:prefLabel`, `skos:altLabel` and `skos:hiddenLabel` are
     * "pairwise disjoint properties" — no literal term may be asserted under
     * two of the three predicates on the same resource (Examples 13–15:
     * pref/alt, alt/hidden and pref/hidden clashes, all "not consistent").
     *
     * A literal term is the (lexical form, language tag) pair of an RDF plain
     * literal (§5.1). Clashes only visible after entailments (e.g. a
     * sub-property's value propagating into another family) are not seen.
     *
     * @param array $prefLabel list of {@see Literal} (or plain strings / RDF/PHP term contexts)
     * @param array $altLabel  same shapes
     * @param array $hiddenLabel same shapes
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels (S13, §5.6.3)
     */
    public static function labelFamiliesDisjoint(array $prefLabel, array $altLabel, array $hiddenLabel): bool
    {
        $pref = self::terms($prefLabel);
        $alt = self::terms($altLabel);
        $hidden = self::terms($hiddenLabel);
        foreach ($pref as $term) {
            if (in_array($term, $alt, true) || in_array($term, $hidden, true)) {
                return false;
            }
        }
        foreach ($alt as $term) {
            if (in_array($term, $hidden, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * S14: "A resource has no more than one value of `skos:prefLabel` per
     * language tag" (Example 12 — two `@en` preferred labels, "not
     * consistent").
     *
     * The grouping is by the literal's language tag as carried; the untagged
     * values form one group (two plain-literal preferred labels without tags
     * clash the same way), which is the one reading S14's "per language tag"
     * leaves open for untagged literals — recorded here rather than resolved.
     *
     * @param array $prefLabel list of {@see Literal} (or plain strings / RDF/PHP term contexts)
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#labels (S14)
     */
    public static function prefLabelUniquePerLanguage(array $prefLabel): bool
    {
        $tags = array_map(static fn (Literal $l) => $l->language, Concept::literals($prefLabel));

        return count($tags) === count(array_unique($tags, SORT_STRING));
    }

    /**
     * S27: `skos:related` is "disjoint with the property
     * `skos:broaderTransitive`" — and, per the S27 note ("because
     * skos:related is a symmetric property, and skos:broaderTransitive and
     * skos:narrowerTransitive are inverses, skos:related is therefore also
     * disjoint with skos:narrowerTransitive"), with
     * `skos:narrowerTransitive`. Example 26 is the direct clash
     * (`<A> skos:broader <B> ; skos:related <B>` — broader ⊑ broaderTransitive
     * by S22).
     *
     * Only the values given are checked: the clashes that surface after
     * entailments are drawn (Examples 27–29 — a related clash with the
     * *closure* of the asserted broader links) are not computed; passing the
     * transitive-closure lists of an inference layer in
     * `$broaderTransitive`/`$narrowerTransitive` extends the check to them.
     *
     * @param array $related asserted skos:related object IRIs
     * @param array $broaderTransitive asserted (or inferred) skos:broaderTransitive object IRIs
     * @param array $narrowerTransitive asserted (or inferred) skos:narrowerTransitive object IRIs
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#semantic-relations (S27, Examples 26–29)
     */
    public static function relatedDisjointWithHierarchical(
        array $related,
        array $broaderTransitive = [],
        array $narrowerTransitive = []
    ): bool {
        return self::intersectionEmpty($related, $broaderTransitive)
            && self::intersectionEmpty($related, $narrowerTransitive);
    }

    /**
     * S46: `skos:exactMatch` is "disjoint with each of the properties
     * `skos:broadMatch` and `skos:relatedMatch`" — and, per the S46 note
     * ("because skos:exactMatch is a symmetric property, and skos:broadMatch
     * and skos:narrowMatch are inverses, skos:exactMatch is therefore also
     * disjoint with skos:narrowMatch"), with `skos:narrowMatch`. Examples
     * 52–53 are the direct clashes.
     *
     * The §10.6 cycles involving skos:exactMatch/skos:closeMatch
     * (§10.6.6–§10.6.7) surface only after entailments are drawn and are not
     * computed here.
     *
     * @param array $exactMatch asserted skos:exactMatch object IRIs
     * @param array $broadMatch asserted skos:broadMatch object IRIs
     * @param array $narrowMatch asserted skos:narrowMatch object IRIs
     * @param array $relatedMatch asserted skos:relatedMatch object IRIs
     *
     * @see https://www.w3.org/TR/2009/REC-skos-reference-20090818/#mapping (S46, Examples 52–53)
     */
    public static function exactMatchDisjointWithOthers(
        array $exactMatch,
        array $broadMatch = [],
        array $narrowMatch = [],
        array $relatedMatch = []
    ): bool {
        foreach ([$broadMatch, $narrowMatch, $relatedMatch] as $others) {
            if (!self::intersectionEmpty($exactMatch, $others)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param list<string> $a
     * @param list<string> $b
     */
    private static function intersectionEmpty(array $a, array $b): bool
    {
        return array_intersect(array_map('strval', $a), array_map('strval', $b)) === [];
    }

    /**
     * Literal-term normalization shared by the label checkers: {@see Literal}
     * values pass through, plain strings become untagged simple literals,
     * RDF/PHP term contexts hydrate ({@see Concept::literals()}).
     *
     * @return list<array{0: string, 1: ?string}> (lexical form, language tag) pairs
     */
    private static function terms(array $labels): array
    {
        return array_map(
            static fn (Literal $l): array => [$l->value, $l->language],
            Concept::literals($labels),
        );
    }
}
