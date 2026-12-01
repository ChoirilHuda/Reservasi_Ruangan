# Reservasi_Ruangan
 
## data admin
username : satria    
passwd   : admin    

## data petugas
username : bima    
passwd   : petugas   

## Cara Instalasi
1. Buat database MySQL baru dan import file `db.sql`.
2. Sesuaikan konfigurasi koneksi database pada `config/koneksi.php`.
3. Letakkan folder proyek di direktori server (`htdocs` / `public_html`), lalu buka `login.php` di browser

## Catatan Keamanan (`setup_user.php`)
`setup_user.php` hanya digunakan untuk inisialisasi akun awal dan sebaiknya **dihapus setelah proses instalasi/hosting selesai**   
karena:
1. Menyimpan username dan password default secara langsung di dalam kode sumber (`satria`/`admin` dan `bima`/`petugas`).
2. Menggunakan query `ON DUPLICATE KEY UPDATE` jadi menimpa password akun yang sudah ada menjadi password bawaan setiap kali file diakses.
