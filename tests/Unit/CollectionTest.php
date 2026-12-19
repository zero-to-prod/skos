<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Skos\Collection;
use Zerotoprod\Skos\OrderedCollection;
use Zerotoprod\Skos\Vocabulary;

final class CollectionTest extends TestCase
{
    public function testHydratesExample40(): void
    {
        // Example 40 (consistent — https://www.w3.org/TR/2009/REC-skos-reference-20090818/#collections):
        // <MyCollection> rdf:type skos:Collection ; skos:member <X> , <Y> , <Z> .
        $c = Collection::from([
            'iri' => 'urn:MyCollection',
            Vocabulary::member => ['urn:X', 'urn:Y', 'urn:Z'],
        ]);
        self::assertSame(['urn:X', 'urn:Y', 'urn:Z'], $c->member);
        self::assertSame([], $c->prefLabel);
        self::assertSame([], $c->annotations);
    }

    public function testOrderedCollectionMemberList(): void
    {
        // Example 41 (consistent — #collections): the Turtle collection
        // syntax (...) is an rdf:List (S34); the items hydrate in list order.
        $oc = OrderedCollection::from([
            'iri' => 'urn:MyOrderedCollection',
            Vocabulary::memberList => ['urn:X', 'urn:Y', 'urn:Z'],
        ]);
        self::assertSame(['urn:X', 'urn:Y', 'urn:Z'], $oc->memberList);

        // S35 functionality: at most one list — absent ⇒ null (open world).
        $plain = OrderedCollection::from(['iri' => 'urn:PlainOrdered']);
        self::assertNull($plain->memberList);
        self::assertSame([], $plain->member);
    }

    public function testMemberListDoesNotEntailMember(): void
    {
        // S36 ("every item in the list … is also a value of skos:member") is
        // a definition, and Example 42 works it as an entailment — a snapshot
        // of the asserted graph records only what is asserted.
        $oc = OrderedCollection::from([
            'iri' => 'urn:MyOrderedCollection',
            Vocabulary::memberList => ['urn:X', 'urn:Y'],
        ]);
        self::assertSame([], $oc->member);
    }

    public function testMissingIriThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        Collection::from([]);
    }
}
