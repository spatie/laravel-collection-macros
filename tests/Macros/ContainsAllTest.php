<?php

namespace Spatie\CollectionMacros\Test\Macros;

use Illuminate\Support\Collection;

it('returns true if the collection contains all given items', function (
    bool $expectedResult,
    array $otherItems
) {
    $actualResult = (new Collection(['a', 'b', 'c']))->containsAll($otherItems);

    $this->assertEquals($expectedResult, $actualResult);
})->with([
    [false, ['d', 'e']],
    [false, ['c', 'd']],
    [true, ['b', 'c']],
    [true, []],
]);

it('does not count duplicate items of the collection twice', function () {
    $collection = new Collection(['a', 'a', 'b']);

    expect($collection->containsAll(['a', 'c']))->toBeFalse()
        ->and($collection->containsAll(['a', 'b']))->toBeTrue()
        ->and($collection->containsAll(['a', 'a']))->toBeTrue();
});
