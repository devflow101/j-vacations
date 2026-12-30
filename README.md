# J Vacations website

Plain web files, no build step and nothing to keep updated. Everything that goes online is in `site/`.

## Put it online (Hostinger)
1. Back up the current contents of `public_html`.
2. Create the mailbox `enquiries@jvacations.in` in Hostinger (the enquiry form sends from it).
3. Upload everything inside `site/` to `public_html`, replacing the old site.
4. Send one test enquiry with each button. Check the Gmail inbox and spam folder.

## Licence
No. 1767/MC-6/MA/JAL, valid to 1 December 2029. When it is renewed, search `1767` in `site/index.html` (it appears three times) and update the date.

## Every three months
Send one test enquiry, and check the phone number, opening hours and Google rating are still right.

## What is where
- `index.html` all wording, links and destinations
- `style.css` colours and layout
- `site.js` banner photos and WhatsApp form
- `enquiry.php` emails the form to Joy

## Photos
Singapore, Thailand, Kenya, Australia and India are from Unsplash (free for business use, no credit required).
unsplash.com/photos/ then: sJ7pYyJFyuA, jWKk-0ZBUyg, sefmRllMoDk, JmuyB_LibRo, fU_RObkfzSs.
Bali, Dubai and Santorini came from the previous version of the site; their source is not recorded.

## Test site (Netlify)
`netlify.toml` and `netlify-build.sh` build the test copy. In Netlify, turn on form detection under Forms, then deploy again.
