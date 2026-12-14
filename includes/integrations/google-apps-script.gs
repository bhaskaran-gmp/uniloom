/**
 * UNILOOM contact form -> Google Sheet.
 *
 * Setup (once):
 *  1. Create a Google Sheet, then Extensions > Apps Script, and paste this file.
 *  2. Set SECRET below to a long random text.
 *  3. Deploy > New deployment > Web app. Execute as: Me. Who has access: Anyone.
 *  4. Copy the /exec URL. In includes/config.local.php set
 *     contact.google_sheets: enabled true, webhook_url (that URL), secret (the same text).
 */
const SECRET = 'change-me';

function doPost(e) {
  const d = JSON.parse(e.postData.contents);
  if (d.secret !== SECRET) return reply(false);

  const lock = LockService.getScriptLock();
  lock.waitLock(5000);
  try {
    const sheet = SpreadsheetApp.getActiveSpreadsheet().getSheets()[0];
    if (sheet.getLastRow() === 0) {
      sheet.appendRow(['Received', 'Name', 'Organisation', 'Enquiry Type', 'Email', 'Message', 'Page']);
    }
    // A leading apostrophe stops visitor text from being run as a formula.
    const safe = v => /^[=+\-@\t\r]/.test(v || '') ? "'" + v : (v || '');
    sheet.appendRow([d.received_at, safe(d.name), safe(d.organisation), safe(d.enquiry_type), safe(d.email), safe(d.message), safe(d.page)]);
  } finally {
    lock.releaseLock();
  }
  return reply(true);
}

function reply(ok) {
  return ContentService.createTextOutput(JSON.stringify({ ok: ok })).setMimeType(ContentService.MimeType.JSON);
}
