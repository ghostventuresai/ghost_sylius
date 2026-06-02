# UPGRADE FROM `2.2` TO `2.3`

## Promotions

1. A new `trackUsage` field has been added to promotions and promotion coupons. ([#18966](https://github.com/Sylius/Sylius/pull/18966))

   When `trackUsage` is disabled, the usage counter is neither incremented nor decremented when an order is placed or cancelled.
   This allows promotions and coupons to be used without affecting their usage statistics.

   The following methods have been added to their respective interfaces:

   - `Sylius\Component\Promotion\Model\PromotionInterface`:

     ```php
     public function isTrackUsage(): bool;
     public function setTrackUsage(bool $trackUsage): void;
     ```

   - `Sylius\Component\Promotion\Model\PromotionCouponInterface`:

     ```php
     public function isTrackUsage(): bool;
     public function setTrackUsage(bool $trackUsage): void;
     ```

   If you have custom classes implementing these interfaces, you must add these methods.
   The default value is `true`, preserving the previous behaviour.

2. The `isTrackUsage(): bool` method has been added to `Sylius\Component\Promotion\Generator\ReadablePromotionCouponGeneratorInstructionInterface`

   If you have a custom class implementing this interface, you must add this method.

3. The behaviour of the following eligibility checkers has changed — they now return `true` (eligible) when `trackUsage` is disabled, regardless of how many times the promotion or coupon has already been used

   - `Sylius\Component\Promotion\Checker\Eligibility\PromotionUsageLimitEligibilityChecker`
   - `Sylius\Component\Promotion\Checker\Eligibility\PromotionCouponUsageLimitEligibilityChecker`

   This is consistent with the existing behaviour of `PromotionCouponPerCustomerUsageLimitEligibilityChecker` and prevents non-zero legacy `used` counters from blocking customers after `trackUsage` is turned off.

4. The following usage modifiers now skip promotions and coupons that have `trackUsage` disabled

   - `Sylius\Component\Core\Promotion\Modifier\OrderPromotionsUsageModifier`
   - `Sylius\Bundle\CoreBundle\Doctrine\ORM\Promotion\Modifier\AtomicOrderPromotionsUsageModifier`

   If you have decorated or extended these classes, verify that your implementation also respects the `isTrackUsage()` flag.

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

2. The `knplabs/gaufrette` and `knplabs/knp-gaufrette-bundle` packages have been removed.

   The Gaufrette integration has been unusable as a filesystem adapter.
   Since Sylius 2.0 the default filesystem adapter uses Flysystem instead. 

   If your application depends on the Gaufrette packages directly, require them explicitly in your `composer.json`.
