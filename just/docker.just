# Build and pull all wiki images
build:
    #!/usr/bin/env bash
    set -euo pipefail
    JUSTFILE_DIR="{{justfile_directory()}}"
    just _verify-file .env

    echo "Building wiki images..."
    cd "$JUSTFILE_DIR" && docker compose build --pull

# Start all wiki containers
start:
    #!/usr/bin/env bash
    set -euo pipefail
    JUSTFILE_DIR="{{justfile_directory()}}"
    just _verify-file .env

    cd "$JUSTFILE_DIR" && docker compose up -d

# Stop all running wiki containers
stop:
    #!/usr/bin/env bash
    set -euo pipefail
    JUSTFILE_DIR="{{justfile_directory()}}"
    just _check-containers

    cd "$JUSTFILE_DIR" && docker compose down

# Restart all wiki containers
restart:
    #!/usr/bin/env bash
    set -euo pipefail

    echo "Stopping wiki containers..."
    just stop
    echo "Starting wiki containers..."
    just start

# Pull latest code, build while running, then swap containers
update:
    #!/usr/bin/env bash
    set -euo pipefail
    JUSTFILE_DIR="{{justfile_directory()}}"
    ENV=$(just _detect-env)
    if [ "$ENV" = "production" ]; then
        just _check-sudo-dir
    fi
    just _verify-file .env
    just _destructive-warning "This will pull the latest code, check the changelog before proceeding."

    cd "$JUSTFILE_DIR"

    echo "Pulling latest code from git..."
    git pull

    echo "Building the new images..."
    just build

    echo "Pulling updated images..."
    docker compose pull --ignore-buildable

    if [ "$ENV" = "production" ]; then
        echo "Resetting permissions..."
        just fix-perms
    fi

    echo "Recreating updated containers..."
    docker compose up -d --remove-orphans
