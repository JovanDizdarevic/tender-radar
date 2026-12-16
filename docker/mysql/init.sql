-- Izvršava se samo pri prvom pravljenju baze (kad volume db_data ne postoji).
-- Pravi posebnu bazu za PHPUnit testove i daje korisniku prava nad njom.
-- Ako u .env promeniš DB_NAME ili DB_USER, promeni ih i ovde.
CREATE DATABASE IF NOT EXISTS tender_radar_test
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON tender_radar_test.* TO 'tender'@'%';
FLUSH PRIVILEGES;
