#!/bin/bash

# Set project directory
PROJECT_DIR="/var/www/html/elesen2"

# Go to project directory
cd $PROJECT_DIR || { echo "Failed to cd to $PROJECT_DIR"; exit 1; }

# Pull latest code from main branch
echo "Pulling latest code from main..."
git pull origin main || { echo "Git pull failed"; exit 1; }

# Optional: install dependencies (uncomment if needed)
# echo "Installing dependencies..."
# npm install || { echo "Dependencies installation failed"; exit 1; }

# Optional: restart service (uncomment if needed)
# echo "Restarting service..."
# systemctl restart myservice || { echo "Service restart failed"; exit 1; }

echo "Deployment completed successfully!"
