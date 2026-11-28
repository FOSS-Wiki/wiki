# === Status ===

# Display comprehensive status of wiki deployment including containers, health, and database
status:
    #!/usr/bin/env bash
    set -euo pipefail

    echo "Detecting environment..."
    ENV=$(just _detect-env)
    echo "Environment: $ENV"

    echo "Verifying containers online..."
    just _check-containers
    echo "Containers are running"

    echo "Container Status:"
    docker compose ps

    echo "Verifying container health..."
    just health

    echo "Verifying database connectivity..."
    just db-status

# Check health status of all wiki containers
health:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-containers

    echo "Checking container health..."

    # Find containers with unhealthy status
    UNHEALTHY_CONTAINERS=$(docker compose ps --format "{{{{.Name}}}}\t{{{{.Status}}}}" | grep -i "unhealthy")

    if [ -n "$UNHEALTHY_CONTAINERS" ]; then
        echo -e "\n\033[1;37m\033[41m ERROR \033[0m \033[1;31mUnhealthy containers detected:\033[0m\n"
        echo "$UNHEALTHY_CONTAINERS"
        exit 1
    fi

    # Display healthy containers
    CONTAINERS_WITH_HEALTH=$(docker compose ps --format "{{{{.Name}}}}\t{{{{.Status}}}}" | grep "health")

    if [ -n "$CONTAINERS_WITH_HEALTH" ]; then
        echo "All containers with health checks are healthy:"
        echo "$CONTAINERS_WITH_HEALTH"
    fi

# Verify database connectivity for the wiki
db-status:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-containers
    ENV=$(just _detect-env)

    echo "Checking database connectivity for environment: $ENV"

    # Local environment uses containerized MariaDB
    if [ "$ENV" = "local" ]; then
        if ! docker ps --format '{{{{.Names}}}}' | grep -q "^local-wiki-mariadb$"; then
            echo -e "\n\033[1;37m\033[41m ERROR \033[0m \033[1;31mDatabase container 'local-wiki-mariadb' does not exist or is not running.\033[0m\n"
            exit 1
        fi

        if docker compose exec mediawiki nc -zv local-wiki-mariadb 3306 2>&1; then
            echo "Database container is reachable from mediawiki"
        else
            echo -e "\n\033[1;37m\033[41m ERROR \033[0m \033[1;31mFailed to reach database container from mediawiki.\033[0m\n"
            exit 1
        fi
    else
        # Production uses external database from .env
        DB_SERVER=$(grep "^DB_SERVER=" .env | cut -d'=' -f2 | tr -d '"')

        if nc -zv "$DB_SERVER" 3306 2>&1 | grep -q "succeeded"; then
            echo "Database server is reachable at $DB_SERVER:3306"
        else
            echo -e "\n\033[1;37m\033[41m ERROR \033[0m \033[1;31mDatabase server is unreachable at $DB_SERVER:3306.\033[0m\n"
            exit 1
        fi
    fi

# === System Services ===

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

# Resetup all the wiki configurations
startup-tasks:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-containers
    just _check-sudo
    ENV=$(just _detect-env)

    echo "Running startup tasks for environment: $ENV"

    echo "Starting system timers..."
    if [ "$ENV" = "local" ]; then
        echo "Local environment detected, skipping sitemap timer..."
    elif [ "$ENV" = "production" ]; then
        sudo systemctl start wiki-sitemap.timer
        sudo systemctl start wiki-runjobs.timer
    else
        echo "Invalid ${ENV} detected."
    fi

    echo "Updating OpenSearch index config..."
    just opensearch-update

    echo "Reindexing OpenSearch..."
    just opensearch-reindex

    echo "Startup tasks complete!"

# Fix directory and file permissions (root:admin 770, .env 774, nginx/*.html 774)
fix-perms:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-sudo

    echo "Setting ownership to root:admin..."
    sudo chown -R root:admin .

    echo "Setting permissions to 770..."
    sudo chmod -R 770 .

    echo "Setting .env to 774..."
    sudo chmod 774 .env

    echo "Setting nginx/*.html to 774..."
    sudo chmod 774 nginx/*.html

    echo "Permissions fixed!"
