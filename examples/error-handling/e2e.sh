#!/usr/bin/env bash
# Runs run.php and compares its output with expected-output.txt.
set -euo pipefail
cd "$(dirname "$0")"
[[ -f vendor/autoload.php ]] || { echo "fail: vendor/ is missing, run ../ci/recipe.sh $(basename "$PWD")" >&2; exit 1; }
source ../ci/lib.sh
check_output php run.php
