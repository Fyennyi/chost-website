# CHOST Website

CHOST's multilingual public website, refactored to Symfony 7.4 and Twig. The site is available in Ukrainian and English under `/uk/` and `/en/`.

## Local development

Requirements: PHP 8.2 or newer, Composer 2, and the Symfony CLI.

```bash
composer install
APP_ENV=dev APP_SECRET=local-development-secret symfony server:start --no-tls --listen-ip=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000/`. The root redirects to `/uk/`; language pages are available under `/uk/` and `/en/`.

The login, registration, and domain search forms still submit to iFastNet and cPanel. The support and knowledge-base links lead to the existing external helpdesk, which is not part of this repository. The terms page embeds iFastNet's terms page.

## Deploy to OCI

The production setup uses Docker Compose, PHP-FPM, and Caddy. It does not need a database for the current site.

1. Point the site's DNS record to the OCI Compute instance.
2. Allow inbound TCP ports 80 and 443 in the OCI network security rules and the instance firewall.
3. Copy `.env.deploy.example` to `.env.deploy` and set `SITE_DOMAIN`, `APP_SECRET`, and `SITE_CONTROL_PANEL_URL`.
4. Generate a secret with `php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'` and put its output in `.env.deploy` as `APP_SECRET`.
5. Build and start the containers:

   ```bash
   docker compose --env-file .env.deploy up -d --build
   ```

Caddy requests and renews the HTTPS certificate after DNS points to the instance and the site is reachable on ports 80 and 443. Keep `.env.deploy` out of Git. View container output with `docker compose --env-file .env.deploy logs -f`.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). See the [LICENSE](LICENSE) file for details.
