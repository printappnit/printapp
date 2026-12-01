SMART PRINT SYSTEM
==================
QR code in the shop -> customer scans -> uploads document -> print settings + preview ->
pays (bKash / Nagad / Cash) -> after payment the document prints automatically on the
printer you set in the admin panel.

TWO PARTS
  1) Website (PHP + MySQL)  -> goes on your shared hosting  (customer/, admin/, api/, config/, assets/, uploads/, database/, downloads/)
  2) Printer agent (Python) -> runs on the shop PC with the printer  (printer-agent/)  - see printer-agent/README.txt

WEBSITE SETUP (cPanel / shared hosting)
  1. Create a MySQL database + user (cPanel > MySQL Databases).
  2. phpMyAdmin > select the database > Import > database/smart_print.sql
  3. Edit config/database.php (DB_NAME, DB_USER, DB_PASS).
  4. Upload everything EXCEPT the printer-agent folder to public_html (or a sub-folder, e.g. public_html/print).
     Make sure the  uploads/  folder is writable (permission 755, or 775 if uploads fail).
  5. Open  https://yourdomain.com/admin/login.php  -> create your admin account (first time only).
  6. Admin > Settings: set shop name, shop code, bKash/Nagad numbers. Admin > Pricing: set page prices.
  7. Admin > Agent: download the Windows agent, install it on the shop PC and paste the Connect code shown there.
  8. Start the agent on the shop PC. Admin > Printers: add your printer (pick it from the detected list).
  9. Admin > QR poster: print it and stick it in your shop. Done!

PAYMENT HOW IT WORKS
  Cash     : customer places order -> you click "Cash received" in Admin > Payments -> prints.
  bKash/Nagad (Send Money to your number): customer enters the TrxID -> you click "Confirm" in
             Admin > Payments after checking your bKash/Nagad app.  OR set up auto-verify:
             forward the "money received" SMS to  api/webhook.php  (Admin > Settings shows URL + secret);
             then matching TrxID + amount is verified automatically and printing starts by itself.
  (A direct bKash/Nagad merchant-gateway API can be added later; webhook.php is the place to connect it.)

FLOW OF FILES
  customer: index -> upload -> preview -> print-settings -> checkout -> payment -> order-status
  admin   : dashboard, orders, printers, payments, pricing, customers, reports, settings, qr
  api     : upload-api, order-api, payment-api, printer-api (agent), webhook

GOOD TO KNOW
  * Change PHP upload_max_filesize / post_max_size in cPanel > MultiPHP INI Editor if big files fail.
  * PDF page count is read by the customer's browser (pdf.js). For Word/PowerPoint the page count
    is read from the file when possible and the customer confirms it.
  * Uploaded files are stored outside public access (uploads/ is blocked) and deleted automatically
    after N days (Admin > Settings).
  * Use HTTPS on your domain (free SSL in cPanel) - required for safe payments and agent traffic.
  * Default prices, admin account and keys are created at install; nothing is hard-coded.
