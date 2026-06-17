# Bloc 5 - DevOps

Projet wakdo - Fofana Samba

## Pour lancer

```bash
cp .env.example .env
# remplir les valeurs
docker compose up -d --build
```

## Services (4 conteneurs)

- `db` : MySQL 8 (volume persistant + healthcheck)
- `frontend` : la borne en HTML/CSS/JS, servie par nginx
- `backend` : back-office PHP (apache + mod_php)
- `nginx` : reverse proxy devant tout, expose le port 80

Réseau Docker interne : `wakdo_net`.

L'init de la base se fait au premier démarrage via `docker/mysql-init/01-wakdo.sql`.

## Sécu

- secrets dans `.env` (pas commit)
- `MYSQL_ROOT_PASSWORD` en variable d'env (required `:?` dans le compose)
- headers nginx X-Frame-Options + nosniff
- conteneurs en `restart: unless-stopped`

## CI (.github/workflows/ci-cd.yml)

- `lint-php` : `php -l` sur les sources back
- `build` : build des deux images Docker
- `deploy` : placeholder, déclenché sur push main (à brancher SSH)

Secrets GitHub à configurer pour le deploy : `VPS_HOST`, `VPS_USER`, `VPS_SSH_KEY`.

