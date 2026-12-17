const TOKEN = 'GANTI_TOKEN_RAHASIA'; // sama dengan SHEET_TOKEN di .env

function doPost(e) {
  const d = JSON.parse(e.postData.contents);
  if (d.token !== TOKEN) return ContentService.createTextOutput('ditolak');
  const lock = LockService.getScriptLock();
  lock.waitLock(8000);
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  const sh = ss.getSheetByName('Booking') || ss.insertSheet('Booking');
  if (sh.getLastRow() === 0) sh.appendRow(['Kode','Dibuat','Nama','Telepon','Paket','Tanggal','Peserta','Total','Dibayar','Sisa','Status']);
  // tanda ' membuat teks tidak dibaca sebagai rumus
  const row = d.row.map(v => typeof v === 'string' ? "'" + v : v);
  const kode = sh.getRange(1, 1, sh.getLastRow(), 1).getValues().map(r => r[0]);
  const i = kode.indexOf(d.row[0]);
  sh.getRange(i < 0 ? sh.getLastRow() + 1 : i + 1, 1, 1, row.length).setValues([row]);
  lock.releaseLock();
  return ContentService.createTextOutput('ok');
}
