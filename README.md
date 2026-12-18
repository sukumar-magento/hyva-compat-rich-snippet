# Mage2Expert Rich Snippets – Hyvä Compatibility

Makes [Mage2Expert Rich Snippets](https://magentoexpert.co.in/extensions/rich-snippet.html) work cleanly on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: Product, Offer, Review, Category, Breadcrumb, Website,
Organization and Local Business JSON-LD, social cards, the microdata clean-up, the admin and the APIs. Its output
is plain JSON-LD and meta tags, so it renders on Hyvä unchanged. Unlike Luma, the Hyvä theme prints structured
data of its own, which this module keeps from duplicating the base module's output:

- **Breadcrumbs**: Hyvä's breadcrumbs print their own `BreadcrumbList` JSON-LD. When Rich Snippets >
  Breadcrumbs is enabled, Hyvä's copy is switched off (with Hyvä's own `skip_ld_json_schema` block flag) on
  product and category pages, and on CMS pages when "Add to CMS Pages" is enabled, so each page has exactly one
  `BreadcrumbList`. With Breadcrumbs disabled, Hyvä's own `BreadcrumbList` is kept.
- **Microdata**: Hyvä prints the product title as `itemprop=name` (without quotes), which is left behind by
  "Remove Magento Default Microdata". With that setting enabled, the attribute is not printed at all on Hyvä.

The visible breadcrumbs and page title are not changed. No templates are replaced and no JavaScript is added.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Rich Snippets](https://magentoexpert.co.in/extensions/rich-snippet.html) (`mage2expert/module-rich-snippet`) 1.x
- Hyvä Theme 1.3 or later

## Installation

```bash
composer require mage2expert/hyva-compat-rich-snippet
bin/magento setup:upgrade
bin/magento cache:flush
```

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
