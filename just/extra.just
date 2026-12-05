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

# Fix directory and file permissions
fix-perms:
    #!/usr/bin/env bash
    set -euo pipefail
    just _check-sudo

    OPENSEARCH_UID=999

    mkdir -p valkey opensearch

    echo "Setting ownership to root:admin..."
    sudo find . -path ./opensearch -prune -o -exec chown root:admin {} +

    echo "Setting dirs 775 / files 664..."
    sudo find . -path ./opensearch -prune -o -type d -exec chmod 775 {} +
    sudo find . -path ./opensearch -prune -o -type f -exec chmod 664 {} +

    echo "Setting .env to 644..."
    sudo chmod 644 .env

    echo "Setting opensearch data dir..."
    sudo chown -R 999:999 opensearch
    sudo chmod 750 opensearch

    echo "Permissions fixed!"
