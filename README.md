# Ritzers website (PHP + MySQL)

A branded Ritzers business site with a separate owner-only area for recording work completed for other clients. Client-work entries are stored in MySQL and are not queried or rendered by the public homepage.

## Run with XAMPP

1. Copy this folder to `C:\xampp\htdocs\ritzers` and start Apache and MySQL in the XAMPP Control Panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`, import `database/schema.sql`, and confirm it creates the `ritzers` database and tables.
3. Copy `config.local.example.php` to `config.local.php`. Set `contact_email` to the address customers should see and use for replies, `site_url` to your real public HTTPS website address, and set your WhatsApp number. For local XAMPP defaults, the database user is `root` and the password is blank; change these if your MySQL setup differs.
4. Replace `owner_setup_key` with a long, random secret you keep private. Do not publish or share `config.local.php`.
5. Visit `http://localhost/ritzers/owner/setup.php`. Enter the setup key and choose an owner username and a password of at least 12 characters. This one-time page disables itself once an owner account exists.
6. Sign in at `http://localhost/ritzers/owner/login.php`. The owner dashboard lets you manage private client work and open the **Enquiries** inbox.

If the database was already set up before the customer inbox was added, import `database/add_contact_messages.sql` in phpMyAdmin. The public contact form then saves each message to the database; sign in and open **Enquiries** to read it and reply using your email app. Enquiries are private and never appear on the public homepage. The form does not send an email alert by itself; automatic alerts require SMTP/email delivery settings from your hosting provider.

For a public deployment, use HTTPS, configure a dedicated MySQL user with access only to the `ritzers` database, set strong database credentials, keep `config.local.php` out of source control, and remove or disable the one-time setup key after creating the owner account. `.htaccess` prevents direct web access to configuration and SQL files when Apache `AllowOverride All` is enabled.

## Contact details

Update `contact_email` and `whatsapp` in `config.local.php` before publishing. WhatsApp must contain only digits, including country code. Website submissions are stored in the owner-only inbox; visitors can also use the displayed email link.

## Publish and appear in Google

This project cannot be published or added to Google until you have a public domain and web hosting. Upload it to HTTPS hosting with PHP and MySQL, configure `config.local.php` with your real `site_url` and contact email, and import the database schema. Then verify the domain in Google Search Console, inspect the homepage URL, and request indexing. Submit `https://YOUR-DOMAIN/sitemap.php` in Search Console after replacing the example domain with your real one. `robots.txt` permits crawling, and the homepage includes an SEO description, social sharing metadata, and a canonical URL when `site_url` is configured. Google decides when and whether to index a site; indexing is not immediate or guaranteed.

## Privacy and security notes

- The public homepage has no client-work listing or database query.
- The owner dashboard requires a password-authenticated session; passwords are stored with PHP's `password_hash()`.
- Forms use CSRF tokens; output is HTML-escaped; database queries use PDO prepared statements.
- Work entries are text-only. Do not put sensitive customer or personal information in portfolio notes.
- Serve the site over HTTPS in production. Local HTTP is suitable only for development.
