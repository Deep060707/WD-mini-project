# Charusat Travel - Project Initialization

## Scope
A student-focused travel agency portal providing destination discovery, package browsing, booking management, events, FAQs, and role-based access (student/user and admin).

## User Roles
- Student/User: browse, register, login, view dashboard, manage bookings and profile
- Admin: manage users, events, and oversee bookings

## Key Pages
- Home `index.php`
- About `about.php`
- Destinations `destinations.php`
- Tours `tours.php`
- Packages `packages.php`
- Events `events.php`
- Gallery `gallery.php`
- Contact `contact.php`
- FAQ `faq.php`
- Register `register.php`
- Login `login.php`
- Dashboard `dashboard.php`
- Profile `profile.php`
- Bookings `bookings.php`
- Admin `admin.php`
- Terms `terms.php`
- Privacy `privacy.php`
- Sitemap `sitemap.php` and `sitemap.xml`

## Navigation & Flow
- Primary nav in `includes/header.php`. All pages include shared header/footer.
- Anonymous users: Home → browse pages → register/login.
- Authenticated users: Login → Dashboard → Bookings/Profile.
- Admins: Admin panel with links to admin modules.

## Tech & Structure
- HTML5 semantic layout with PHP includes for header/footer
- CSS: `assets/css/styles.css` (responsive with grid/flex)
- JS: `assets/js/main.js` (nav toggle, simple collapsibles)
- Assets: `assets/img` for logos/images

## Sitemap
See `sitemap.php` (HTML) and `sitemap.xml` (search engines).

## Next Steps (per labs overview)
- CO2: Add responsive layouts for Home/About/Register
- CO3/CO4: Add JS validation, dynamic modules (FAQ/events)
- CO5: Introduce PHP sessions, forms, DB CRUD (MySQL)

## Run Locally
Place the project under `C:/xampp/htdocs/k` and open `http://localhost/k/` in the browser.
