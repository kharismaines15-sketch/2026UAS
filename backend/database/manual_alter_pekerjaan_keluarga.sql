-- ============================================================
-- Script: Tambah tabel pekerjaan & keluarga + FK ke penduduks
-- Tujuan: ubah STRUKTUR saja, data penduduk yang sudah ada
--         (nik, nama, alamat, dll) TIDAK diubah/dihapus.
-- Catatan: keluarga_id tetap NULL untuk data lama karena data
--          asli tidak pernah menyimpan info keluarga/KK.
--          Isi manual belakangan lewat form/edit.
-- ============================================================

START TRANSACTION;

-- 1. Buat tabel pekerjaan
CREATE TABLE IF NOT EXISTS pekerjaan (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL
);

-- 2. Buat tabel keluarga
CREATE TABLE IF NOT EXISTS keluarga (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_kk VARCHAR(16) NOT NULL UNIQUE,
  kepala_keluarga VARCHAR(255) NOT NULL,
  alamat TEXT NOT NULL,
  created_at TIMESTAMP NULL DEFAULT NULL,
  updated_at TIMESTAMP NULL DEFAULT NULL
);

-- 3. Pindahkan nilai unik dari kolom pekerjaan (string) yang sudah
--    ada di penduduks ke tabel pekerjaan, tanpa mengubah isi teksnya
INSERT INTO pekerjaan (nama, created_at, updated_at)
SELECT DISTINCT pekerjaan, NOW(), NOW()
FROM penduduks
WHERE pekerjaan IS NOT NULL AND pekerjaan <> '';

-- 4. Tambah kolom FK baru ke penduduks (nullable dulu supaya
--    baris lama tidak error)
ALTER TABLE penduduks
  ADD COLUMN pekerjaan_id BIGINT UNSIGNED NULL AFTER agama,
  ADD COLUMN keluarga_id  BIGINT UNSIGNED NULL AFTER pekerjaan_id;

-- 5. Isi pekerjaan_id berdasarkan teks pekerjaan lama (mapping,
--    bukan mengubah nilai)
UPDATE penduduks p
JOIN pekerjaan pk ON pk.nama = p.pekerjaan
SET p.pekerjaan_id = pk.id;

-- 6. Pasang foreign key constraint
ALTER TABLE penduduks
  ADD CONSTRAINT fk_penduduks_pekerjaan
    FOREIGN KEY (pekerjaan_id) REFERENCES pekerjaan(id) ON DELETE SET NULL,
  ADD CONSTRAINT fk_penduduks_keluarga
    FOREIGN KEY (keluarga_id) REFERENCES keluarga(id) ON DELETE SET NULL;

-- 7. Hapus kolom pekerjaan (string) lama karena sudah digantikan
--    pekerjaan_id
ALTER TABLE penduduks DROP COLUMN pekerjaan;

COMMIT;

-- ============================================================
-- ROLLBACK (jalankan manual kalau perlu membatalkan)
-- ============================================================
-- ALTER TABLE penduduks ADD COLUMN pekerjaan VARCHAR(255) NULL AFTER agama;
-- UPDATE penduduks p JOIN pekerjaan pk ON pk.id = p.pekerjaan_id SET p.pekerjaan = pk.nama;
-- ALTER TABLE penduduks DROP FOREIGN KEY fk_penduduks_pekerjaan;
-- ALTER TABLE penduduks DROP FOREIGN KEY fk_penduduks_keluarga;
-- ALTER TABLE penduduks DROP COLUMN pekerjaan_id;
-- ALTER TABLE penduduks DROP COLUMN keluarga_id;
-- DROP TABLE IF EXISTS keluarga;
-- DROP TABLE IF EXISTS pekerjaan;
