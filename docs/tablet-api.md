# API de la tablette Le Flash

Cette API permet à l'application Android du magasin de consulter les commandes et de faire avancer leur préparation.

## Configuration sur Render

Ajouter une variable d'environnement au service Laravel :

- Nom : `LEFLASH_TABLET_API_TOKEN`
- Valeur : un jeton aléatoire long, généré localement.

Pour générer un jeton de 64 caractères hexadécimaux avec PHP :

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Ne pas enregistrer le jeton dans Git et ne pas le publier dans un message ou une capture d'écran.

## Endpoints

Toutes les routes exigent l'en-tête :

```
Authorization: Bearer VOTRE_JETON
Accept: application/json
```

- `GET /api/tablet/orders` : liste les commandes actives.
- `PATCH /api/tablet/orders/{id}` : applique une action à une commande.

Actions acceptées :

- `accept_order` : accepter une nouvelle commande.
- `start_preparing` : commencer la préparation.
- `mark_ready` : signaler que la commande est prête.
- `mark_paid` : confirmer le paiement au magasin.
- `mark_picked_up` : confirmer le retrait après paiement.

La tablette doit utiliser l'adresse HTTPS du site, sans ajouter `/api` à l'adresse saisie dans les réglages : l'application ajoute elle-même le chemin des endpoints.

## Fonctionnement

La tablette actualise la liste toutes les 15 secondes. Le paiement reste effectué au retrait. L'impression des tickets n'est pas encore incluse.
