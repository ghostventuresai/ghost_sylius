<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Bundle\ApiBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class ChangedItemQuantityInCart extends Constraint
{
    public const PRODUCT_NOT_EXIST_ERROR = 'PRODUCT_NOT_FOUND';

    public const PRODUCT_VARIANT_NOT_LONGER_AVAILABLE_ERROR = 'PRODUCT_VARIANT_NOT_AVAILABLE';

    public const PRODUCT_VARIANT_NOT_SUFFICIENT_ERROR = 'INSUFFICIENT_STOCK';

    public string $productNotExistMessage = 'sylius.product.not_exist';

    public string $productVariantNotLongerAvailable = 'sylius.product_variant.not_longer_available';

    public string $productVariantNotSufficient = 'sylius.product_variant.not_sufficient';

    public function validatedBy(): string
    {
        return 'sylius_api_validator_changed_item_quantity_in_cart';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
