# Panduan desain BLK Mandiri

## Arah
Papan informasi balai latihan: jelas, tegas, cepat dibaca di HP. Ciri khas: meteran kursi (terisi dibanding kuota).

## Referensi
- Skillhub Kemnaker (skillhub.kemnaker.go.id): konteks daftar pelatihan vokasi. Tampilannya belum saya buka.
- GOV.UK Design System (design-system.service.gov.uk): pola tabel, form, dan pesan kesalahan.
Ambil idenya saja, jangan salin kode atau templatenya.

## Token CSS
    :root{
      --biru:#14466B;   /* header, tombol, tautan */
      --tinta:#1C2B36;  /* teks */
      --latar:#F3F5F4;
      --kartu:#FFFFFF;
      --kuning:#F2B705; /* garis header, fokus di atas biru */
      --hijau:#1F6B45;  /* sisa kursi */
      --merah:#A52A2A;  /* penuh, hapus, error */
      --abu:#52616B;    /* teks sekunder, garis input */
      --radius-input:6px; --radius-kartu:8px;
    }
Font: system-ui, Segoe UI, sans-serif. Teks 16px, judul 30px, angka ringkasan 40px. Jarak: 8, 16, 24px.

## Tata letak
- Desktop (1366px): isi maksimal 1000px, kartu 3 kolom, ringkasan 3 kolom.
- HP (375px): 1 kolom, menu turun baris, tabel digulir di dalam kotaknya.

## Komponen dan keadaan
| Komponen | Keadaan |
|---|---|
| Tombol | biasa, hover (lebih gelap), fokus (garis 3px) |
| Kartu pelatihan | tersedia, penuh |
| Input | biasa, fokus, salah (garis merah + pesan di bawah input) |
| Daftar dan tabel | berisi, kosong ("Belum ada pelatihan"), hasil cari nihil |
| Pesan session | berhasil, gagal |

## Aksesibilitas (target WCAG 2.1 AA)
Kontras terhitung: teks di putih 14,5:1; putih di biru 9,9:1; hijau di putih 6,5:1; merah di putih 7,1:1; abu di latar 5,9:1.
Saat membuat CSS: tinggi tombol dan input minimal 44px, fokus terlihat
(biru di latar terang, kuning di header), label pada setiap input, status ditulis dengan kata.
Belum diuji dengan keyboard dan pembaca layar; uji setelah aplikasi jadi.
