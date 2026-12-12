# AfriNative Data website

Plain HTML, CSS, JavaScript and one PHP file. No build step or database.

    index, services, languages, about, how-we-work, contact, privacy  (.html)
    contact.php          form handler
    assets/style.css     colours and layout
    assets/site.js       mobile menu
    assets/favicon.svg   browser tab icon

## Open locally
Double-click `index.html`. The form needs PHP, so it will not send from your computer (or from GitHub Pages).

## Replace before publishing
- `REPLACE-ME@example.com`: find and replace in **all** files (including contact.php).
- `website@YOUR-DOMAIN.example` in contact.php: a real mailbox on your domain.
- `YOUR-DOMAIN.example` in every page: your domain.
- `assets/og-image.png`: add your own 1200x630 sharing image (not included).
- privacy.html: retention period, recipients, date; review it all.
- Review all service and contributor-care wording so it matches what you actually do.
- Somali phrases on the home page: have a fluent speaker approve them.

## Upload to GitHub
Create a repository, choose "Add file > Upload files", drag in the contents of this folder and commit. Do not commit passwords.

## Deploy to HostGator
1. In cPanel, open File Manager and go to `public_html` (or your domain's folder).
2. Upload the zip, extract it, and move the *contents* of `afrinative` into that folder.
3. In cPanel, create the `website@yourdomain` mailbox.
4. Edit the two settings at the top of contact.php.
5. Check the domain uses a supported PHP 8 version and SSL (https) is on.
6. Check email routing and SPF/DKIM under Email settings, especially if your email is hosted elsewhere.

## Test after uploading (not yet tested on HostGator)
- Submit the form and confirm it reaches your inbox (check spam) and that Reply goes to the sender.
- Submit with JavaScript off, and try the email link.
- Open every page on a phone and check the menu.

If `mail()` proves unreliable, ask HostGator about SMTP sending. The email link remains as a fallback.

## Editing later
- Colours: the variables at the top of `assets/style.css` (also favicon.svg and a few dark-panel shades).
- Text: edit between the tags in each .html file. Header and footer repeat in every page and contact.php, so use find and replace across files.
- Images: put them in `assets/` and add `<img src="assets/name.jpg" alt="Description" style="max-width:100%">`.
- Contact details: find and replace the email address and "Nairobi, Kenya".
