# QRwale Add-ons — 28 December 2026

## Features

- Rate & Review is the first highlighted action in all five public profile designs: default, First, Classic, Solar and Jewellery. Old lower review buttons were moved into this shared action so each page has one review button.
- When a Review URL exists, the button opens it. Otherwise it opens the existing internal rating form.
- Optional WhatsApp Group invite link in business create/edit and public business registration. The link survives the approval process and appears in the approval panel.
- If a group link is saved, the public profile displays Join WhatsApp Group. Business cards in the management list display a WhatsApp Group tag. Clearing the link hides these elements.
- Customer / Business search on the Businesses page supports business name, contact person, business mobile, alternate mobile, email, custom URL and owner name/email/phone. Results are paginated (18 per page); Search, Clear and result count are included.
- Regular users search only their own businesses. Super Admin can search all businesses.
- Group clicks are tracked separately under social_clicks.whatsapp_group.

Scanning the existing business QR opens the profile as before. The customer must press Join WhatsApp Group and complete WhatsApp's join or approval step. Scanning does not automatically add someone to a WhatsApp group. Existing business QR codes do not need to be regenerated.

## Apply to the existing server

1. Copy the changed/new files listed below into the matching paths in your existing Laravel project. The full archive also contains the rest of the original project. Retain your server's existing .env, vendor, storage and uploaded media.
2. From the project root run:

```bash
php artisan migrate --force
php artisan optimize:clear
```

The new migration adds a nullable whatsapp_group_url column to both businesses and business_requests. It does not change existing profile data. No new Composer or npm dependencies were added. If rebuilding your deployment's frontend bundle, use your normal npm ci / npm run build process.

3. Edit a business, paste its https://chat.whatsapp.com/... invite link, and save. Open the existing QR profile to check the top actions. Leave the field empty when no group is needed.
4. Open Businesses and search by a customer name/mobile/email. Clear restores the unfiltered list.

## Verification

Source checks passed for: shared action placement across all five designs, removal of duplicate review buttons, changed Blade directive nesting, valid/invalid WhatsApp invite URL examples, form/approval wiring, and the search ownership/query structure.

PHP, Composer and vendor dependencies were unavailable in the editing environment, so PHP lint, Laravel view compilation, database migrations and runtime tests were not executed here. Runtime regression tests are included in tests/Feature/BusinessAddonsTest.php.

On a development installation with dependencies installed and an app key configured, run the regression tests against an isolated SQLite database:

```bash
DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=BusinessAddons
```

The tests cover storing/clearing group links, invalid destinations, public approval, ownership restrictions, search fields, all profile designs, review fallback and click tracking.

## Changed / new files

- `app/Http/Controllers/BusinessApprovalController.php`
- `app/Http/Controllers/BusinessController.php`
- `app/Http/Controllers/PublicBusinessController.php`
- `app/Http/Requests/BusinessRequest.php`
- `database/migrations/2026_12_28_000001_add_whatsapp_group_url.php`
- `resources/views/admin/business_requests.blade.php`
- `resources/views/business/create.blade.php`
- `resources/views/business/index.blade.php`
- `resources/views/business/partials/profile-actions.blade.php`
- `resources/views/business/qr_page.blade.php`
- `resources/views/business/templates/classic.blade.php`
- `resources/views/business/templates/first.blade.php`
- `resources/views/business/templates/jewellery.blade.php`
- `resources/views/business/templates/solar.blade.php`
- `resources/views/public/business.blade.php`
- `tests/Feature/BusinessAddonsTest.php`
- `ADDONS_UPDATE.md` (this guide)
