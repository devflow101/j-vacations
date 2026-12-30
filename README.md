# J Vacations website

Plain web files, no build step and nothing to keep updated. Everything that goes online is in `site/`.

## Put it online (Hostinger)
1. Back up the current contents of `public_html`.
2. Create the mailbox `enquiries@jvacations.in` in Hostinger (the enquiry form sends from it).
3. Upload everything inside `site/` to `public_html`, replacing the old site.
4. Send one test enquiry with each button. Check the Gmail inbox and spam folder.

## Before going live
- Add Joy's Punjab travel agent licence number: search `LICENCE` in `site/index.html`.

## Every three months
Send one test enquiry, and check the phone number, opening hours and Google rating are still right.

## What is where
- `index.html` all wording, links and destination artwork
- `style.css` colours and layout
- `site.js` banner photos and WhatsApp form
- `enquiry.php` emails the form to Joy
