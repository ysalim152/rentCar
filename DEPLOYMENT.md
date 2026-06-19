# Guide de Déploiement - RentCar

## Étapes de déploiement local

### 1. Préparation

```bash
# Naviguez vers le répertoire du projet
cd c:\Users\Salim YOUNSI\Documents\GitHub\rentCar

# Vérifiez que PHP est installé
php --version

# Vérifiez que SQLite est disponible
php -m | findstr sqlite
```

### 2. Démarrage du serveur

```bash
# Option 1 : Serveur de développement PHP intégré
php -S localhost:8000 -t public/

# Option 2 : Avec Apache (si installé)
# Configurer le DocumentRoot vers le dossier 'public/'

# Option 3 : Avec Nginx
# Configurer la racine web vers le dossier 'public/'
```

### 3. Accès à l'application

- URL: `http://localhost:8000`
- L'application crée automatiquement la base de données SQLite au premier accès

### 4. Configuration (optionnel)

Modifiez `.env` pour:
- Changer le driver de base de données (sqlite → mysql/pgsql)
- Configurer les identifiants de base de données
- Ajouter d'autres variables d'environnement

## Structure des dossiers

- `public/` : Point d'entrée (index.php) et ressources statiques (CSS, images)
- `app/` : Application (contrôleurs, modèles, services, vues)
- `core/` : Classes utilitaires de base
- `config/` : Fichiers de configuration
- `storage/` : Données persistantes (base SQLite, fichiers upload, etc.)
- `vendor/` : Dépendances externes

## Base de données

### SQLite (par défaut)
- Fichier: `storage/database.sqlite`
- Tables créées automatiquement
- Données de test incluses

### Basculer vers MySQL

1. Modifiez `.env`:
```
DB_DRIVER=mysql
DB_HOST=localhost
DB_DATABASE=rentcar
DB_USERNAME=root
DB_PASSWORD=
```

2. Créez la base de données:
```sql
CREATE DATABASE rentcar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Les tables seront créées automatiquement au premier accès.

## Premiers pas

1. **Accédez à l'application**: `http://localhost:8000`

2. **Créez un compte**:
   - Cliquez sur "Inscription"
   - Remplissez le formulaire avec:
     - Nom: Votre nom
     - Email: votre@email.com
     - Mot de passe: minimum 8 caractères

3. **Explorez les voitures**:
   - La page d'accueil affiche les voitures disponibles
   - Utilisez les filtres pour rechercher (marque, modèle, année, prix)

4. **Réservez une voiture**:
   - Connectez-vous
   - Cliquez sur "Voir les détails" d'une voiture
   - Remplissez le formulaire de réservation

5. **Consultez vos réservations**:
   - Allez à "Mes réservations" dans le menu

## Dépannage

### La base de données ne se crée pas
- Vérifiez que le dossier `storage/` existe et est accessible en écriture
- Vérifiez les permissions du dossier

### Les fichiers CSS ne se chargent pas
- Assurez-vous que le serveur sert correctement les fichiers statiques
- Vérifiez que `public/assets/style.css` existe

### Erreurs de validation
- Les erreurs de validation sont affichées directement sous les champs
- Vérifiez les messages pour corriger votre saisie

### Problèmes de session
- Vérifiez que les sessions PHP sont activées
- Vérifiez les permissions du dossier temp de PHP

## Sécurité en production

Avant de déployer en production:

1. **Mettez à jour les paramètres .env**:
   - Changez le driver vers MySQL/PostgreSQL
   - Utilisez des identifiants de base sécurisés
   - Activez HTTPS

2. **Sécurisez la base de données**:
   - Créez des utilisateurs de base de données avec permissions limitées
   - Sauvegardez régulièrement la base

3. **Configurez les logs**:
   - Activez les logs dans le fichier `core/ErrorHandler.php`
   - Stockez les logs en dehors du répertoire web

4. **Mettez en place des sauvegardes**:
   - Configurez une stratégie de backup
   - Testez régulièrement la restauration

5. **Optimisez les performances**:
   - Activez le cache des sessions
   - Utilisez un serveur HTTP performant (Nginx)

## Support

- Consultez les commentaires dans les fichiers source
- Vérifiez les fichiers de configuration
- Activez le mode debug pour plus d'informations
