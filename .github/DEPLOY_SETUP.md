# Hostinger Auto-Deploy Setup

Pushes to `master` run tests only. Deployment is a manual workflow run; see docs/LAUNCH.md.

---

## Step 1 — Generate an SSH key pair (on your local machine)

```bash
ssh-keygen -t ed25519 -C "github-deploy" -f ~/.ssh/hostinger_deploy
```

This creates two files:
- `~/.ssh/hostinger_deploy`       ← **private key** (goes to GitHub)
- `~/.ssh/hostinger_deploy.pub`   ← **public key**  (goes to Hostinger)

---

## Step 2 — Add the public key to Hostinger

1. Log in to **hPanel → SSH Access**
2. Paste the contents of `~/.ssh/hostinger_deploy.pub`
3. Save

---

## Step 3 — Add secrets to GitHub

Go to your repo → **Settings → Secrets and variables → Actions → New repository secret**

| Secret name         | Value |
|---------------------|-------|
| `SSH_HOST`          | Your server IP or hostname (e.g. `123.456.789.0`) |
| `SSH_USER`          | Your SSH username (shown in hPanel SSH Access) |
| `SSH_PRIVATE_KEY`   | Full contents of `~/.ssh/hostinger_deploy` (the private key) |
| `SSH_PORT`          | `22` (Hostinger VPS) or `<ssh-port>` (some shared plans) |
| `DEPLOY_PATH`       | Absolute path to your Laravel root on the server<br>(e.g. `/home/username/domains/tinyurls.in/public_html`) |

---

## Step 4 — Prepare the server (one-time, via SSH)

```bash
# SSH into your Hostinger server
ssh -i ~/.ssh/hostinger_deploy USERNAME@YOUR_HOST

# Go to your web root
cd /home/USERNAME/domains/yourdomain.com/public_html

# Clone the repo (first time only)
git clone https://github.com/YOUR_GITHUB_USERNAME/url-shortner.git .

# Set Git to allow the deploy user
git config core.fileMode false

# Copy and fill in your production .env
cp .env.example .env
nano .env   # Set APP_ENV=production, APP_DEBUG=false, DB_*, etc.

# Generate app key
php artisan key:generate

# Create storage symlink
php artisan storage:link

# Set permissions
chmod -R 775 storage bootstrap/cache
```

---

## Step 5 — Verify the workflow

Push any change to `master`:
```bash
git push origin master
```

Then go to **GitHub → Actions** tab to watch the deployment live.

---

## How it works

```
git push master
       │
       ▼
GitHub Actions runner
  ├─ Checks out code
  ├─ Installs PHP 7.4 + Composer deps (cached)
  └─ SSHs into Hostinger and runs:
       ├─ php artisan down        (maintenance mode ON)
       ├─ git reset --hard origin/master
       ├─ composer install --no-dev
       ├─ php artisan migrate --force
       ├─ php artisan config:cache / route:cache / view:cache
       ├─ chmod 775 storage bootstrap/cache
       └─ php artisan up          (maintenance mode OFF)
```

If any step fails, the `trap ERR` catches it and runs `php artisan up`
automatically so the site never gets stuck in maintenance mode.

---

## Troubleshooting

**Site stuck in maintenance mode?**
```bash
ssh USERNAME@HOST "cd DEPLOY_PATH && php artisan up"
```

**Wrong PHP version on server?**
Check what PHP is available:
```bash
ssh USERNAME@HOST "which php && php -v"
```
If it's `php8.0` instead of `php`, update the `script:` section in
`.github/workflows/deploy.yml` to use the full path (e.g. `/usr/bin/php8.0`).

**Permission denied on SSH?**
Make sure the public key is added in hPanel and the private key in GitHub
secrets has no extra whitespace/newlines at the start or end.

**Git pull fails (diverged history)?**
The workflow uses `git reset --hard origin/master` which always wins.
Any manual edits on the server will be overwritten — always edit locally
and push through GitHub.
