# Laravel Docker Setup

## 🐳 Démarrage du projet

### Prérequis
- Docker Desktop installé
- Docker Compose

### Lancer l'application

1. **Construire et démarrer les conteneurs:**
```bash
docker-compose up -d --build
```

2. **Installer les dépendances PHP:**
```bash
docker-compose exec app composer install
```

3. **Copier et configurer .env:**
```bash
docker-compose exec app cp .env.example .env
docker-compose exec app php artisan key:generate
```

4. **Exécuter les migrations:**
```bash
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
```

5. **Accéder à l'application:**
- Application: http://localhost:8000
- Vite dev server: http://localhost:5173

## 📦 Services

- **app** - PHP 8.2-FPM avec Laravel
- **nginx** - Serveur web (port 8000)
- **mysql** - Base de données (port 3307)
- **node** - Vite pour les assets frontend (port 5173)

## 🛠️ Commandes utiles

```bash
# Voir les logs
docker-compose logs -f

# Arrêter les conteneurs
docker-compose down

# Redémarrer un service
docker-compose restart app

# Accéder au conteneur PHP
docker-compose exec app bash

# Exécuter Artisan
docker-compose exec app php artisan [command]

# Accéder à MySQL
docker-compose exec mysql mysql -u laravel -psecret laravel
```

## 🗑️ Nettoyage

```bash
# Supprimer les conteneurs et volumes
docker-compose down -v
```
