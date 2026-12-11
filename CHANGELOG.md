# 1.1.13

- Prepared for Shopware 6.8: from Shopware 6.7.12.0 on the plugin numbers quotes through the number range generator that replaces the interface removed in 6.8. Older 6.7 releases keep using the interface. The numbers stay the same.
- Service definitions moved from XML to PHP, because Shopware 6.8 no longer loads XML configuration. Nothing changes in behaviour.
- Tested with Shopware 6.7.17.0.

# 1.1.12

- Fixed: on Shopware 6.7.0 to 6.7.11 the plugin prevented Shopware from starting, because it required a service that only exists from 6.7.12.0 on.

# 1.1.11

- Fixed: a document number "0" entered when creating the quote is now kept instead of being replaced by the next number from the number range.

# 1.1.10

- Tested with Shopware 6.7.16.0.
- Added a changelog in English and German.

Earlier versions: see the [tags on GitHub](https://github.com/actualizer/ActQuoteDocument/tags).
