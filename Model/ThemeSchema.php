<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatRichSnippet\Model;

use Mage2Expert\RichSnippet\Model\Config;

/**
 * Layout argument values that keep the Hyvä theme's own structured data out of the way of the base module
 *
 * Used through xsi:type="helper" layout arguments only; all settings are read from the base module.
 */
class ThemeSchema
{
    /**
     * @param Config $config
     */
    public function __construct(
        private readonly Config $config
    ) {
    }

    /**
     * Whether Hyvä's BreadcrumbList on product and category pages should be skipped
     *
     * The base module prints its own BreadcrumbList there when its Breadcrumbs group is enabled.
     *
     * @return bool
     */
    public function skipCatalogBreadcrumbSchema(): bool
    {
        return $this->config->isGroupEnabled('breadcrumbs');
    }

    /**
     * Whether Hyvä's BreadcrumbList on CMS pages should be skipped
     *
     * @return bool
     */
    public function skipCmsBreadcrumbSchema(): bool
    {
        return $this->config->isGroupEnabled('breadcrumbs') && $this->config->flag('breadcrumbs/cms_pages');
    }

    /**
     * The product page title attribute: Hyvä prints an unquoted itemprop=name the base stripper does not match
     *
     * @return string
     */
    public function productTitleAttribute(): string
    {
        return $this->config->isRemoveMicrodata() ? '' : 'itemprop=name';
    }
}
