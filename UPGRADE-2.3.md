# UPGRADE FROM `2.2` TO `2.3`

## Configuration

1. The default value of `sylius_core.order_by_identifier` has been changed from `true` to `false`. ([#18956](https://github.com/Sylius/Sylius/pull/18956))

   The `OrderByIdentifierSqlWalker` is no longer enabled by default.
   If your application relies on ordering by identifier, enable it explicitly in your configuration:

   ```yaml
   sylius_core:
       order_by_identifier: true
   ```

## Dependencies

1. The `behat/transliterator` package has been **deprecated** and will be removed in Sylius 3.0.

    Slug generation now **primarily** uses `symfony/string` (`Symfony\Component\String\Slugger\SluggerInterface`).
    When no `$slugger` is injected, the system falls back to `Behat\Transliterator\Transliterator`, but this fallback behavior is deprecated and will be removed in Sylius 3.0.

   The following classes have been updated — if you have extended or decorated them, update your constructor accordingly:

   - `Sylius\Component\Product\Generator\SlugGenerator`:

     ```diff
     -public function __construct()
     +public function __construct(private ?SluggerInterface $slugger)
     ```

     > **Deprecated:** Passing `null` as `$slugger` (or omitting it) is deprecated since Sylius 2.3.
     > When `null` is passed, the generator falls back to `Behat\Transliterator\Transliterator`.
     > Both the nullable argument and the `behat/transliterator` fallback will be removed in Sylius 3.0.

   - `Sylius\Component\Taxonomy\Generator\TaxonSlugGenerator`:

     ```diff
     -public function __construct()
     +public function __construct(private ?SluggerInterface $slugger)
     ```

     > **Deprecated:** Same as above.

   - `Sylius\Bundle\AdminBundle\Generator\TaxonSlugGenerator`:

     ```diff
      public function __construct(
          private BaseTaxonSlugGeneratorInterface $slugGenerator,
     +    private ?SluggerInterface $slugger,
      )
     ```

     > **Deprecated:** Same as above.

   The `StringInflector::nameToSlug()` method has been **deprecated** and will be removed in Sylius 3.0.

2. The minimum required **PHP version** has been raised from `^8.2` to `^8.3`. ([#19034](https://github.com/Sylius/Sylius/pull/19034))

   Ensure your environment runs PHP 8.3 or higher before upgrading.

3. The minimum required **PHPUnit version** has been raised from `^11.5` to `^12.5`. ([#19034](https://github.com/Sylius/Sylius/pull/19034))

   If you have custom test suites extending Sylius test infrastructure, review the [PHPUnit 12 migration guide](https://docs.phpunit.de/en/12.0/migration-guide.html) for breaking changes. The key changes are:
   - PHPDoc annotations (`@dataProvider`, `@test`, `@depends`) are no longer supported — use PHP attributes (`#[DataProvider]`, `#[Test]`, `#[Depends]`) instead.
   - `MockBuilder::addMethods()` has been removed — use anonymous classes or interfaces instead.
   - `createMock()` without expectations now triggers a PHPUnit notice — add the `#[AllowMockObjectsWithoutExpectations]` attribute to your test class to suppress it.
   - `tests/Api/JsonApiTestCase.php` initialization has been moved from the constructor to `setUp()`. If you extend this class and override `__construct()`, migrate your initialization to `setUp()`:

     ```diff
     -public function __construct(?string $name = null, array $data = [], int|string $dataName = '')
     -{
     -    parent::__construct($name, $data, $dataName);
     -    // your initialization
     -}
     +protected function setUp(): void
     +{
     +    parent::setUp();
     +    // your initialization
     +}
     ```

4. The `knplabs/gaufrette` and `knplabs/knp-gaufrette-bundle` packages have been removed.

   The Gaufrette integration has been unusable as a filesystem adapter.
   Since Sylius 2.0 the default filesystem adapter uses Flysystem instead. 

   If your application depends on the Gaufrette packages directly, require them explicitly in your `composer.json`.
