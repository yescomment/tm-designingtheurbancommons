# Restore the March 8, 2026 snapshot

This is a historical WordPress 4.1.40 installation. Use a disposable local environment with no public listener, no outbound network or mail, and a dedicated empty MySQL or MariaDB database. Use PHP compatible with this release and its database extension. Keep the database, vote records, logs, uploads and original configuration private. The staging backup does not establish that the production site was complete.

## 1. Verify and extract

Run from the repository root in Bash with GnuPG and a separately stored recovery key. Use the original key file named `DTUC-recovery-2026-03-08.key`. Keep it outside this checkout. Without a copy of that key the encrypted archive cannot be restored.

```bash
set -euo pipefail
umask 077
repo="$PWD"
key="$HOME/NOSYNC/DTUC-recovery-2026-03-08.key"
(cd snapshots && shasum -a 256 -c SHA256SUMS)
restore=$(mktemp -d)
gpg --batch --pinentry-mode loopback --passphrase-file "$key" \
  --decrypt snapshots/dtuc-2026-03-08.tar.gz.gpg | tar -xz -C "$restore"
gzip -t "$restore/database/unitofcr_destucwp.sql.gz"
echo "$restore"
```

The archive contains `wordpress/` and `database/unitofcr_destucwp.sql.gz`. Leave the extracted originals untouched. Only serve a separate working copy. The original configuration points to the old host and contains private credentials.

## 2. Import and configure

Set `DTUC_DB_NAME`, `DTUC_DB_USER` and `DTUC_DB_PASSWORD` for a new empty database and a user restricted to that database. The example prompts for the password again for the MySQL client. Pass the same environment to PHP. The dump includes CREATE DATABASE and USE statements for the old host. The filter below omits both so the import stays in the selected database.

```bash
export DTUC_DB_HOST=127.0.0.1 DTUC_DB_NAME=dtuc_restore DTUC_DB_USER=dtuc_local
export DTUC_URL=http://127.0.0.1:8080 DTUC_TABLE_PREFIX=dtucwp_
read -rs -p "Local DB password: " DTUC_DB_PASSWORD
export DTUC_DB_PASSWORD
gzip -dc "$restore/database/unitofcr_destucwp.sql.gz" | \
  sed -e '/^CREATE DATABASE /d' -e '/^USE /d' | \
  mysql -h "$DTUC_DB_HOST" -u "$DTUC_DB_USER" -p "$DTUC_DB_NAME"
cp -R "$restore/wordpress" "$restore/site"
cp "$repo/wp-config.php" "$restore/site/wp-config.php"
mv "$restore/site/.htaccess" "$restore/staging.htaccess"
find "$restore/site" -type f \( -name error_log -o -name dtuc_vote_log.txt \) -delete
```

Only the working copy loses the old staging rewrite rules and logs. Route requests locally through WordPress's index.php. The configuration overrides the two site URLs. Some links embedded in content may still reference the original hosts. Use serialization-aware URL replacements only in the working database if needed.

## 3. Check both sites

Confirm 22 tables, 11 per prefix. Query each options table for home, siteurl, template, stylesheet and active_plugins. The original configuration selected `dtucwp_` for the staging URL with DTUC Vote active. Switch `DTUC_TABLE_PREFIX` to `urbancommonswp_` and restart PHP to inspect the second set, which names designingtheurbancommons.org and has no active plugins. Both select twelvefifteen.

Check the home page, gallery, entry pages and uploads locally. To compare with the working tree, overlay the two folders below after checking the original version.

```bash
cp -R "$repo/wp-content/themes/twelvefifteen/." "$restore/site/wp-content/themes/twelvefifteen/"
cp -R "$repo/wp-content/plugins/dtuc-vote/." "$restore/site/wp-content/plugins/dtuc-vote/"
```

The archive was decrypted and compared file by file with the VPS backup. The SQL gzip stream and table definitions were checked. A running database and a browser test are separate validation steps.
