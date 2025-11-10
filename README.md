# backend
Le backend de la plateforme Holinea


# 🚀 Installation et initialisation du projet Holinea sous Windows

## 🧩 Prérequis

Cloner le repo
  ```bash
  git clone https://github.com/Holinea/backend
  ```

Avant de démarrer, assurez-vous d’avoir installé les éléments suivants :

### 1️⃣ PHP
- Téléchargez la version **PHP 8.x (x64 Thread Safe)** depuis le site officiel :  
  👉 [https://windows.php.net/download](https://windows.php.net/download)
- Dézippez l’archive dans `C:\php-x.x.x` (x.x.x étant la version de php)
- Ajoutez `C:\php-x.x.x` au **PATH Windows** :
  - Rechercher *Variables d’environnement* → Modifier la variable `Path` → Ajouter `C:\php`
- Vérifiez l’installation :
  ```bash
  php -v
  ```
  Vous devez voir une sortie similaire à :
  ```
  PHP 8.4.14 (cli) (built: Oct 22 2025 08:49:43)
  ```

### 2️⃣ Visual C++ Redistributable
PHP dépend de bibliothèques Visual C++ :  
se rendre sur [learn.microsoft.com](https://learn.microsoft.com/en-us/cpp/windows/latest-supported-vc-redist?view=msvc-170)

- Téléchargez et installez **les deux versions** :
  - [VC_redist.x64.exe](https://aka.ms/vs/17/release/vc_redist.x64.exe)
  - [VC_redist.x86.exe](https://aka.ms/vs/17/release/vc_redist.x86.exe)

### 3️⃣ PostgreSQL
- Téléchargez PostgreSQL depuis :  
  👉 [https://www.postgresql.org/download/windows/](https://www.postgresql.org/download/windows/)
- Installé avec **pgAdmin** inclus
- L’installeur vous demande de créer un mot de passe pour l’utilisateur super-utilisateur postgres
- Notez bien :
  - Utilisateur : `postgres`
  - Mot de passe : *(défini à l’installation)*
  - Port par défaut : `5432`

- Ajoutez `C:\Program Files\PostgreSQL\18\bin` au **PATH Windows** :
  - Rechercher *Variables d’environnement* → Modifier la variable `Path` → Ajouter `C:\Program Files\PostgreSQL\18\bin`

Cela permet de taper psql directement dans PowerShell ou CMD

- Vérifiez l’installation :
  ```bash
  psql --version
  ```
  Vous devez voir une sortie similaire à :
  ```
  psql (PostgreSQL) 18.0
  ```

### 4️⃣ Composer
- Téléchargez Composer depuis :  
  👉 [https://getcomposer.org/download/](https://getcomposer.org/download/)
- Cliquez sur [Composer-Setup.exe](https://getcomposer.org/Composer-Setup.exe)
- Suivez les instructions d'installation

Cela permet de taper composer directement dans PowerShell ou CMD

- Vérifiez l’installation :
  ```bash
  composer -V
  ```
  Vous devez voir une sortie similaire à :
  ```
  Composer version 2.8.12 2025-09-19 13:41:59
  PHP version 8.4.14 (C:\php-8.4.14-Win32-vs17-x64\php.exe)
  Run the "diagnose" command to get more detailed diagnostics output.
  ```
- Installez tous les paquets avant de démarrer le projet:
  ```bash
  composer install
  ```
  le dossier vendor est créé pour les dépendances (comme par exemple twilio et phpmailer)  

> [!WARNING]  
> la commande `composer install` est obligatoire pour installer les dépendances  
> avant de lancer le serveur

---

## ⚙️ Configuration de l’environnement PHP

1. Ouvrez `php.ini` (dans `C:\php\php.ini`)
2. Décommentez (supprimez le `;` au début des lignes) :
   ```
   extension=pdo_pgsql
   extension=pgsql
   ```
3. Vérifiez la bonne activation :
   ```bash
   php -m | findstr pgsql
   ```
   Résultat attendu :
   ```
   pdo_pgsql
   pgsql
   ```
4. Décommentez (supprimez le `;` au début des lignes) :
   ```
   extension=curl
   ```
5. Vérifiez la bonne activation :
   ```bash
   php -m | findstr curl
   ```
   Résultat attendu :
   ```
   curl
   ```
| Extension PHP | Pourquoi l’activer                                          | 
| ------------- | ----------------------------------------------------------- |
| `pdo_pgsql`   | Permet à PHP de se connecter à PostgreSQL via PDO           | 
| `pgsql`       | Fournit les fonctions PostgreSQL natives                    | 
| `curl`        | Permet d’effectuer des requêtes HTTP vers des APIs externes |


---

## 🗄️ Configuration de la base de données

### 1️⃣ Lancer le terminal PostgreSQL
```bash
psql -U postgres
```

Résultat attendu :
```
Password for user postgres:
```
Saisissez le mot de passe défini lors de l’installation de PostgreSQL (rien ne s'affiche à la saisie, c'est normal, puis tapez Enter)

### 2️⃣ Créer la base de données
```sql
CREATE DATABASE holinea;
```

### 3️⃣ Se connecter à la base
```sql
\c holinea
```

### 4️⃣ Importer le script SQL
Les fichiers `holinea.sql` et `data_inserts.sql` se trouve dans le dossier `backend/database`.

```sql
\i database/holinea.sql
\i database/data_inserts.sql
```
`database/holinea.sql` = structure la DB vide  
`database/data_inserts.sql` = injection des données

### 5️⃣ se deconnter de la base de donnée
```sql
\q
```

pour voir la base de donnée : lancer pgAmin4  
`C:\Program Files\PostgreSQL\18\pgAdmin 4\runtime\pgAdmin4.exe`  
mot de passe demandé : *(défini à l’installation)*


---

## 🔑 Configuration du fichier `credentials.php`

Le fichier credentials.php se trouve dans le dossier :

Chemin : `backend/Content/credentials.php` (ou `Content/credentials.php` selon l'arborescence)

Éditer ce fichier pour indiquer vos identifiants DB :

```php
<?php
$dsn = "pgsql:host=localhost;dbname=holinea";
$login = "postgres";
$mdp = 'votre_mot_de_passe'; // <-- Remplacez ici par votre mot de passe PostgreSQL
?>
```

> [!WARNING]  
> ⚠️ **Important :**  
> Le mot de passe doit correspondre à celui défini lors de l’installation de PostgreSQL.
> Vérifiez également que le nom de la base (holinea) correspond bien à celle créée précédemment.

## 📧 Configuration du service mail `mailService.env`

- Le service mail a été installé avec la commande  
(mais sera installé quand vous aurez intallé tous les paquets avec la commande `composer install`)
```bash
composer require phpmailer/phpmailer
```

- Le fichier sendMail.env se trouve dans le dossier :

Chemin : `backend/sendMail.env`

Éditer ce fichier pour indiquer les identifiants Brevo :  
> [!NOTE]  
> (un compte Gmail et Brevo ont été créé avec le mail contact.holinea@gmail.com)  
> Gmail : identifiant = contact.holinea@gmail.com / mot de passe = Holinea-2025  
> Brevo : identifiant = contact.holinea@gmail.com / mot de passe = Holinea-2025 (version gratuite = 300 mails/jour)

```env
SMTP_HOST=smtp-relay.brevo.com
SMTP_PORT=587
SMTP_USERNAME=9af196001@smtp-brevo.com
SMTP_PASSWORD=la clé SMTP
SMTP_FROM=contact.holinea@gmail.com
SMTP_FROM_NAME=Holinea
```

> [!WARNING]  
> Dans Brevo, vous trouverez les identifiants : [https://app.brevo.com/settings/keys/smtp](https://app.brevo.com/settings/keys/smtp)  
> SMTP_HOST = le Serveur SMTP  
> SMTP_USERNAME = l'identifiant de Connexion  
> SMTP_PASSWORD = la clé SMTP (à créer pour une première activation)  
> SMTP_FROM = le mail utilisé pour se connecter à son compte Brevo  
> Pour des raisons évidentes de sécurité, cette partie du ReadMe devra être modifié/supprimé pour la mise en production car il contient les mots de passes aux différentes comptes. le fichier .env sera à rajouter au .gitignore  
> En production ces varraibles d'environnement seront à renseigner sur le serveur dédié  

- Testez le service :  
  
lancez le serveur
```bash
php -S localhost:8000
```  
et dans un autre terminal
```bash
Invoke-WebRequest -Uri "http://localhost:8000/Utils/sendMail.php" -Method POST -Body @{email="exemple@mail.com"}
```  
  


## ✅ Vérifications finales

| Élément | Commande | Résultat attendu |
|----------|-----------|------------------|
| PHP installé | `php -v` | version affichée |
| PostgreSQL actif | `psql -U postgres` | accès au shell |
| Extensions pgSQL | `php -m \| findstr pgsql` | pdo_pgsql / pgsql |
| Extensions curl | `php -m \| findstr curl` | curl |
| Composer | `composer -V` | version affichée |
| Serveur local | `php -S localhost:8000` | projet accessible (`ctrl + c` pour fermer le serveur) |

---

## 🧠 Lancement du projet

Dans le dossier du projet :
```bash
cd backend
php -S localhost:8000
```

Le projet est accessible à l’adresse :  
👉 [http://localhost:8000](http://localhost:8000)

### Testez l'interaction avec la DB.  
Faites une recherche de praticien sur "Paris", vérifiez que les praticiens s'affichent par exemple.

---

## 🧰 Outils de visualisation de la base

- **pgAdmin** (installé avec PostgreSQL) → interface graphique complète
  Connexion :
  - Host : `localhost`
  - Port : `5432`
  - Database : `holinea`
  - User : `postgres`
  - Password : *(votre mot de passe)*

---

## 💡 Astuce
Si vous souhaitez redémarrer sur une base propre :
```sql
DROP DATABASE holinea;
CREATE DATABASE holinea;
\c holinea
\i database/holinea.sql
```

---

    
# Etapes pour déployer le projet sous Mac

## la base de données

### le serveur Postgres
Sous mac : 
Installer le serveur postgresql : `brew install postgresql`  
Demarrer le serveur postgresql : `brew services start postgresql`  
Créer l'utilisateur postgres : `createuser -s postgres`  
Aller sur postgres en ligne de commande : `psql postgres` -> la ligne de commande `postgres=#`doit apparaître  
affecter le mot de passe à l'utilisateur postgres : `ALTER USER postgres WITH PASSWORD 'monmotdepasse123';`  
Sortir de postgres en ligne de commande : `\q`  

Commandes utiles sous Mac :   
Vérifier que le serveur postgresql est bien lancé ou stoppé: `brew services list`  
Arrêter le server postgresql : `brew services stop postgresql`  

### l'interface pgadmin
1. Installer [pgadmin 4](https://www.pgadmin.org/download/)  

2. Se connecter sur le serveur postgres depuis l'interface pgadmin :  
Au niveau de "servers", clic droit -> register  
Nommer le serveur par exemple "local"  
Dans l'onglet connection :  
Host name : localhost  
Port : 5432  
Maintenance database : postgres  
Username : postgres  
Password : monmotdepasse123  

3. Créer une base de données  
Clique droit sur Databases → Create → Database…  
Dans la fenêtre qui s’ouvre :  
Database name → entre le nom (de preference mettre : holinea)  
Owner → par défaut postgres  
Clique sur Save.  

4. Vérifier  
Dans le menu de gauche, développe Databases.  
Tu devrais voir ta nouvelle base de données apparaître (holinea).  



### Le site web  

1. Installer [MAMP](https://www.mamp.info/en/downloads/)  
Dans le répertoire `htdocs` créer un répertoire "holinea".  
Dans le repertoire "holinea", cloner le repo backend : `git clone https://github.com/Holinea/backend`  

2. Mise en place du serveur Apache
Ouvrir MAMP. Modifier le "document root" vers Applications/MAMP/htdocs/holinea/backend.  
Lancer le serveur Apache.  
Tester sur un navigateur : `http://localhost:8888/`et vérifier l'affichage du site.  

3. Creation des tables et des données
psql -U postgres -d holinea -f /Applications/MAMP/htdocs/holinea/backend/database/holinea.sql
psql -U postgres -d holinea -f /Applications/MAMP/htdocs/holinea/backend/database/data_inserts.sql 

4. Configuration des credentials
il y a deja dans le github le fichier credential.php qui se trouve dans le dossier Content, ou vous devez modifier le mot de passe $mdp et y mettre votre mot de passe créé lors de la mise en place de PgAdmin, et penser a y mettre le bon nom de la base de donnees.

5. Tester l'interaction avec la DB.  
Faites une recherche de praticien sur "Paris", vérifier que les praticiens s'affichent par exemple.  
