#!/usr/bin/env bash
#
# Bootstraps the madcoders e-invoicing multi-repo workspace.
#
# Clones the adapter repositories as siblings of this (core) checkout and runs
# `make init` in every repo that is not initialised yet. Idempotent: existing
# checkouts and initialised repos are left untouched.
#
# Usage: make init-workspace   (or: bin/init-workspace.sh [--no-init])
#
# See docs/workspace.md and docs/adr-log/0010-multi-repo-workspace.md.

set -euo pipefail

ORG="mad-coders"
ADAPTER_REPOS=(
    "madcoders-einvoicing-ksef-plugin"
)

NO_INIT=0
[ "${1:-}" = "--no-init" ] && NO_INIT=1

CORE_DIR="$(cd "$(dirname "$0")/.." && pwd)"
PARENT_DIR="$(dirname "$CORE_DIR")"

clone_repo() {
    local repo="$1"
    local target="$PARENT_DIR/$repo"

    if [ -d "$target/.git" ]; then
        echo "==> $repo: already checked out, skipping clone."
        return 0
    fi

    echo "==> $repo: cloning into $target ..."
    if ! git clone "git@github.com:$ORG/$repo.git" "$target" 2>/dev/null; then
        echo "    SSH clone failed, falling back to HTTPS ..."
        git clone "https://github.com/$ORG/$repo.git" "$target"
    fi
}

init_repo() {
    local dir="$1"
    local name
    name="$(basename "$dir")"

    if [ "$NO_INIT" = "1" ]; then
        return 0
    fi

    if [ -d "$dir/vendor" ]; then
        echo "==> $name: vendor/ present, skipping make init."
        return 0
    fi

    echo "==> $name: running make init ..."
    (cd "$dir" && make init)
}

for repo in "${ADAPTER_REPOS[@]}"; do
    clone_repo "$repo"
done

init_repo "$CORE_DIR"
for repo in "${ADAPTER_REPOS[@]}"; do
    init_repo "$PARENT_DIR/$repo"
done

echo ""
echo "Workspace ready:"
echo "  $CORE_DIR (core)"
for repo in "${ADAPTER_REPOS[@]}"; do
    echo "  $PARENT_DIR/$repo (adapter)"
done
