# RDC Météo Pro

Application web de prévisions météorologiques pour la République Démocratique du Congo.

## Fonctionnalités

- 📍 Prévisions météorologiques pour 6 villes principales de la RDC
- 📊 Affichage des données actuelles (température, humidité, vent, etc.)
- 📈 Prévisions sur 8 jours
- ⚠️ Système d'alertes météorologiques
- 💾 Cache des données avec MySQL
- 🌐 Interface responsive (mobile, tablette, desktop)

## Structure du Projet

```
rdc-meteo-php/
├── config/
│   ├── database.php          # Configuration de la base de données
│   └── init_db.php           # Script d'initialisation
├── includes/
│   └── functions.php         # Fonctions utilitaires
├── api/
│   ├── cities.php            # API des villes
│   ├── weather.php           # API météo
│   └── alerts.php            # API alertes
├── assets/
│   ├── css/style.css         # Styles CSS
│   └── js/app.js             # JavaScript frontend
├── index.php                 # Page d'accueil
├── composer.json             # Dépendances PHP
└── render.yaml              # Configuration Render
```

## Installation Locale

### Prérequis

- PHP 7.4+
- MySQL 5.7+
- Composer (optionnel)

### Étapes

1. **Cloner le projet**
```bash
git clone <url-du-repo>
cd rdc-meteo-php
```

2. **Configurer la base de données**
```bash
cp .env.example .env
# Éditer .env avec vos paramètres
```

3. **Créer la base de données**
```bash
# Créer la base de données MySQL
mysql -u root -p -e "CREATE DATABASE rdc_meteo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Initialiser les tables
php config/init_db.php
```

4. **Démarrer le serveur local**
```bash
# Avec PHP intégré
php -S localhost:8000

# Ou avec Apache/Nginx
# Configurer le document root vers le répertoire du projet
```

5. **Accéder à l'application**
```
http://localhost:8000
```

## Déploiement sur Render

### Prérequis

- Compte Render (https://render.com)
- Repository GitHub

### Étapes

1. **Pousser le code sur GitHub**
```bash
git add .
git commit -m "Initial commit"
git push origin main
```

2. **Créer un service Web sur Render**
   - Aller sur https://dashboard.render.com
   - Cliquer sur "New +"
   - Sélectionner "Web Service"
   - Connecter votre repository GitHub
   - Configuration:
     - **Name**: rdc-meteo-pro
     - **Runtime**: PHP
     - **Build Command**: `composer install`
     - **Start Command**: `php -S 0.0.0.0:$PORT`
     - **Plan**: Free (ou payant selon vos besoins)

3. **Créer une base de données MySQL**
   - Cliquer sur "New +"
   - Sélectionner "MySQL"
   - Configuration:
     - **Name**: rdc-meteo-db
     - **Plan**: Free
   - Copier les identifiants de connexion

4. **Configurer les variables d'environnement**
   - Dans le service Web, aller à "Environment"
   - Ajouter les variables:
     ```
     APP_ENV=production
     DB_HOST=<host-de-la-base>
     DB_USER=<utilisateur>
     DB_PASSWORD=<mot-de-passe>
     DB_NAME=rdc_meteo
     DB_PORT=3306
     OPENWEATHER_API_KEY=<votre-clé-api>
     ```

5. **Initialiser la base de données**
   - Une fois déployé, accéder à: `https://votre-app.onrender.com/config/init_db.php`
   - Cela créera les tables nécessaires

## Configuration OpenWeatherMap

Pour utiliser les données météorologiques en temps réel:

1. Créer un compte sur https://openweathermap.org/api
2. Générer une clé API gratuite
3. Ajouter la clé dans la variable d'environnement `OPENWEATHER_API_KEY`

**Note**: Sans clé API, l'application utilise des données mock pour la démonstration.

## API Endpoints

### Villes
- `GET /api/cities.php?action=list` - Récupère toutes les villes
- `GET /api/cities.php?action=list&main=1` - Récupère les villes principales
- `GET /api/cities.php?action=get&id=1` - Récupère une ville par ID

### Météo
- `GET /api/weather.php?city_id=1` - Récupère la météo d'une ville
- `GET /api/weather.php?city_id=1&refresh=1` - Force la synchronisation

### Alertes
- `GET /api/alerts.php` - Récupère toutes les alertes
- `GET /api/alerts.php?city_id=1` - Récupère les alertes d'une ville

## Villes Disponibles

1. **Kinshasa** (Kinshasa) - Capitale
2. **Lubumbashi** (Katanga)
3. **Goma** (Nord-Kivu)
4. **Kisangani** (Orientale)
5. **Bukavu** (Sud-Kivu)
6. **Mbuji-Mayi** (Kasai)

Et 4 autres villes secondaires.

## Dépannage

### Erreur de connexion à la base de données
- Vérifier les paramètres dans `.env`
- S'assurer que MySQL est en cours d'exécution
- Vérifier les permissions utilisateur

### Données météo non disponibles
- Vérifier la clé API OpenWeatherMap
- Vérifier la connexion Internet
- Consulter les logs d'erreur

### Application lente
- Vérifier le cache des données
- Optimiser les requêtes SQL
- Augmenter les ressources serveur

## Licence

MIT License - Voir LICENSE.md

## Support

Pour toute question ou problème, veuillez créer une issue sur GitHub.
