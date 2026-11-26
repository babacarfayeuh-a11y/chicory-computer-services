# 🖥️ Chicory Computer Services — Application Web

Application web complète pour **Chicory Computer Services**, une boutique informatique située **En face Djolof Chicken, Keur Massar, Dakar, Sénégal**.

## 🚀 Services proposés
- 🛒 **Vente** de matériel informatique
- 🔧 **Réparations** avec prise de rendez-vous
- 🛡️ **Réclamations Garantie** avec upload de facture

## ⚙️ Technologies utilisées
- **Backend** : PHP 8.2 / Laravel 12
- **Frontend** : HTML / CSS / JavaScript (Blade)
- **Base de données** : MySQL
- **Auth** : Sessions Laravel + Google OAuth (optionnel)

## 🛠️ Installation locale

### Prérequis
- PHP 8.2+
- Composer
- MySQL (XAMPP recommandé)
- Git

### Étapes

```bash
# 1. Cloner le projet
git clone https://github.com/VOTRE-USERNAME/chicory-computer-services.git
cd chicory-computer-services

# 2. Installer les dépendances PHP
composer install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Configurer la base de données dans .env
# DB_DATABASE=chicory_computer_service
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Créer la base et migrer
php artisan migrate --seed

# 6. Lancer le serveur
php artisan serve
```

L'application sera disponible sur `http://127.0.0.1:8000`

## 👤 Comptes par défaut (après migration --seed)

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Super Admin | superadmin@chicory.com | SuperAdmin@2026 |
| Admin | admin@chicory.com | Admin@2026 |
| Client test | client@chicory.com | Client@2026 |

> ⚠️ **Changez ces mots de passe** avant la mise en production !

## 🧪 Tests

```bash
php artisan test
```

8 tests / 65 assertions — toutes les fonctionnalités du cahier des charges sont couvertes.

## 📍 Localisation
**En face Djolof Chicken, Keur Massar, Dakar, Sénégal**

---
*Développé avec ❤️ pour Chicory Computer Services*
