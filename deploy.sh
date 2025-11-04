#!/bin/bash

# Exit immediately if a command fails
set -e

# Navigate to your project folder
cd /var/www/html/elesen2

# Pull the latest code from Git
echo "Pulling latest code..."
git pull origin main

# Install dependencies (adjust for your stack)
echo "Installing dependencies..."
npm install        # For Node.js
# pip install -r requirements.txt   # Uncomment if using Python

# Restart your app/service (adjust for your setup)
echo "Restarting service..."
systemctl restart myapp.service   # Replace with your service name

# Optional: log deployment completion
echo "Deployment completed at $(date)"
