<?php

namespace Spatie\CollectionMacros\Test\Macros;

use ArrayIterator;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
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

it('preserves the comparison of unique requested values', function () {
    expect(collect([0])->containsAll([0, false]))->toBeTrue()
        ->and(collect([1])->containsAll(['01']))->toBeFalse()
        ->and(collect([1])->containsAll(['1']))->toBeTrue();
});

it('accepts keyed collections and iterables of requested values', function () {
    $collection = collect(['first' => 1, 'second' => 1, 'third' => 2]);

    expect($collection->containsAll(collect(['present' => 2, 'missing' => 3])))->toBeFalse()
        ->and($collection->containsAll(new ArrayIterator([2, 1])))->toBeTrue()
        ->and(collect()->containsAll())->toBeTrue()
        ->and(collect()->containsAll([1]))->toBeFalse();
});

it('compares eloquent models by their primary key', function () {
    $model = (new class () extends Model {})->forceFill(['id' => 1, 'name' => 'original']);
    $updatedModel = (clone $model)->setAttribute('name', 'updated');
    $missingModel = (clone $model)->setAttribute('id', 2);

    expect((new EloquentCollection([$model]))->containsAll([$updatedModel]))->toBeTrue()
        ->and((new EloquentCollection([$model, $model]))->containsAll([$updatedModel]))->toBeTrue()
        ->and((new EloquentCollection([$model, $model]))->containsAll([$model, $missingModel]))->toBeFalse();
});
