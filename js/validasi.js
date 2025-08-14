document.addEventListener('DOMContentLoaded', function() {
  const ipkInput = document.getElementById('ipk');
  const beasiswa = document.getElementById('jenisBeasiswa');
  const upload = document.getElementById('uploadBerkas');
  const btnDaftar = document.getElementById('btnDaftar');

  function cekIpk() {
    const ipk = parseFloat(ipkInput.value);
    if (!isNaN(ipk) && ipk >= 3) {
      beasiswa.disabled = false;
      upload.disabled = false;
      btnDaftar.disabled = false;
      beasiswa.focus();
    } else {
      beasiswa.disabled = true;
      upload.disabled = true;
      btnDaftar.disabled = true;
    }
  }

  // Jalankan cek saat input IPK berubah
  ipkInput.addEventListener('input', cekIpk);

  // Jalankan cek saat halaman load
  cekIpk();
});
