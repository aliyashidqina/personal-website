PERSONAL PAGE FANCY — Apache + PHP
===================================

Isi paket:
- index.php
- assets/avatar.svg

Yang perlu kamu ganti:
1. Buka index.php
2. Ubah bagian $profile:
   - name
   - role
   - tagline
   - email
   - instagram
   - github
   - linkedin
3. Ubah $skills dan $projects kalau mau dibuat lebih personal.

Cara upload ke Ubuntu Server:
-----------------------------
Masuk ke server via SSH:
ssh username@IP_PUBLIC_SERVER

Install Apache, PHP, dan UFW:
sudo apt update
sudo apt install apache2 php libapache2-mod-php unzip -y
sudo systemctl enable apache2
sudo systemctl start apache2

Konfigurasi firewall:
sudo ufw allow OpenSSH
sudo ufw allow "Apache Full"
sudo ufw enable
sudo ufw status

Upload file:
scp -r personal-page-fancy/* username@IP_PUBLIC_SERVER:/tmp/personal-page-fancy/

Pindahkan ke web root:
sudo rm -rf /var/www/html/*
sudo cp -r /tmp/personal-page-fancy/* /var/www/html/
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 755 /var/www/html

Tes di browser:
http://IP_PUBLIC_SERVER

Catatan penting:
- Jangan menaruh phpinfo() di halaman publik karena bisa menampilkan detail konfigurasi server.
- Untuk nilai tambahan, screenshot:
  1. VM cloud yang aktif
  2. SSH ke Ubuntu Server
  3. systemctl status apache2
  4. php -v
  5. sudo ufw status
  6. Website terbuka dari IP publik
