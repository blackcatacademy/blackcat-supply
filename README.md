# BlackCat Supply Chain

Repo pro hardware/software supply chain tracking (SBOM, dependencies). Integruje s security & governance.

## CLI

```bash
# vygeneruje jednoduchý SBOM z composer.json
php bin/supply sbom:generate ../blackcat-governance

# vypíše registrované vendory/attestace
php bin/supply vendor:list
```

Výsledné SBOM JSON lze uložit do `blackcat-compliance` audit feedu a připojit ke kampaním v `blackcat-governance`.
