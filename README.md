# Portfolio — Docker

Ce dépôt contient deux applications :

- `frontend/` : le portfolio en Vue + Vite ;
- `backend/` : l'API PHP qui gère notamment le formulaire de contact.

Docker permet de lancer ces deux applications de façon identique sur n'importe quel ordinateur qui possède Docker. Au lieu d'installer séparément Node.js, PHP et Nginx, Docker les exécute dans des conteneurs prêts à l'emploi.

## 1. Ce que Docker lance dans ce projet

```text
Navigateur → http://localhost:8080 → frontend (Nginx + Vue compilé)
                                         │
                                         └── /api/contact.php → backend (PHP + Apache)
```

Le navigateur ne contacte que le frontend sur le port `8080`. Nginx envoie ensuite les requêtes commençant par `/api/` vers le backend PHP, sur le réseau Docker interne.

Les fichiers utiles sont :

| Fichier | Rôle |
| --- | --- |
| `docker-compose.yml` | Démarre ensemble le frontend et le backend. |
| `frontend/Dockerfile` | Compile Vue/Vite puis sert les fichiers avec Nginx. |
| `backend/dockerfile` | Crée l'image PHP/Apache du backend. |
| `docker/nginx/default.conf` | Sert Vue et transfère `/api/` vers le backend. |
| `backend/.env` | Contient les identifiants SMTP locaux, sans être envoyé sur GitHub. |
| `backend/.env.example` | Modèle sans secrets à copier pour créer `.env`. |
| `.dockerignore` | Empêche d'envoyer les fichiers inutiles ou secrets dans les images Docker. |

> Sous Windows, `backend/dockerfile` fonctionne avec Docker Compose. Ne renomme pas ce fichier sans mettre à jour `docker-compose.yml`.

## 2. Installer Docker Desktop (Windows)

1. Télécharge et installe [Docker Desktop](https://www.docker.com/products/docker-desktop/).
2. Pendant l'installation, accepte l'utilisation de WSL 2 si Docker le demande.
3. Redémarre Windows si nécessaire.
4. Ouvre Docker Desktop et attends que son état indique qu'il fonctionne.
5. Dans PowerShell, vérifie l'installation :

```powershell
docker --version
docker compose version
```

Si une version est affichée pour les deux commandes, Docker est prêt.

## 3. Préparer le projet après un clonage GitHub

Place-toi à la racine du dépôt :

```powershell
cd C:\Users\HP\Desktop\PROJETS\Portfolio
```

Crée le fichier local des variables d'environnement du backend :

```powershell
Copy-Item backend\.env.example backend\.env
```

Ouvre ensuite `backend/.env` et complète les valeurs :

```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=ton-adresse@gmail.com
MAIL_PASSWORD=ton-nouveau-mot-de-passe-application
MAIL_RECEIVER=ton-adresse@gmail.com
```

Pour Gmail, `MAIL_PASSWORD` doit être un **mot de passe d'application** et non ton mot de passe Gmail habituel.

Ne publie jamais `backend/.env`. Il est ignoré par Git et Docker grâce aux règles de sécurité du projet.

## 4. Construire et démarrer le projet

Depuis la racine :

```powershell
docker compose up --build
```

Cette commande :

1. télécharge les images de base la première fois ;
2. installe les dépendances du frontend ;
3. exécute `npm run build` pour créer le frontend final ;
4. crée les images `portfolio-frontend` et `portfolio-backend` ;
5. démarre les deux conteneurs.

Quand les services sont lancés, ouvre :

```text
http://localhost:8080
```

Laisse cette fenêtre PowerShell ouverte tant que tu souhaites voir les journaux. Pour arrêter le projet, utilise `Ctrl + C` puis :

```powershell
docker compose down
```

## 5. Lancer Docker en arrière-plan

Pour garder le projet en cours d'exécution sans laisser la console ouverte :

```powershell
docker compose up --build -d
```

Vérifie les services :

```powershell
docker compose ps
```

Le résultat attendu contient :

- `portfolio-frontend-1` avec `0.0.0.0:8080->80/tcp` ;
- `portfolio-backend-1` en état `Up`.

Pour arrêter les services :

```powershell
docker compose down
```

## 6. Commandes utiles au quotidien

```powershell
# Démarrer sans reconstruire les images
docker compose up -d

# Reconstruire après une modification du code ou des Dockerfile
docker compose up --build -d

# Voir les journaux de tous les services
docker compose logs -f

# Voir seulement les journaux du frontend ou du backend
docker compose logs -f frontend
docker compose logs -f backend

# Voir l'état des conteneurs
docker compose ps

# Arrêter et supprimer les conteneurs (les images restent présentes)
docker compose down

# Tout reconstruire sans utiliser le cache Docker
docker compose build --no-cache
docker compose up -d
```

## 7. Si la page ne s'affiche pas

1. Vérifie que Docker Desktop est ouvert.
2. Vérifie les conteneurs :

```powershell
docker compose ps
```

3. S'ils ne sont pas démarrés, lance :

```powershell
docker compose up --build -d
```

4. Consulte les erreurs :

```powershell
docker compose logs --tail 100 frontend backend
```

5. Vérifie que `http://localhost:8080` est bien l'adresse utilisée. Ce projet n'utilise pas le port Vite habituel (`5173`) une fois dans Docker.
6. Si le navigateur garde une ancienne version, utilise `Ctrl + F5`.

Si le port `8080` est déjà utilisé par une autre application, change dans `docker-compose.yml` :

```yaml
ports:
  - "8081:80"
```

Puis ouvre `http://localhost:8081`.

## 8. Comprendre les Dockerfile de ce projet

### Frontend

Le Dockerfile du frontend est construit en deux étapes :

1. une image Node.js installe les paquets et construit le site dans `dist/` ;
2. une image Nginx, plus légère, sert uniquement les fichiers produits.

La variable `VITE_CONTACT_ENDPOINT` est définie à `/api/contact.php` lors de la construction. Ainsi, le formulaire appelle l'API du même domaine au lieu d'essayer de contacter `localhost` avec PHP directement.

### Backend

Le backend utilise l'image `php:8.3-apache`. Les variables `MAIL_*` sont lues depuis `backend/.env` au démarrage du conteneur. Le volume `backend_cache` conserve les données temporaires du limiteur de requêtes lorsque le conteneur redémarre.

## 9. Mettre un autre projet dans Docker : méthode générale

Voici la méthode simple à suivre pour n'importe quel projet.

1. Identifie les parties de l'application : frontend, API, base de données, cache, etc.
2. Choisis une image de base par partie : par exemple `node`, `php`, `python`, `postgres`, `nginx`.
3. Crée un `Dockerfile` pour chaque application qui a besoin d'être construite.
4. Crée un `docker-compose.yml` à la racine pour décrire les services et leurs ports.
5. Ajoute un `.dockerignore` pour exclure `node_modules`, les fichiers de build, `.git` et les secrets.
6. Mets les mots de passe dans un fichier `.env` ignoré par Git, jamais directement dans le code ou l'image.
7. Lance `docker compose up --build` et teste l'application.
8. Ajoute ces fichiers à Git, mais pas les fichiers `.env` réels.

Exemple minimal pour une application Node.js seule :

```dockerfile
FROM node:22-alpine
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
EXPOSE 3000
CMD ["npm", "start"]
```

```yaml
services:
  app:
    build: .
    ports:
      - "3000:3000"
```

Puis :

```powershell
docker compose up --build
```

## 10. Déployer Docker sur un serveur

Docker permet de lancer le projet localement. Pour le rendre public, il faut un serveur (VPS) ou une plateforme compatible Docker, ainsi qu'un nom de domaine si souhaité.

### Option A — Déployer directement depuis GitHub sur un VPS

Sur le serveur Linux, installe Docker et le plugin Compose, puis :

```bash
git clone https://github.com/isaacmdjampo/Portfolio.git
cd Portfolio
cp backend/.env.example backend/.env
nano backend/.env
docker compose up --build -d
```

Dans ce cas, ne laisse pas le port `8080` ouvert publiquement sans protection. Pour un vrai site, place un proxy HTTPS (Nginx Proxy Manager, Caddy ou Traefik) devant le conteneur afin de fournir HTTPS avec ton nom de domaine.

### Option B — Publier des images sur Docker Hub

1. Crée un compte sur [Docker Hub](https://hub.docker.com/), puis connecte-toi :

```powershell
docker login
```

2. Construis les images localement :

```powershell
docker compose build
```

3. Remplace `ton-compte-dockerhub` par ton nom Docker Hub puis publie :

```powershell
docker tag portfolio-frontend:latest ton-compte-dockerhub/portfolio-frontend:latest
docker tag portfolio-backend:latest ton-compte-dockerhub/portfolio-backend:latest
docker push ton-compte-dockerhub/portfolio-frontend:latest
docker push ton-compte-dockerhub/portfolio-backend:latest
```

4. Sur le serveur, télécharge ces images avec `docker pull`, configure les secrets dans `backend/.env`, puis utilise un `docker-compose.yml` pointant vers les images publiées avec `image:` plutôt que `build:`.

## 11. Sécurité avant tout déploiement

- Ne mets jamais un mot de passe, une clé API ou un fichier `.env` dans GitHub.
- Utilise de nouveaux identifiants SMTP si les anciens ont déjà été publiés.
- Les variables préfixées par `VITE_` sont visibles dans le navigateur après la construction : elles ne doivent jamais contenir de secret.
- En production, active HTTPS et limite les ports ouverts du serveur.
- Mets à jour régulièrement Docker Desktop et les images de base.

## 12. Publier la configuration Docker sur GitHub

Quand tout fonctionne, envoie les fichiers Docker au dépôt :

```powershell
git add README.md docker-compose.yml .dockerignore docker frontend/Dockerfile backend/dockerfile backend/.env.example backend/api/config.php
git commit -m "Ajoute la configuration Docker"
git push origin main
```

Ne fais jamais `git add backend/.env`.
