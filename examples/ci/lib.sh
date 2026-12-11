#!/usr/bin/env bash
# Helpers for the e2e.sh scripts of the examples. Sourced, not run. Needs php.

# check_output <command...>: runs the command, writes its output to output.txt and compares it
# with expected-output.txt. Prints the difference and fails when they differ.
check_output() {
    "$@" > output.txt
    if ! diff -u expected-output.txt output.txt; then
        echo "fail: the output differs from expected-output.txt (- expected, + actual)" >&2
        exit 1
    fi
    cat output.txt
    echo "ok: the output matches expected-output.txt"
}
