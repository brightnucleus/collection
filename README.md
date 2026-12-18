BrightNucleus Collection
========================

Provide an abstract to work with WordPress entities through collections.

Benefits:

- Any collection of elements has basic manipulation that doesn't require knowledge about the type.
- All collections can be filtered using `Criteria`, which can work before just as well as after hydration. If the requirements are met, the actual query is only done when you access an individual element inside of the collection.
- ...

**This package is experimental and untagged.** It uses Doctrine Collections
1.4 or later in the 1.x line, or 2.x. Version 1.3 lacks the query operators
for matching prefixes and suffixes. Version 3 changes the return type of
`add()` to void, which conflicts with the collection's boolean result.

Run `composer test:unit` for the database-free suite. For integration tests,
set `WP_TESTS_DIR` to a configured WordPress test library with a disposable
database and run `vendor/bin/phpunit -c phpunit-integration.xml`. Check the
reported test count because the bootstrap can exit early if the library is
missing.
