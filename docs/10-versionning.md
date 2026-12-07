# Convention de commits

Chaque tâche du kanban GitHub est une issue numérotée (`#1`, `#2`…). Les commits y font référence.

## Format

```
<Verbe à l'impératif> <ce qui change> (#<issue>)
```

- Un commit = une modification logique.
- Commencer par un verbe : `Ajoute`, `Corrige`, `Modifie`, `Supprime`, `Renomme`.
- Mettre le numéro d'issue **à la fin**, jamais en début de ligne : une ligne qui commence par `#` est un commentaire pour git et disparaît si le message est écrit dans l'éditeur.

## Lier ou fermer une issue

| Message | Effet |
|---|---|
| `(#3)` | Le commit apparaît dans l'issue 3. |
| `Closes #3` | L'issue 3 est fermée quand le commit arrive sur `main`, et la carte passe en **Done**. |

Utiliser `#n` pour les commits intermédiaires, `Closes #n` pour le commit qui termine la tâche.

## Exemples

```bash
git commit -m "Ajoute le schéma d'infrastructure (#1)"
git commit -m "Ajoute le MCD de l'application" -m "Closes #2"
```

## Corriger le dernier commit (pas encore poussé)

```bash
git commit --amend --no-edit              # ajoute les fichiers indexés, garde le message
git commit --amend -m "Nouveau message"   # change le message
```

`--amend` est une option de `git commit` : elle ne va pas dans le message.
