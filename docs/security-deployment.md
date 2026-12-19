# Security and deployment

This application uses Laravel 13 and `laravel/ai` 1.6. Security controls in application code do not replace TLS configuration, host patching, backups, access reviews, monitoring, or a security assessment. No application can install or configure the college's SSL certificate, Wazuh manager, or XDR tenant without access and environment details.

## Production setup

1. Point the web server document root to this project's `public` directory only. Keep `.env`, SQL exports, `vendor`, logs, and backups outside the web root.
2. Deploy with PHP 8.3+, Composer's locked dependencies, `composer install --no-dev --prefer-dist --optimize-autoloader`, and a reviewed `npm ci && npm run build`.
3. Use a dedicated least-privilege database account. Back up the target database and verify the backup before applying migrations. Do not import the provided SQL dump as part of this package.
4. Set a unique `APP_KEY`, `APP_DEBUG=false`, canonical HTTPS `APP_URL`, database credentials, AI-provider key, and strong administrator bootstrap credentials through a secret manager or protected environment file. Do not place secrets in source control, browser code, command history, or support logs.
5. Create the first administrator with `COLLEGE_ADMIN_NAME`, `COLLEGE_ADMIN_EMAIL`, and a unique `COLLEGE_ADMIN_PASSWORD` of at least 16 characters, then run `php artisan db:seed`. Remove the bootstrap password from the environment after creation. Existing users are not reset by the seeder.
6. Run `php artisan migrate --force`, `php artisan storage:link`, and `php artisan optimize`. Confirm the scheduler runs every minute so expired chat history is removed daily: `php artisan schedule:run`.
7. Enable the AI assistant only after configuring one supported provider (`gemini`, `openai`, or `anthropic`) and its server-side key. Visitor questions are sent to that provider and stored temporarily in the college database. Do not submit confidential student information. Disable the assistant with `COLLEGE_AI_ENABLED=false` if provider processing is not approved.
8. Restrict write access to `storage` and `bootstrap/cache`; run PHP-FPM/web workers as an unprivileged service account. Keep uploaded documents under the configured public storage disk and verify the web server cannot execute uploaded scripts.

## HTTPS, TLS, proxies, and headers

Terminate TLS with a valid certificate at the web server or trusted load balancer. Support TLS 1.2 or newer, automate certificate renewal, redirect HTTP to HTTPS at the edge, and verify renewal before enabling HSTS. A generic Nginx server block should include:

```nginx
server {
    listen 80;
    server_name emama.edu.bd www.emama.edu.bd;
    return 308 https://emama.edu.bd$request_uri;
}

server {
    listen 443 ssl http2;
    server_name www.emama.edu.bd;
    ssl_certificate /etc/letsencrypt/live/emama.edu.bd/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/emama.edu.bd/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    return 308 https://emama.edu.bd$request_uri;
}

server {
    listen 443 ssl http2;
    server_name emama.edu.bd;
    root /srv/emama-college/public;
    server_tokens off;

    ssl_certificate /etc/letsencrypt/live/emama.edu.bd/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/emama.edu.bd/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Replace paths, domains, and PHP-FPM socket with the host's actual values; the TLS certificate must cover both `emama.edu.bd` and `www.emama.edu.bd`. Do not add a blanket HSTS header at the proxy while testing; first confirm every relevant hostname is HTTPS-only. Once TLS and redirects are verified, set:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://emama.edu.bd
APP_FORCE_HTTPS=true
SESSION_SECURE_COOKIE=true
SECURITY_HSTS_ENABLED=true
SECURITY_HSTS_MAX_AGE=31536000
```

Set `TRUSTED_HOSTS` to the exact public hostnames, for example `emama.edu.bd,www.emama.edu.bd`, and `TRUSTED_PROXIES` only to exact IP addresses of proxies that terminate TLS, for example `10.0.0.10,10.0.0.11`. By default, the application trusts only the host in `APP_URL` and no proxy addresses. Never trust arbitrary forwarded headers or `*`. The application adds a nonce-based Content Security Policy, frame/content/referrer/permissions headers, and HSTS only on HTTPS requests when explicitly enabled. Inline scripts require a per-response nonce; styles currently allow inline declarations to preserve the existing admin UI. External fonts and Bootstrap/Trix assets are loaded from Google Fonts and jsDelivr; use approved self-hosted assets if third-party delivery is not acceptable.

## OWASP-aligned controls

- **Access control and authentication:** admin routes require authenticated accounts; login is rate-limited per IP and email/IP pair; session IDs rotate on login/logout; the seeder no longer creates a known default password.
- **Injection and XSS:** Laravel validation and parameterized Eloquent queries are used. Rich text uses an element/attribute allowlist and restricts link/image schemes. Chat replies are rendered as text and safe HTTP(S) links rather than trusted HTML.
- **CSRF and sessions:** state-changing browser routes use Laravel's web middleware and CSRF tokens. Session cookies are HTTP-only, SameSite=Lax, and secure by default in production.
- **Uploads:** admin uploads have per-resource type/size validation, generated names, and storage outside PHP source directories. Run `php artisan storage:link` after deployment and ensure PHP's `upload_max_filesize` and `post_max_size` exceed the largest permitted upload. Apache storage rules deny script extensions and directory listings. Configure equivalent restrictions in Nginx; public files are still public, so do not upload private records.
- **Security headers:** CSP, `X-Content-Type-Options`, `X-Frame-Options`, Referrer-Policy, Permissions-Policy, and related headers are applied by Laravel; Apache adds baseline headers for static responses.
- **Privacy and logging:** AI prompts/responses are retained in the database for conversation context, bounded to 20 messages per browser session, and pruned after `COLLEGE_CHAT_RETENTION_DAYS` (30 by default) by the scheduled `college:prune-chat` task. Visitors can clear a thread. Security JSON logs record authentication outcomes, rate limiting, AI failures, and admin record changes without storing prompt text. Log rotation defaults to 90 days; configure retention to match local privacy and legal requirements.
- **Dependencies:** `laravel/ai` is constrained to the 1.x API line and exact versions are recorded in `composer.lock`. Review `composer audit` and `npm audit` during release preparation and update dependencies promptly.

OWASP Top 10 categories are addressed with framework protections and deployment practices, not certified as compliant. Perform a scoped penetration test, backup/restore test, access review, and privacy review before production.

## Wazuh and XDR

The app writes newline-delimited JSON security events to `storage/logs/security-YYYY-MM-DD.log`. Install and enroll the Wazuh agent on the web host, then add the example `<localfile>` block from `deploy/wazuh/ossec.conf.example` to the agent configuration. Copy `deploy/wazuh/firstaid_laravel_rules.xml` to the Wazuh manager's `etc/rules/` directory, validate the manager configuration, and restart the manager and agent. On Windows, replace the example log path with the actual Laragon path. Protect the log directory and manager credentials, restrict agent enrollment, and test rules using Wazuh's log-test utility before relying on alerts.

For an XDR/SIEM platform, forward Wazuh alerts using that vendor's documented integration and approved credentials. The app does not directly install an XDR sensor or send telemetry to an unspecified vendor. Keep response actions manual until alert quality and false-positive handling are validated.

## Release checks

- `php artisan test`
- `composer validate --strict && composer audit`
- `npm run build` and review `npm audit`
- `php artisan route:list`; confirm `/admin` requires authentication
- Verify HTTP-to-HTTPS redirects, TLS certificate chain, CSP, HSTS, cookies, backups, and monitoring in the production-like environment
- Confirm `APP_DEBUG=false`, storage uploads cannot execute, and no secret/SQL/database/log artifacts are exposed in the release archive
