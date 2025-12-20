# Guide de Configuration Rapide - Système de Gestion des Produits

## 🚀 Démarrage Rapide

### Option 1 : Utiliser SQLite (Recommandé pour les tests)

1. **Créer le fichier de base de données SQLite**
```powershell
New-Item -Path "database\database.sqlite" -ItemType File -Force
```

2. **Modifier le fichier .env**
```env
DB_CONNECTION=sqlite
# Commenter ou supprimer les lignes suivantes :
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

3. **Exécuter les migrations et seeders**
```powershell
php artisan migrate:fresh
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=ProductSeeder
```

4. **Lancer le serveur**
```powershell
php artisan serve
```

5. **Accéder à l'application**
   - Ouvrir : http://localhost:8000/products

---

### Option 2 : Utiliser MySQL avec XAMPP/WAMP

1. **Démarrer MySQL** (via XAMPP/WAMP)

2. **Créer la base de données**
   - Ouvrir phpMyAdmin : http://localhost/phpmyadmin
   - Créer une nouvelle base de données : `laravel`

3. **Configurer .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

4. **Exécuter les migrations**
```powershell
php artisan migrate:fresh
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=ProductSeeder
```

5. **Lancer le serveur**
```powershell
php artisan serve
```

---

### Option 3 : Utiliser Docker

1. **Démarrer les conteneurs**
```powershell
docker-compose up -d
```

2. **Exécuter les migrations dans le conteneur**
```powershell
docker-compose exec app php artisan migrate:fresh
docker-compose exec app php artisan db:seed --class=CategorySeeder
docker-compose exec app php artisan db:seed --class=ProductSeeder
```

3. **Accéder à l'application**
   - URL selon votre configuration Docker

---

## 📋 Commandes Utiles

### Migrations
```powershell
# Exécuter toutes les migrations
php artisan migrate

# Réinitialiser et recréer toutes les tables
php artisan migrate:fresh

# Réinitialiser et peupler les données
php artisan migrate:fresh --seed
```

### Seeders
```powershell
# Exécuter tous les seeders
php artisan db:seed

# Exécuter un seeder spécifique
php artisan db:seed --class=ProductSeeder
```

### Cache
```powershell
# Vider tous les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Routes
```powershell
# Voir toutes les routes
php artisan route:list

# Voir uniquement les routes products
php artisan route:list --path=products
```

---

## 🧪 Tests de Fonctionnalités

### 1. Tester la Création
```
1. Aller à : http://localhost:8000/products/create
2. Remplir tous les champs
3. Cliquer sur "Enregistrer"
4. Vérifier la redirection et le message de succès
```

### 2. Tester la Validation
```
1. Créer un produit avec un nom
2. Essayer de créer un autre produit avec le même nom
3. Vérifier : "Ce nom de produit existe déjà."
```

### 3. Tester le Filtre par Catégorie
```
1. Aller à : http://localhost:8000/products
2. Sélectionner une catégorie dans le dropdown
3. Cliquer sur "Filtrer"
4. Vérifier que seuls les produits de cette catégorie s'affichent
```

### 4. Tester la Recherche
```
1. Taper un nom partiel dans le champ recherche
2. Cliquer sur "Filtrer"
3. Vérifier les résultats correspondants
```

### 5. Tester le Tri
```
1. Sélectionner "Prix croissant"
2. Vérifier l'ordre des prix (du plus petit au plus grand)
3. Sélectionner "Prix décroissant"
4. Vérifier l'ordre des prix (du plus grand au plus petit)
```

### 6. Tester la Modification
```
1. Cliquer sur "Modifier" pour un produit
2. Changer le prix
3. Enregistrer
4. Vérifier que le prix a été mis à jour
```

### 7. Tester la Suppression
```
1. Cliquer sur "Supprimer" pour un produit
2. Confirmer la suppression
3. Vérifier que le produit a été supprimé de la liste
```

---

## 🔧 Résolution de Problèmes

### Problème : "Base table or view not found"
```powershell
# Solution : Exécuter les migrations
php artisan migrate:fresh
```

### Problème : "SQLSTATE[HY000] [2002]"
```
Solution :
1. Vérifier que MySQL/MariaDB est démarré
2. Ou utiliser SQLite (voir Option 1)
```

### Problème : "Class 'Product' not found"
```powershell
# Solution : Recharger l'autoloader
composer dump-autoload
```

### Problème : Erreur 419 (CSRF Token)
```
Solution :
1. Vérifier que @csrf est dans les formulaires
2. Vider le cache : php artisan cache:clear
```

### Problème : Validation en anglais
```
Solution :
1. Vérifier config/app.php : 'locale' => 'fr'
2. Vérifier que lang/fr/validation.php existe
3. Vider le cache : php artisan config:clear
```

---

## 📊 Données de Test

Le seeder ProductSeeder crée 10 produits d'exemple :
- Ordinateur Portable Dell XPS 13 (1299.99€)
- iPhone 15 Pro (1199.00€)
- Samsung Galaxy S24 (899.00€)
- MacBook Pro 14" (2499.00€)
- Sony WH-1000XM5 (399.00€)
- iPad Air (699.00€)
- Samsung Galaxy Tab S9 (599.00€)
- AirPods Pro 2 (279.00€)
- Dell UltraSharp 27" (549.00€)
- Logitech MX Master 3S (99.00€)

---

## 🎯 URLs Principales

- **Liste des produits** : http://localhost:8000/products
- **Créer un produit** : http://localhost:8000/products/create
- **Modifier un produit** : http://localhost:8000/products/{id}/edit

---

## ✅ Checklist de Vérification

- [ ] Base de données configurée
- [ ] Migrations exécutées
- [ ] Catégories créées
- [ ] Produits créés
- [ ] Serveur Laravel démarré
- [ ] Page /products accessible
- [ ] Création de produit fonctionne
- [ ] Validation en français fonctionne
- [ ] Filtres fonctionnent
- [ ] Recherche fonctionne
- [ ] Tri fonctionne
- [ ] Modification fonctionne
- [ ] Suppression fonctionne
- [ ] Statistiques affichées

---

**Bon développement ! 🚀**
