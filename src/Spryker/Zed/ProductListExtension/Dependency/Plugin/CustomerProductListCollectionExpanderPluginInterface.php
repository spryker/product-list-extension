<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductListExtension\Dependency\Plugin;

use Generated\Shared\Transfer\CustomerProductListCollectionTransfer;
use Generated\Shared\Transfer\CustomerTransfer;

/**
 * Use this plugin interface to add product list IDs that apply to a customer.
 */
interface CustomerProductListCollectionExpanderPluginInterface
{
    /**
     * Specification:
     * - Adds the IDs of the product lists that apply to the customer to the given collection.
     * - Adds whitelist IDs to `CustomerProductListCollectionTransfer.whitelistIds` and blacklist IDs to `CustomerProductListCollectionTransfer.blacklistIds`.
     * - Does not remove IDs that are already in the collection.
     * - Returns the given collection.
     *
     * @api
     */
    public function expand(
        CustomerTransfer $customerTransfer,
        CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
    ): CustomerProductListCollectionTransfer;
}
