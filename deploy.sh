name: Push Marker (ssh-agent)
on:
  push:
    branches: [ main ]

jobs:
  mark:
    runs-on: ubuntu-latest
    env:
      APP_DIR: /var/www/html/elesen2   # <- optional if your deploy.sh uses it

    steps:
      - name: Checkout repo (to get deploy.sh)
        uses: actions/checkout@v4

      - name: Setup SSH agent
        uses: webfactory/ssh-agent@v0.9.0
        with:
          ssh-private-key: ${{ secrets.SSH_PRIVATE_KEY }}

      - name: Deploy to server
        run: |
          ssh -o StrictHostKeyChecking=no -p "${{ secrets.SSH_PORT || 22 }}" \
            "${{ secrets.SSH_USER }}@${{ secrets.SSH_HOST }}" 'bash -s' < ./deploy.sh
