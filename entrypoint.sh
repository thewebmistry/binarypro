#!/bin/bash
set -e

# Configure Apache to listen on $PORT injected by Vercel
if [ -n "$PORT" ]; then
    sed -i "s/^Listen 80$/Listen $PORT/" /etc/apache2/ports.conf
    # Update VirtualHost to match the new port (first occurrence only)
    sed -i "0,/^<VirtualHost \*:80>$/s/^<VirtualHost \*:80>$/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf
fi

# Start Apache in the foreground
exec apache2-foreground