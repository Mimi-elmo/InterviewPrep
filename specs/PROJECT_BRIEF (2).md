# InterviewPrep — Plateforme de Préparation aux Entretiens Techniques
> **Laravel · PHP · MySQL · IA Générative**

---

## Contexte & Problème

Un développeur web marocain termine sa formation et décroche un entretien technique dans **10 jours** avec une startup SaaS à Casablanca (poste backend Laravel). Il maîtrise beaucoup de concepts, mais de façon éparpillée — sans structure claire, sans visibilité sur ce qu'il maîtrise vraiment.

**Besoin :** Un outil pour organiser ses connaissances par domaine technique, rédiger ses notes de révision, suivre son niveau de maîtrise, et s'entraîner avec des questions d'entretien générées automatiquement.

---

## Stack Technique

| Couche | Techno |
|---|---|
| Backend | PHP / Laravel |
| Base de données | MySQL |
| Frontend | HTML5 / CSS3 |
| IA | API Groq (ou Gemini / Mistral / Together AI) |
| Versionning | Git / GitHub |
| Gestion de projet | Jira (Agile / Scrum / Kanban) |

---

## Modélisation

### Entités (MCD)
- **User** → **Domain** → **Concept** → **GeneratedQuestion**

### Tables (MLD)
- `users` (PK: id)
- `domains` (PK: id, FK: user_id)
- `concepts` (PK: id, FK: domain_id)
- `generated_questions` (PK: id, FK: concept_id)

> ⚠️ MCD & MLD à valider **avant tout code** (rendu lundi)

---

## User Stories

### 🔐 Authentification
| # | Story |
|---|---|
| US1 | Inscription / Connexion / Déconnexion |

### 🗂️ Gestion des Domaines
| # | Story |
|---|---|
| US2 | Voir la liste de mes domaines avec progression (concepts total / maîtrisés) |
| US3 | Créer un domaine (nom + couleur de badge) |
| US4 | Modifier / Supprimer un domaine |

### ✍️ Gestion des Concepts
| # | Story |
|---|---|
| US5 | Lister les concepts d'un domaine avec filtre par statut (À revoir / En cours / Maîtrisé) |
| US6 | Créer un concept (titre, explication, difficulté, statut initial) |
| US7 | Voir le détail d'un concept + questions générées |
| US8 | Modifier un concept |
| US9 | Changer le statut rapidement depuis la liste (sans ouvrir le formulaire) |
| US10 | Supprimer un concept |

### 🤖 Génération IA
| # | Story |
|---|---|
| US11 | Générer 5 questions d'entretien via l'API IA depuis la page détail d'un concept |
| US12 | Voir l'historique de toutes les générations passées pour un concept |
| US13 | Supprimer un lot de questions générées |

### ⭐ Bonus
- Dashboard de progression (stats par statut, meilleur domaine, domaine à revoir)
- Soft deletes sur les concepts avec page "Archivés" et restauration
- Filtre combiné statut + niveau de difficulté

---

## Contraintes Techniques

### Workflow AI-Assisted (obligatoire)
- `AGENTS.md` à la racine — **premier commit du Jour 1**
- Dossier `specs/` avec un fichier `.md` par feature (construit avec un coding agent)
- Commits avec mention claire de l'usage AI
- Coding agent utilisé en **mode Plan** avant **mode Build** pour chaque feature

### Outils IA recommandés
- **Coding agents :** OpenCode, Claude Code, Gemini CLI, GitHub Copilot CLI
- **APIs IA :** Groq (recommandé — free tier, sans CB), Gemini, Mistral, Together AI

### Règles API IA
- Appel via `Http::` facade Laravel — **zéro package externe**
- Clé API dans `.env` uniquement — **jamais dans le code, jamais commitée**
- Gestion des erreurs : message propre si l'API ne répond pas
- Résultat **sauvegardé en base** avant affichage

---

## Critères d'Évaluation

| Critère | Poids |
|---|---|
| Architecture Laravel | 30% |
| Fonctionnalités | 25% |
| Workflow AI-Assisted | 25% |
| Présentation | 20% |

### Architecture Laravel (30%)
- Relations Eloquent sur 4 niveaux : `User → Domain → Concept → GeneratedQuestion`
- Form Request classes pour toutes les validations
- Accessors `statusLabel()` et `difficultyLabel()` fonctionnels
- Appel API IA via `Http::` + résultat sauvegardé en base
- Zéro N+1 vérifié avec Debugbar

### Fonctionnalités (25%)
- CRUD Domains complet
- CRUD Concepts complet + changement de statut rapide
- Génération IA fonctionnelle + affichage + sauvegarde
- Historique des générations visible et supprimable

### Workflow AI-Assisted (25%)
- `AGENTS.md` présent, complet et commité
- `specs/` avec au moins 3 fichiers `.md` de features
- Commits avec mention claire de l'usage AI
- Capacité à expliquer ce que l'agent a généré vs. ce qui a été modifié manuellement

### Présentation (20%)
- Structure respectée avec slides MCD, MLD, et Workflow AI
- Screenshots réels des specs et commits
- Max 30 mots/slide · Min 1 visuel/slide · Police ≥ 24px · Numérotation visible

---

## Livrables

### 1. Repository GitHub
- Minimum **15 commits** avec messages explicites + mention usage AI
- Commits quotidiens obligatoires
- Branches : `feature/domains-crud`, `feature/concepts-crud`, `feature/ai-generation`

### 2. Jira
- Board partagé avec `abderahmane.merradou@gmail.com` avant lundi 13h
- Toutes les US traduites en tickets
- Historique de mouvement des tickets visible

### 3. MCD & MLD
- Rendu lundi — pas de code avant validation
- MCD : entités sans types ni FK
- MLD : tables avec types, PK, FK

### 4. Présentation
Structure obligatoire :
> Titre & Auteur → Contexte & Problème → MCD → MLD → Stack & Outils → Workflow AI-Assisted → Feature AI → Démo live → Ce que l'agent a bien/mal fait → Conclusion

### 5. Dossier `specs/`
- Un fichier `.md` par feature
- Commité dans le repo GitHub (visible publiquement)

### 6. `README.md`

---

## Planning

| Étape | Date |
|---|---|
| Lancement | Lundi 11/05/2026 — 10:00 |
| Rendu MCD & MLD | Lundi 11/05/2026 — avant code |
| Deadline | Vendredi 15/05/2026 — 13:00 |
| Démo live | Vendredi 15/05/2026 |

**Durée :** 5 jours · **Mode :** Individuel

---

## Structure de Présentation — Ordre des Slides

1. Titre & Auteur
2. Contexte & Problème
3. MCD
4. MLD
5. Stack & Outils (Laravel + coding agent + API IA)
6. Workflow AI-Assisted *(screenshots réels des specs et commits)*
7. Feature AI *(comment `Http::` fonctionne)*
8. Démo live
9. Ce que l'agent a bien fait / mal fait ou halluciné
10. Conclusion
