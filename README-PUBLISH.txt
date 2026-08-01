APL GROUP — PRODUCTION-READY PACKAGE

Implemented:
- Greek and English site
- No Google Analytics
- No Meta Pixel
- No advertising or optional cookies
- No separate database for contact requests
- Contact form sends only to apl@apl.gr
- Spam honeypot and server-side validation
- Required Privacy Policy acceptance
- Success and error pages
- Mobile click-to-call and click-to-email
- Security headers for Apache hosting

SERVER REQUIREMENTS
- PHP 8.0 or newer
- PHP mail() enabled and correctly configured
- Apache hosting recommended for the included .htaccess

IMPORTANT BEFORE GOING LIVE
1. Upload the CONTENTS of this folder to the public root of apl.gr.
2. Test the form from the live domain.
3. Ask the hosting provider to configure SPF/DKIM/DMARC and ensure website@apl.gr can send mail.
4. Keep the existing MX/email records unchanged during DNS changes.
5. Have the final legal/company identity details reviewed before public launch.

No analytics or advertising cookies are included, so no consent banner has been added.


V2 CHANGES
- Improved Android/mobile responsive behavior
- Mobile menu now opens as a full-height touch-friendly panel
- Added Android theme color and web manifest
- Contact and Project Assessment are now separate pages
- Contact page contains general company contact information
- Assessment form is available only on assessment.html
