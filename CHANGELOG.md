# Changelog

All notable changes to `filament-email-log` will be documented in this file.

## 1.0.7 - 2026-12-14

Security fix for the 1.x line (Filament 3): the HTML email preview now renders inside a sandboxed iframe (`sandbox=""`). Scripts in a logged email no longer run in the admin panel's origin. Same fix as 2.0.1.

**Upgrade notes**

- If your app published the view (`resources/views/vendor/filament-email-log/HtmlEmailView.blade.php` or similar), your copy has no sandbox: delete it or publish it again.
- Links in the preview no longer open and forms in an email no longer submit. This is intended.
- Apps with their own EmailResource and view are not affected by this change; check your own view for the same issue.

Also: CI for the 1.x branch (tests, PHPStan, styling) (#6).

## 2.0.1 - 2026-12-14

Security fix: the HTML email preview now renders inside a sandboxed iframe (`sandbox=""`). Scripts in a logged email no longer run in the admin panel's origin.

**Upgrade notes**

- If your app published the view (`resources/views/vendor/filament-email-log/HtmlEmailView.blade.php` or similar), your copy has no sandbox: delete it or publish it again.
- Links in the preview no longer open and forms in an email no longer submit. This is intended.
- Apps with their own EmailResource and view are not affected by this change; check your own view for the same issue.

Also: Filament 4/5 view-page compatibility repairs and a working test setup (#5).

## 0.2.2 - 2022-07-27

No new features.

- Added proper testing for prunable email model.

## v0.2.1 - 2022-07-22

- No functionality added or bugs fixed.
- Added Laravel framework 9.1 dependency. Now testing works in --prefer-lowest and --prefer-stable

## 0.2.0 - 2022-06-29

### Added

- `Email` model is now prunable.
- A raw copy of the email is stored/displayed.
- A debug send information is now stored/displayed.

## 0.1.0 - 2022-06-17

Initial release
