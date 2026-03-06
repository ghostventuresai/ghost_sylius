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

namespace Sylius\Bundle\ProductBundle\Validator\Constraint;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
final class ProductVariantCombination extends Constraint
{
    public string $message = 'sylius.product_variant.combination';

    /**
     * @param array<string, mixed>|null $options
     * @param array<string>|null $groups
     */
    public function __construct(
        ?array $options = null,
        ?string $message = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options, $groups, $payload);

        $this->message = $message ?? $this->message;
    }

    public function validatedBy(): string
    {
        return 'sylius.validator.product_variant_combination';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
