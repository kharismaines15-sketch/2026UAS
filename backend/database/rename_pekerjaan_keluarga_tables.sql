-- ============================================================
-- Script: Rename tabel pekerjaans -> pekerjaan, keluargas -> keluarga
-- Untuk kasus tabel SUDAH ada (masih plural) dan cuma mau
-- diubah namanya. Data & foreign key tidak perlu disentuh,
-- MySQL otomatis update FK yang mengarah ke tabel ini.
-- ============================================================

RENAME TABLE pekerjaans TO pekerjaan;
RENAME TABLE keluargas TO keluarga;
