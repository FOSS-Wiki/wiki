# === Setup Environment Scripts ===

# Setup production environment files and configure systemd services
production-files:
    #!/usr/bin/env bash
    set -euo pipefail
    just _destructive-warning "This will override your .env file if it exists. Please back it up if needed."

    echo "Setting up production environment files..."
    just _copy-file .env.example .env
    echo "" >> .env
    echo "# DO NOT EDIT THESE VARIABLES" >> .env
    echo "COMPOSE_FILE=compose.yaml:compose.production.yaml" >> .env
    echo "STACK_NAME=production-wiki" >> .env
    just systemd-setup
    echo "Created .env from .env.example, please ensure .env is configured correctly."

# Setup local development environment files
local-files:
    #!/usr/bin/env bash
    set -euo pipefail
    just _destructive-warning "This will override your .env file if it exists. Please back it up if needed."

    echo "Setting up local development environment files..."
    just _copy-file .env.local.example .env
    echo "" >> .env
    echo "# DO NOT EDIT THESE VARIABLES" >> .env
    echo "COMPOSE_FILE=compose.yaml:compose.local.yaml" >> .env
    echo "STACK_NAME=local-wiki" >> .env
    echo "Created .env from .env.local.example, please ensure .env is configured correctly."

# Initialize MediaWiki database
mediawiki-init:
    #!/usr/bin/env bash
    set -euo pipefail
    just _destructive-warning "This will reset Mediawiki and your database if already initialized. Only run this on new installs of Mediawiki."
    just _destructive-warning "Are you sure you want to do this? This will reset your entire MediaWiki installation and database."
    just _verify-file .env
    just _check-containers

    # Extract database credentials from .env
    DB_USER=$(grep "^DB_USER=" .env | cut -d'=' -f2 | tr -d '"')
    DB_PASSWORD=$(grep "^DB_PASSWORD=" .env | cut -d'=' -f2 | tr -d '"')
    if [ -z "$DB_USER" ] || [ -z "$DB_PASSWORD" ]; then
        echo -e "\n\033[1;37m\033[41m ERROR \033[0m \033[1;31mRequired variables not found in .env (DB_USER, DB_PASSWORD)\033[0m\n"
        exit 1
    fi

    # Run MediaWiki pre-configured installation
    docker compose exec mediawiki php /var/www/wiki/mediawiki/maintenance/run.php installPreConfigured \
      --dbuser="${DB_USER}" --dbpass="${DB_PASSWORD}"

    just restart

    # Run database schema updates
    docker compose exec mediawiki php /var/www/wiki/mediawiki/maintenance/update.php --quick

# Initialize Silo S3 Instance Bucket
local-s3-init:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-containers
    ENV=$(just _detect-env)

    if [ "$ENV" = "local" ]; then
        docker run --rm --network local-wiki_wiki-network \
        --entrypoint /bin/sh pgsty/mc:latest -c "\
        mc alias set local http://silo:9000 local-silo-user local-silo-password && \
        mc mb --ignore-existing local/wiki && \
        mc anonymous set download local/wiki"
    else
        echo "This can only be run on local environments!"
    fi

# Setup sitemap generation and job queue as systemd timer services
systemd-setup:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-sudo

    echo "Installing sitemap systemd service files..."
    sudo cp systemd/wiki-sitemap.service /etc/systemd/system/
    sudo cp systemd/wiki-sitemap.timer /etc/systemd/system/

    echo "Installing runjobs systemd service files..."
    sudo cp systemd/wiki-runjobs.service /etc/systemd/system/
    sudo cp systemd/wiki-runjobs.timer /etc/systemd/system/

    echo "Reloading systemd daemon..."
    sudo systemctl daemon-reload

    echo "Enabling and starting sitemap timer..."
    sudo systemctl enable wiki-sitemap.timer
    sudo systemctl start wiki-sitemap.timer

    echo "Enabling and starting runjobs timer..."
    sudo systemctl enable wiki-runjobs.timer
    sudo systemctl start wiki-runjobs.timer

    echo "Systemd timer setup complete!"
