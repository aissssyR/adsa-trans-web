const TOKEN = 'GANTI_DENGAN_TOKEN_RAHASIA'; // samakan dengan SHEET_TOKEN

function doPost(e) {
  const d = JSON.parse(e.postData.contents);
  if (d.token !== TOKEN) return ContentService.createTextOutput('DITOLAK');
  const lock = LockService.getScriptLock();
  lock.waitLock(8000);
  try {
    const sh = SpreadsheetApp.getActiveSpreadsheet().getSheets()[0];
    if (sh.getLastRow() === 0) sh.appendRow(['Kode','Dibuat','Nama','WA','Paket','Berangkat','Jumlah','Total','Dibayar','Sisa','Status','Catatan']);
    // cegah teks pelanggan dibaca sebagai rumus
    const row = d.row.map(v => typeof v === 'string' && /^[=+\-@0]/.test(v) ? "'" + v : v);
    const codes = sh.getRange(1, 1, sh.getLastRow(), 1).getValues().map(r => r[0]);
    const i = codes.indexOf(d.row[0]);
    if (i < 0) sh.appendRow(row);
    else sh.getRange(i + 1, 1, 1, row.length).setValues([row]);
    return ContentService.createTextOutput('OK');
  } finally {
    lock.releaseLock();
  }
}
