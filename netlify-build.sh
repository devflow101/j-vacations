#!/bin/sh
# Copies site/ to dist/ and switches the enquiry form from Hostinger's PHP script to Netlify Forms.
set -e
rm -rf dist
cp -r site dist
rm dist/.htaccess dist/enquiry.php dist/sitemap.xml dist/robots.txt
sed 's|<form id="form" action="enquiry.php" method="post">|<form id="form" name="enquiry" action="/thank-you" method="post" data-netlify="true" netlify-honeypot="jv_check"><input type="hidden" name="form-name" value="enquiry">|' site/index.html > dist/index.html
grep -q 'data-netlify="true"' dist/index.html
