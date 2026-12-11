# 1.1.13

- Vorbereitet auf Shopware 6.8: Ab Shopware 6.7.12.0 vergibt das Plugin Angebotsnummern über den Nummernkreis-Generator, der das in 6.8 entfernte Interface ersetzt. Ältere 6.7-Versionen nutzen weiter das Interface. Die Nummern bleiben dieselben.
- Die Service-Definitionen sind von XML auf PHP umgestellt, weil Shopware 6.8 keine XML-Konfiguration mehr lädt. Am Verhalten ändert sich nichts.
- Getestet mit Shopware 6.7.17.0.

# 1.1.12

- Behoben: Unter Shopware 6.7.0 bis 6.7.11 verhinderte das Plugin den Start von Shopware, weil es einen Service voraussetzte, den es erst ab 6.7.12.0 gibt.

# 1.1.11

- Behoben: Eine beim Erstellen des Angebots eingegebene Dokumentnummer „0“ bleibt jetzt erhalten, statt durch die nächste Nummer aus dem Nummernkreis ersetzt zu werden.

# 1.1.10

- Getestet mit Shopware 6.7.16.0.
- Changelog auf Englisch und Deutsch ergänzt.

Frühere Versionen: siehe [Tags auf GitHub](https://github.com/actualizer/ActQuoteDocument/tags).
