# Public invitation design import

Implemented December 5, 2026 from `C:\Users\ascampayan\Documents\ChatGPT\birthday project`.

## Completed

- [x] Inspect both Laravel projects and preserve existing uncommitted Composer changes.
- [x] Keep the reference project unchanged.
- [x] Add Tailwind 4 to the existing Vite 6 pipeline.
- [x] Separate public invitation CSS/JavaScript from existing admin assets.
- [x] Import the envelope, cabaret hero, typography, production WebP artwork, disco spheres, countdown, ticket, attire and expandable timeline.
- [x] Bind event details to the database rather than importing the reference configuration or database.
- [x] Preserve the uploaded portrait and its position/scale controls; display it when configured.
- [x] Retain event title, headline, description, deadline, venue and map link.
- [x] Use database event timestamp with its ISO timezone offset for the countdown.
- [x] Adapt program items to the expandable timeline without changing the schema.
- [x] Preserve personalized guest prefilling, invite token, attendance choices, guest count, dynamic questions, message, consent, CSRF and honeypot.
- [x] Preserve traditional POST submission and real server success/error messages.
- [x] Bypass the opening screen and focus feedback after validation or successful submission.
- [x] Preserve readable form access when JavaScript fails or is disabled; support reduced motion.
- [x] Remove design preview controls, source-specific reminder promises and unrelated event poster.
- [x] Build production assets and compile Blade views.
- [x] Pass JavaScript syntax checks and `git diff --check`.
- [x] Pass PHPUnit: 9 tests, 41 assertions, using the configured separate test database.
- [x] Verify real HTTP GET and invalid RSVP POST/redirect: 200 page, validation notice and preserved input; no successful guest submission to the local application database.
- [x] Visually inspect the desktop envelope and opened cabaret hero in Chrome.

## Remaining visual review

- [ ] Compare full-page desktop and mobile screenshots with the reference at 360, 390, 768, 1024 and 1440px.
- [ ] Visually review the lower-page form, program and optional portrait with representative long content.
- [ ] Check keyboard navigation, no-JavaScript and reduced-motion behavior in a browser.
- [ ] Inspect browser console and network for runtime warnings or blocked resources.

The in-app browser host was unavailable. Windows browser automation showed the desktop entrance and hero, then stopped because it could not verify the current browser URL with sufficient confidence. No further UI automation was attempted.

## Scope decisions

The existing database event remains authoritative; the reference event's name, date and venue were not imported. Admin pages, email delivery, queues, reminders and unsubscribe behavior retain their existing implementation.

House rules, parking notes, a separate program-start field, nested activities and a poster upload require additional editable fields/admin work if desired. They are omitted from this import. Confirmation uses the existing success notice rather than adding a separate thank-you route or copying the reference's incompatible JSON submission handler.

The burgundy/gold reference palette remains the theme. Existing admin accent settings apply to form emphasis/focus and the attire swatch; they do not recolor the imported artwork.

## Files and workflow

- `resources/views/invitation.blade.php`: public layout and database bindings.
- `resources/views/invitation/rsvp.blade.php`: existing RSVP fields and feedback.
- `resources/css/invitation.css`: Tailwind theme and imports.
- `resources/css/invitation-design.css`: reference design styles.
- `resources/css/invitation-integration.css`: application/form/accessibility adaptations.
- `resources/js/invitation.js`: entrance, feedback, countdown and standard form behavior.
- `resources/js/invitation-effects.js`, `invitation-disco.js`: imported decorative effects.
- `resources/images/`: copied production artwork; generated via Vite with content hashes.

Run `npm ci` then `npm run build` on a fresh checkout. Use `npm run dev` alongside Laravel for frontend development. On Windows PowerShell with script restrictions, use `npm.cmd`.

No migrations are required for this frontend import. Refresh the existing local application after the build. If Laravel is not running, use `php artisan serve`.
