# RentCar - Application MVC PHP

Une application web complète pour la location de voitures, construite avec une architecture MVC personnalisée.

## Structure du projet

```
rentCar/
├── app/
│   ├── controllers/          # Contrôleurs (AuthController, CarController, ReservationController, UserController)
│   ├── models/               # Modèles (User, Car, Reservation)
│   ├── services/             # Services métier (AuthService, CarService, ReservationService)
│   └── views/                # Vues (auth, cars, reservations, users, layouts)
├── core/                     # Classes core (Database, Model, Controller, Router, Validator, CsrfToken, ErrorHandler)
├── config/                   # Configuration (database.php)
├── public/                   # Point d'entrée (index.php)
│   └── assets/               # CSS et ressources statiques
├── storage/                  # Stockage (base de données SQLite)
└── vendor/                   # Dépendances externes
```

## Installation

### Prérequis
- PHP 7.4 ou supérieur
- SQLite3 (inclus dans PHP par défaut)

### Étapes

1. **Cloner ou télécharger le projet**
   ```bash
   cd c:\Users\Salim YOUNSI\Documents\GitHub\rentCar
   ```

2. **Configurer l'environnement**
   - Le fichier `.env` est configuré par défaut avec SQLite
   - Modifier si nécessaire pour utiliser MySQL/PostgreSQL

3. **Démarrer le serveur PHP**
   ```bash
   php -S localhost:8000 -t public/
   ```

4. **Accéder à l'application**
   - Ouvrir: `http://localhost:8000`

## Fonctionnalités

- ✅ **Authentification**
  - Inscription avec validation complète
  - Connexion sécurisée (hachage BCRYPT)
  - Protection CSRF sur tous les formulaires
  
- ✅ **Gestion des voitures**
  - Affichage avec pagination
  - Recherche et filtres (marque, modèle, année, prix)
  - Détails des voitures
  
- ✅ **Système de réservation**
  - Création de réservations avec vérification de dates
  - Détection de conflits de réservation
  - Annulation de réservations avant la date
  - Historique des réservations utilisateur

- ✅ **Profil utilisateur**
  - Affichage des informations personnelles
  - Lien vers mes réservations

- ✅ **Sécurité**
  - Validation complète des entrées
  - Échappement des sorties HTML (XSS prevention)
  - Tokens CSRF sur tous les formulaires
  - Hachage des mots de passe (BCRYPT)
  - Gestion globale des erreurs

- ✅ **Design responsive**
  - Interface adaptée aux mobiles
  - Design moderne avec gradients
  - Navigation intuitive

## Utilisateurs de test

Vous pouvez créer un compte ou utiliser des données de test après l'inscription.

## Corrections apportées

### Bugs corrigés
1. **Validator.php** - Correction du problème de variable globale dans `validateMatch`
2. **Validator.php** - Prévention de l'injection SQL dans `validateUnique`
3. **AuthService.php** - Structure des règles de validation corrigée
4. **CarService.php** - Correction des LIMIT/OFFSET pour SQLite (pas de bindValue)
5. **Vues** - Initialisation correcte des variables non définies
6. **Navigation** - Ajout du lien "Mes réservations"
7. **CSS** - Ajout de la classe `.no-results` manquante

### Améliorations
- Gestion robuste des variables potentiellement non définies
- Meilleure gestion des erreurs dans les dates
- Variables défensives partout dans les vues
- Pagination qui conserve les filtres de recherche

## Architecture

L'application utilise le pattern MVC avec:
- **Models**: Classes représentant les entités (User, Car, Reservation)
- **Views**: Templates PHP pour l'affichage
- **Controllers**: Logique de requête/réponse
- **Services**: Logique métier séparée des contrôleurs
- **Core**: Classes utilitaires (Router, Database, Validator, etc.)

## Sécurité

- Toutes les entrées utilisateur sont validées
- Toutes les sorties sont échappées
- Tokens CSRF sur tous les formulaires POST
- Mots de passe hashés avec BCRYPT
- Gestion sécurisée des sessions
- Base de données avec requêtes paramétrées (prévention SQL injection)

## Déploiement

Pour la production:
1. Modifier `.env` avec les vraies données de DB
2. Activer HTTPS
3. Configurer les logs
4. Mettre en place un backup de la DB
5. Utiliser MySQL/PostgreSQL au lieu de SQLite

## Support

Pour toute question ou problème, consultez les fichiers sources commentés dans le dossier `core/`.
