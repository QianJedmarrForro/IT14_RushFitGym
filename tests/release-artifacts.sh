#!/bin/sh
set -eu

# Inspect tracked paths only. Do not print filenames or private contents to CI.
paths=$(git ls-files -- ':(icase)*.sql' ':(icase)*.sql.*' ':(icase)*.sqlite' \
    ':(icase)*.sqlite3' ':(icase)*.zip' ':(icase)tmp/*.png' ':(icase)tmp/*.jpg' \
    ':(icase)tmp/*.jpeg' ':(icase)tmp/*.webp' ':(icase)*.dump' ':(icase)*.tar.gz')
if [ -n "$paths" ]; then
    echo 'Tracked backup, archive or temporary screenshot detected. Release blocked.' >&2
    exit 1
fi
