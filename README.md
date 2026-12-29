# Situ Cornerstone

Situ Cornerstone is a WordPress site for a construction business. Visitors can explore services, browse projects, view PDF documents and contact the UK and Ghana offices. The custom [Situ Cornerstone theme](wp-content/themes/situ/) also provides sign-in, password reset and account pages.

## Run locally with XAMPP

The repository includes WordPress 7.2, the theme, plugins and uploaded media. WordPress stores pages, menus, users, settings and media records in its database. Use a fresh database for a new site or import a local copy of the original database to restore the existing content.

1. Start Apache and MySQL in XAMPP. Enable Apache's `mod_rewrite` and allow `.htaccess` overrides. The included rewrite rules expect the site at `/situ/`.
2. Clone the repository into the XAMPP document root, or use your existing checkout at `C:\xampp\htdocs\situ`.

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/vikral/Situcornerstone.git situ
   cd situ
   Copy-Item wp-config-sample.php wp-config.php
   ```

3. Create a database in [phpMyAdmin](http://localhost/phpmyadmin/). Set `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST` and unique authentication keys and salts in `wp-config.php`. Git ignores this file.
4. For a fresh site, open [the WordPress installer](http://localhost/situ/wp-admin/install.php). For an imported database, match its table prefix in `wp-config.php` and update the site URLs to `http://localhost/situ` using a WordPress-aware search and replace tool if the original address differs.
5. In [WordPress admin](http://localhost/situ/wp-admin/), activate **Situ Cornerstone** under **Appearance → Themes** and **Advanced Custom Fields** under **Plugins**. Activate **3D FlipBook** for the interactive PDF viewer. Save **Settings → Permalinks** to refresh the rewrite rules.

## Configure the site

| Content | Where to edit it |
| --- | --- |
| Homepage | Create a Home page and select it under **Settings → Reading → A static page**. Edit **Homepage sections** on that page to set the About, Experience, contact and footer details. Add a top-level Gallery block for the photo carousel. |
| Services | Publish a page for each service. Add an excerpt and fill in **Homepage service card**. On Home, select the pages under **Featured services** and **Service areas**. |
| Hero and projects | Publish entries under **Slides** and **Projects** with a featured image and excerpt. Use **Slide link** to choose a destination. The theme displays entries in ascending order by their Order value. |
| Navigation | Assign menus to **Top bar**, **Main navigation** and **Footer links** under **Appearance → Menus**. |
| PDFs | Select a Media Library PDF in the **PDF flipbook** field on a page or project. Visitors can also open the PDF directly. |
| Contact | The homepage includes a contact form. Add `[situ_contact]` to a separate contact page if needed. Submissions appear as private entries under **Contact messages**. |
| Accounts | Create pages with the slugs `log-in`, `forgot-password` and `my-account`. Add `[situ_login]` to the first two pages. The theme handles access to `my-account`. Password reset emails require working WordPress mail delivery. |

## Apply the site content updates

For an existing Situ site with the original pages, slides and menus, run `php scripts/apply-site-content.php --check` from the repository root to preview changes. After backing up the target database, run `php scripts/apply-site-content.php --apply` to update the contact details, experience heading, service pages, menus, related links and homepage slide order. The script uses the target site's WordPress IDs and URLs. It moves EP Certificates to drafts and replaces Parcel Delivery with Solar Electricity Systems.

## Theme development

- [front-page.php](wp-content/themes/situ/front-page.php) assembles the homepage. [fields.php](wp-content/themes/situ/fields.php) defines the custom fields.
- [functions.php](wp-content/themes/situ/functions.php) registers content types, menus and the contact handler. [account.php](wp-content/themes/situ/account.php) handles sign-in and password resets.
- The browser loads `site.min.css` and `home.min.js`. After editing `home.js`, regenerate `home.min.js`. The theme also loads `style.css` when its modification time is newer than `site.min.css`.

## Check desktop and mobile layouts

The [performance script](situ-perf/measure.cjs) uses Node.js and Chrome at `C:\Program Files\Google\Chrome\Application\chrome.exe`. It expects a populated homepage with slides, projects and a gallery, plus the `road-construction` and `log-in` pages.

```powershell
cd situ-perf
npm ci
node measure.cjs baseline
```

The script checks the pages at 1440 and 390 pixels wide, exercises the carousel and mobile menu, and records request counts, transfer sizes, load times and Largest Contentful Paint. It saves `baseline.json` and two homepage screenshots in `situ-perf/`.
