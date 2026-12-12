-- OPSIONAL. Impor hanya SATU KALI pada database baru, sebelum dipakai.
-- ID eksplisit menjaga relasi seed. Jangan impor ulang pada database yang sudah dipakai.
SET NAMES utf8mb4;
SET time_zone = '+07:00';
START TRANSACTION;
INSERT INTO categories (id,name) VALUES (1,'Fiksi'),(2,'Pengembangan Diri'),(3,'Sejarah'),(4,'Teknologi');
INSERT INTO books (id,title,author,publication_year,stock,category_id,publisher) VALUES
(1,'Laskar Pelangi','Andrea Hirata',2005,24,1,'Bentang Pustaka'),
(2,'Filosofi Teras','Henry Manampiring',2018,16,2,'Kompas'),
(3,'Laut Bercerita','Leila S. Chudori',2017,1,1,'Kepustakaan Populer Gramedia'),
(4,'Bumi','Tere Liye',2014,20,1,'Gramedia'),
(5,'Negeri 5 Menara','Ahmad Fuadi',2009,18,1,'Gramedia'),
(6,'Atomic Habits','James Clear',2018,10,2,'Gramedia'),
(7,'Sejarah Indonesia Modern','M. C. Ricklefs',2008,8,3,'Serambi'),
(8,'Belajar HTML dan CSS','Tim E-Library',2026,5,4,'Penerbit Demo'),
(9,'Dasar JavaScript','Tim E-Library',2026,4,4,'Penerbit Demo');
INSERT INTO members (id,name,email,phone) VALUES
(1,'Nadia Putri','anggota1@example.com','081234567801'),(2,'Rizky Pratama','anggota2@example.com','081234567802'),
(3,'Siti Aisyah','anggota3@example.com','081234567803'),(4,'Ahmad Fauzan','anggota4@example.com','081234567804'),
(5,'Dewi Lestari','anggota5@example.com','081234567805');
INSERT INTO loans (id,member_id,book_id,borrowed_at,due_at,returned_at) VALUES
(1,1,1,CURRENT_DATE,DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY),NULL),
(2,2,2,DATE_SUB(CURRENT_DATE, INTERVAL 1 DAY),DATE_ADD(CURRENT_DATE, INTERVAL 6 DAY),NULL),
(3,3,4,DATE_SUB(CURRENT_DATE, INTERVAL 2 DAY),DATE_ADD(CURRENT_DATE, INTERVAL 5 DAY),NULL),
(4,4,3,DATE_SUB(CURRENT_DATE, INTERVAL 10 DAY),DATE_SUB(CURRENT_DATE, INTERVAL 3 DAY),NULL),
(5,5,5,DATE_SUB(CURRENT_DATE, INTERVAL 6 DAY),DATE_ADD(CURRENT_DATE, INTERVAL 1 DAY),CURRENT_DATE);
UPDATE app_meta SET revision=revision+1 WHERE id=1;
COMMIT;
