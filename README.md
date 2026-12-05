# foss.wiki Mediawiki Configs

> [!WARNING]
> This repository is mostly hardcoded for our setup and is not designed to be general purpose. Whilst we are trying to make it more reusable and provide a strong base for other wiki's infrastructure, it is not a current priority and we cannot guarantee any kind of support for your deployments. Please also note, outside contributions will not be accepted at this time as we are focusing on our own use case, however we will always welcome any feedback or suggestions you may have for the project.

This repository contains Mediawiki configurations used for the deployment of [foss.wiki](https://foss.wiki). Including Docker configurations, environment settings, and other necessary files to run Mediawiki in a containerized environment with scripts to aid in the deployment and running of the application.

# Deployment Instructions

> [!NOTE]
> **This only applies if you are running a production instance, local instances have these pre-configured as docker containers.** To deploy this service you will need:
> - A running and accessible [MariaDB](https://mariadb.org) server which is version 10.3 or higher, we recommend having this either as a managed service or having a dedicated server running MariaDB.
> - A running and accessible S3 server or configured provider, we recommend [Cloudflare's R2 service](https://www.cloudflare.com/en-gb/developer-platform/products/r2/).

1: Install the dependencies on your server or local machine:
   - [Docker](https://docs.docker.com/get-docker/)
   - [git](https://git-scm.com/install/linux)
   - [Docker Compose](https://docs.docker.com/compose/install/)
   - [just](https://github.com/casey/just)

2: Clone this repository, we recommend cloning the repository to `/opt/mediawiki`
```bash
    git clone https://github.com/FOSS-Wiki/wiki mediawiki
```

3: Navigate to the cloned directory
```bash
    cd /opt/mediawiki
```

4: Run the file setup scripts, switch {ENV} with local or production.
```bash
    just {ENV}-files
```

5: Fill out the `.env` file as required with the values explained below.

6: Start the Mediawiki instance
```bash
    just start
```

7: Initialize the Mediawiki instance
```bash
    just mediawiki-init
    just startup-tasks
    just fix-perms
```

7b: If you are running a **local** instance, you will need to run the following command for upload support:
```bash
    just local-s3-init
```

7c: If you are running a **production** instance, you will need to run the following command for SystemD Timer setup:
```bash
    just systemd-setup
```

8: Access the Mediawiki instance in your web browser at `https://{localhost:3000 | domain.tld}`

# Environment Variables

Variables marked with a `*` are required. The function they provide may be optional but the wiki may not operate correctly without the variables provided. For local setups **we recommend not changing the pre-defined values to ensure the containers can communicate properly**:

| Variable | Description      | Example |
|----------|------------------|---------|
| `MEDIAWIKI_MAJOR_VERSION` * | The major version number of MediaWiki you want to use | `1.23` |
| `MEDIAWIKI_VERSION` * | The full version number of MediaWiki you want to use | `1.23` |
| `MEDIAWIKI_BRANCH` * | The branch of MediaWiki you want to use for extensions | `REL1_23` |
| `CITIZEN_VERSION` * | The version of the Citizen skin you want to use | `v1.2.3` |
| `SECRET_KEY` * | The key used for various security-related functions within MediaWiki. Must be a 64-character alphanumeric string | *Generate using `openssl rand -hex 32`* |
| `DB_SERVER` * | The IP address or hostname of your database server | `db.domain.tld` or `192.168.0.10` |
| `DB_NAME` * | The name of the database used by MediaWiki | `mediawiki` |
| `DB_USER` * | The username used by MediaWiki to connect to the database | `mediawiki` |
| `DB_PASSWORD` * | The password used by MediaWiki to connect to the database | `0123456789abcdef` |
| `SMTP_HOST` | The SMTP server host address | `smtp.domain.tld` |
| `SMTP_DOMAIN` | The SMTP domain you wish to use for sending emails | `domain.tld` |
| `SMTP_PORT` | The SMTP server port (usually 587 for TLS or 465 for SSL) | `587` |
| `SMTP_USERNAME` | The SMTP authentication username | `noreply@domain.tld` |
| `SMTP_PASSWORD` | The password for the SMTP username | `0123456789abcdef` |
| `EMERGENCY_EMAIL` | The email address to send emergency notifications to | `admin@domain.tld` |
| `SMTP_SENDER` | The email address to send SMTP emails from for password reset emails | `noreply@domain.tld` |
| `TURNSTILE_SITE_KEY` | The site key for Cloudflare Turnstile | `0123456789abcdef` |
| `TURNSTILE_SECRET_KEY` | The secret key for Cloudflare Turnstile | `0123456789abcdef` |
| `S3_ENDPOINT` | The S3 endpoint URL | `https://s3.domain.tld` |
| `S3_ACCESS_KEY_ID` | The S3 access key ID | `0123456789abcdef` |
| `S3_SECRET_ACCESS_KEY` | The S3 secret access key | `0123456789abcdef` |
| `S3_BUCKET_NAME` | The S3 bucket name | `wiki-images` |
| `S3_BUCKET_DOMAIN` | The S3 bucket domain | `wiki-images.domain.tld` |
| `SITENAME` * | The Full Wiki Name | `Example Wiki` |
| `WG_SERVER` * | The full URL the wiki will be accessible from, including the protocol | `https://wiki.domain.tld` |
| `DISCORD_WEBHOOK_URL` | Discord Webhook URL | `https://discord.com/api/webhooks/0123456789/abcdef` |
| `DISCORD_INVITE_URL` | Discord Invite URL | `https://discord.gg/0123456789` |
| `CLOUDFLARE_PURGE_TOKEN` | Cloudflare API token for MultiPurge, the token must have Permissions: `Zone → Cache Purge → Purge` for your Zone | `0123456789abcdef` |
| `CLOUDFLARE_ZONE_ID` | Cloudflare Zone ID for MultiPurge | `0123456789abcdef` |

Below are the extra options for **LOCAL** setups. We recommend not changing any preset values in local setups.

| Variable | Description      | Example |
|-----------|------------------|---------|
| `MARIADB_PASSWORD` * | The MariaDB MediaWiki user password. This needs to match `DB_PASSWORD` | `local-mariadb-password` |
| `MARIADB_NAME` * | The MariaDB database name. This needs to match `DB_NAME` | `local-mariadb` |
| `MARIADB_USER` * | The MariaDB username. This needs to match `DB_USER` | `local-mariadb-user` |
| `SILO_USER` * | The Silo username. This needs to match `S3_ACCESS_KEY_ID` | `local-silo-user` |
| `SILO_PASSWORD` * | The Silo password. This needs to match `S3_SECRET_ACCESS_KEY` | `local-silo-password` |

# Notes for System Administrators

- If possible avoid running `docker compose` commands directly, instead use the provided `just` commands to ensure proper operation. These are designed to handle checks and ensure smooth operation of the wiki deployment.
- To fully utilise the image you will require a host OS which utilises Systemd as its init system. You can still run without systemd but certain features will not be available.

## Project Overview

### Directory Map

| Path | Description |
|------|-------------|
| `wiki/` | MediaWiki configurations |
| `wiki/composer.json` | PHP dependencies for MediaWiki extensions |
| `wiki/composer.local.json` | Local PHP dependency overrides for environment setup |
| `wiki/extensions.json` | MediaWiki extension manifest |
| `wiki/install_extensions.py` | Python script for extension installation |
| `wiki/LocalSettings.php` | MediaWiki configuration file which loads config modules in `wiki/configs/` |
| `wiki/php.ini` | PHP runtime configurations |
| `wiki/zzz-fpm-pool.conf` | PHP-FPM pool configurations |
| `wiki/robots.txt` | Crawler instructions |
| `wiki/security-at-fosswiki_public.asc` | FOSS Wiki PGP public key |
| `wiki/.well-known/security.txt` | Security reporting instructions |
| `wiki/configs/` | Numbered configuration modules (00-99) ensuring correct load order |
| `wiki/fonts/` | Fonts used by the wiki |
| `compose.yaml` | Docker Compose configuration template (environment specific extensions available) |
| `env.example` | Environment variables template (`.env.local.example` available for local configs)  |
| `Dockerfile` | MediaWiki container build configuration |
| `Justfile` | Main task runner entry point for Just scripts in `just/` |
| `just/` | Modular task automation recipes for operations and setup |
| `systemd/` | Automated maintenance tasks service and timer files |
| `nginx/` | NGINX configuration files and error code pages |
| `overrides/` | PHP override files for live changes to MediaWiki |

# Just Commands
Before running any `just` commands, ensure you have read the `just help` command for important information and the dangers of certain commands.

To see all commands and their descriptions just type `just` when in the wiki directory and you will see all the commands listed out!

| Command | Description |
|---------|-------------|
| `build` | Build and pull all wiki images |
| `db-status` | Verify database connectivity for the wiki |
| `fix-perms` | Fix directory and file permissions (root:admin 770, .env 774). **Privileged**: Changes host permissions |
| `health` | Check health status of all wiki containers |
| `help` | Display comprehensive help for all available commands |
| `local-files` | Setup local development environment files. **DESTRUCTIVE**: Overwrites existing .env files |
| `local-s3-init` | Initialize Silo S3 Instance Bucket. **WARNING**: This is ONLY for local environments |
| `mediawiki-init` | Initialize MediaWiki database. **DESTRUCTIVE**: Resets MediaWiki and database, only use on fresh installs |
| `mediawiki-schema-update` | Update MediaWiki database schema to latest version. **DESTRUCTIVE**: Modifies database schema, backup recommended |
| `opensearch-reindex` | Reindex OpenSearch in MediaWiki |
| `opensearch-update` | Update OpenSearch index configuration in MediaWiki |
| `production-files` | Setup production environment files and configure systemd services. **DESTRUCTIVE**: Overwrites existing .env files. **Privileged**: Installs systemd service files |
| `restart` | Stop and restart all wiki containers |
| `run-jobs` | Run pending jobs in MediaWiki |
| `start` | Start all wiki containers |
| `status` | Display comprehensive status of wiki deployment including containers, health, and database |
| `stop` | Stop all running wiki containers |
| `systemd-setup` | Setup sitemap generation and job queue as systemd timer services. **Privileged**: Installs systemd service files |
| `update` | Pull latest code, build while running, then swap containers. **DESTRUCTIVE**: Pulls new code and updates containers, check changelog before running. **Privileged**: Changes host permissions |
# License

Copyright 2026 FOSS Wiki and Contributors

Primary maintainer: atmois <info@atmois.com>

Licensed under the Apache License, Version 2.0 (the "License");
you may not use this project except in compliance with the License.
You may obtain a copy of the License at
    http://www.apache.org/licenses/LICENSE-2.0

# Upstream Dependencies

We gratefully acknowledge the use of the following projects which are incorporated in or used by this project:

| Project | Link | License |
|---------|------|---------|
| Composer | [https://getcomposer.org](https://getcomposer.org) | MIT |
| Docker | [https://www.docker.com](https://www.docker.com) | Apache-2.0 |
| Docker Compose | [https://github.com/docker/compose](https://github.com/docker/compose) | Apache-2.0 |
| Fira Mono | [https://fonts.google.com/specimen/Fira+Mono](https://fonts.google.com/specimen/Fira+Mono) | OFL-1.1 |
| Hadolint | [https://github.com/hadolint/hadolint](https://github.com/hadolint/hadolint) | GPL-3.0 |
| just | [https://github.com/casey/just](https://github.com/casey/just) | CC0-1.0 |
| MariaDB | [https://mariadb.org](https://mariadb.org) | GPL-2.0 |
| MediaWiki | [https://www.mediawiki.org](https://www.mediawiki.org) | GPL-2.0-or-later |
| NGINX | [https://www.nginx.com](https://www.nginx.com) | BSD-2-Clause |
| OpenSearch | [https://opensearch.org](https://opensearch.org) | Apache-2.0 |
| PHP | [https://www.php.net](https://www.php.net) | PHP-3.01 |
| PHP_CodeSniffer | [https://github.com/PHPCSStandards/PHP_CodeSniffer/](https://github.com/PHPCSStandards/PHP_CodeSniffer/) | BSD3-Clause |
| phpdotenv | [https://github.com/vlucas/phpdotenv](https://github.com/vlucas/phpdotenv) | BSD-3-Clause |
| Python | [https://www.python.org](https://www.python.org) | PSF-2.0 |
| Silo | [https://silo.pgsty.com](https://silo.pgsty.com) | AGPL-3.0 |
| SystemD | [https://systemd.io](https://systemd.io) | GPL-2.0 |
| Valkey | [https://valkey.io](https://valkey.io) | BSD-3-Clause |

# Aknowledgements

We have built this project with massive help from the open source nature of the wiki community. We are ever grateful to the maintainers of the following projects which we have used as a reference when building our configuraitions:

- [Star Citizen Wiki](https://github.com/StarCitizenTools/sct-docker-images)
- [WikimediaCustomizations](https://github.com/wikimedia/mediawiki-extensions-WikimediaCustomizations)
- [MediaWiki Wiki](https://www.mediawiki.org)
- [Runescape Wiki robots.txt](https://runescape.wiki/robots.txt)
- [TecharoHQ robots.txt](https://github.com/TecharoHQ/anubis/blob/main/web/static/robots.txt)
