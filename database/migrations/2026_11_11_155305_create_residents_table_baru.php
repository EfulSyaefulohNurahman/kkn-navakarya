<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat tabel users
        DB::statement('CREATE TABLE IF NOT EXISTS users (
            id SERIAL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            email_verified_at TIMESTAMP NULL,
            password VARCHAR(255) NOT NULL,
            remember_token VARCHAR(100) NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )');

        // 2. Buat tabel sessions (PENTING untuk mengatasi error di gambar)
        DB::statement('CREATE TABLE IF NOT EXISTS sessions (
            id VARCHAR(255) PRIMARY KEY,
            user_id BIGINT NULL,
            ip_address VARCHAR(45) NULL,
            user_agent TEXT NULL,
            payload TEXT NOT NULL,
            last_activity INT NOT NULL
        )');

        // 3. Buat tabel residents (Warga)
        DB::statement('CREATE TABLE IF NOT EXISTS residents (
            id SERIAL PRIMARY KEY,
            no_kk VARCHAR(255) UNIQUE NOT NULL,
            kepala_keluarga VARCHAR(255) NOT NULL,
            alamat TEXT NOT NULL,
            jumlah_anggota INT NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )');

        // 4. Buat tabel waste_records (Pencatatan Sampah KKN)
        DB::statement('CREATE TABLE IF NOT EXISTS waste_records (
            id SERIAL PRIMARY KEY,
            resident_id INT REFERENCES residents(id) ON DELETE CASCADE,
            organic_kg NUMERIC(8,2) DEFAULT 0,
            inorganic_kg NUMERIC(8,2) DEFAULT 0,
            residue_kg NUMERIC(8,2) DEFAULT 0,
            photo_url TEXT NULL,
            tanggal_timbang DATE NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )');
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS waste_records');
        DB::statement('DROP TABLE IF EXISTS residents');
        DB::statement('DROP TABLE IF EXISTS sessions');
        DB::statement('DROP TABLE IF EXISTS users');
    }
};