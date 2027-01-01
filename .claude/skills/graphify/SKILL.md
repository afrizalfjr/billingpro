---
name: graphify
description: Peta kode lokal untuk pertanyaan lintas file di repo ini, misalnya siapa memanggil fungsi X, apa yang terdampak bila X diubah, atau bagaimana alur X antar controller, library, dan model. Jangan dipakai untuk pencarian satu simbol atau teks; pakai grep.
---

# Graphify (lokal)

Berjalan penuh di mesin ini tanpa LLM. Kode tidak dikirim ke luar.

```bash
command -v graphify >/dev/null || uv tool install graphifyy==0.9.139
graphify update .                         # dari root repo, sekitar 5 detik
graphify affected "approveOrder"          # siapa yang terdampak
graphify query "approveOrder lisensi" --budget 1000
```

- Ulangi `graphify update .` setelah pindah branch atau mengubah kode. Hasilnya di `graphify-out/` (tidak di-commit).
- Route di `app/Config/Routes.php` menyebut controller sebagai teks, jadi bisa tidak terbaca. Hasil kosong bukan bukti fungsi tidak dipakai: pastikan dengan `grep -rn "namaFungsi" app`.
- Jangan jalankan `graphify extract`, `label`, atau `add`, dan jangan pakai plugin Graphify versi cloud untuk repo ini tanpa izin Afrizal, karena isi repo bisa terkirim ke layanan luar.
