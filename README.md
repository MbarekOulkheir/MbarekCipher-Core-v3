
# 🔐 Mbarek Cipher v3.0

## Experimental Research Release


![PHP Badge](https://img.shields.io/badge/PHP-8.2-blue)
![MIT License Badge](https://img.shields.io/badge/License-MIT-green)
![Release v3.0 Badge](https://img.shields.io/badge/Release-v3.0-yellow)

---

## 📌 Overview

Mbarek Cipher est un algorithme de chiffrement expérimental evolutif purement en PHP, basé sur une architecture de transformations multi-dimensionnelles :

    > state dynamique (IV + key dérivés)
    > transformations non-linéaires multi-étapes
    > flux séquentiel réversible

👉 Le projet évolue d’un modèle “multi-dimensionnel expérimental” (v2) vers un cipher stateful structuré (v3).

---

## ⚠️ Avertissement

 ❌ Algorithme non audité cryptographiquement  
 ❌ Ne pas utiliser pour des données sensibles  
✔ Usage : recherche, expérimentation, prototypage

---

## 🧠 Architecture (v3 actuelle)

  🔐 Core design

    Le cipher repose sur 3 piliers :

        - IV + Key → State initial  
        - State évolutif (S[0..4] + globalIndex)  
        - Transformation par round (router + memory + centered update)

  🧩 Pipeline logique  

        IV + Key  
           ↓  
        initS (sha256)  
           ↓  
        State S[5] + globalIndex  
           ↓  
        router() (non-linear mask)  
           ↓  
        memory injection  
           ↓  
        centered state update  
           ↓  
        output byte

---

## ✨ 🔐 Fonctionnalités (v3)

    ✔ Chiffrement / déchiffrement fichier
    ✔ Streaming par blocs
    ✔ State évolutif déterministe
    ✔ IV-based initialization
    ✔ Symétrie encrypt/decrypt validée
    ✔ Header structuré + intégrité
    ✔ Mode fichier + mode texte

---

## 📦 Format fichier (.mbk)

 🔹 Header structure

    magic  
    version  
    algo  
    IV  
    meta (optionnel)  
    checksum_meta  
    header_hash 

 🔹 Payload

    flux chiffré byte-by-byte
    dépendant du state interne

---

## 📊 Propriétés actuelles

    ✔ Symétrie encrypt/decrypt : OK
    ✔ Streaming : OK
    ✔ Entropie : Bon (variable selon data)
    ✔ State deterministic : OK
    ⚠ Complexité élevée (design expérimental)

---

## ⚡ Installation

```bash
git clone https://github.com/OulkheirMbarek/MbarekCipher.git

cd MbarekCipher
```

---

## ⚡ Exemple d’utilisation

```php
require_once 'core/src/CipherV3.php';

use MbarekCipher\Core\CipherV3;

$cipher = new CipherV3(41, 256);

$cipher->encryptFile("input.txt", "output.mbk");
$cipher->decryptFile("output.mbk", "decrypted.txt");
```

---

## 📂 Structure du projet

```text
MbarekCipher/
├── core/
│   ├── src/
│   │   ├── CipherV3.php
│   │   ├── IndexEngine.php
│   │   ├── Header.php
│   │   └── classes/
│
├── lab/          # tests & experiments (non stable)
├── release/      # version publique stable
├── archive/       # anciennes versions
```

---

## 🧪 Tests & validation

* Reversibility encrypt/decrypt  
* Streaming large files  
* State consistency
* Header integrity check

---

## 🧠 Design philosophy (v3)

Le projet passe de :

“multi-dimensional transformation experiment (v2)”

à :

“state-driven deterministic cipher engine (v3)”

---

## 🔐 Principes clés

    * état interne évolutif  
    * non-linéarité contrôlée (router)  
    * mémoire locale + feedback global  
    * dépendance forte à IV + key
---

## 🧭 Roadmap

### v3.0 (actuel)

    stabilisation CipherV3  
    nettoyage architecture  
    freeze logique core  

### v3.1

    optimisation performance
    amélioration avalanche
    audit structure header

### v4.0

refactor architecture avancée (pipeline ou block chaining amélioré)

---

## ⚠️ Limites connues

    complexité CPU élevée 
    analyse cryptographique non formelle
    design expérimental (non standard)
---

## 👤 Auteur

Mbarek Oulkheir  
📧 [oulkheir@gmail.com](mailto:oulkheir@gmail.com)  
🔗 GitHub: <https://github.com/OulkheirMbarek>

📍 Maroc, Haut Atlas

## 📜 Licence

MIT License.

## 🙏 Remerciements / Inspirations

Ce projet a bénéficié d’une assistance IA (ChatGPT) pour :

    * structuration algorithmique
    * optimisation du code PHP
    * exploration de concepts multi-dimensionnels  

---

## 🤝 Contribution

Les retours sont les bienvenus :  

    * bugs  
    * performance  
    * idées d’amélioration  
    * analyses cryptographiques

---

## 🎯 Résultat attendu

    ✔ chiffrement fonctionnel  
    ✔ déchiffrement fiable  
    ✔ structure modulaire propre  
    ✔ projet prêt pour tests publics  
    ✔ base de recherche pour futures versions

---

## 📌 Project Evolution

    - v1 : prototype initial
    - v2 : expérimentation multi-dimensionnelle
    - v3 : architecture state-driven stable

---

## 🖼️ Visualisation

Diagramme simplifié du pipeline de transformation :

![Flowchart Mbarek Cipher](/release/assets/cipherV3_img1.png)  

---
