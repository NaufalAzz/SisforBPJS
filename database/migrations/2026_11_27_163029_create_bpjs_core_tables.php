<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('divisi', function (Blueprint $table): void {
            $table->id('id_divisi');
            $table->string('nama_divisi', 50)->unique();
            $table->timestamps();
        });
        Schema::create('jabatan', function (Blueprint $table): void {
            $table->id('id_jabatan');
            $table->string('nama_jabatan', 50)->unique();
            $table->timestamps();
        });
        Schema::create('tarif_kelas', function (Blueprint $table): void {
            $table->id('id_tarif');
            $table->unsignedTinyInteger('kelas_bpjs')->unique();
            $table->decimal('tarif_per_orang', 12, 2);
            $table->timestamps();
        });
        Schema::create('golongan_kelas', function (Blueprint $table): void {
            $table->id('id_golongan');
            $table->string('nama_golongan', 30)->unique();
            $table->foreignId('id_tarif')->constrained('tarif_kelas', 'id_tarif')->restrictOnDelete();
            $table->timestamps();
        });
        Schema::create('pegawai', function (Blueprint $table): void {
            $table->string('nip', 20)->primary();
            $table->string('nama', 100);
            $table->char('jenis_kelamin', 1);
            $table->date('tanggal_lahir');
            $table->string('pendidikan_terakhir', 20);
            $table->date('tanggal_mulai_kerja');
            $table->string('status_pernikahan', 20);
            $table->string('no_hp', 15)->nullable();
            $table->foreignId('id_divisi')->constrained('divisi', 'id_divisi')->restrictOnDelete();
            $table->foreignId('id_jabatan')->constrained('jabatan', 'id_jabatan')->restrictOnDelete();
            $table->foreignId('id_golongan')->constrained('golongan_kelas', 'id_golongan')->restrictOnDelete();
            $table->timestamps();
            $table->index(['id_divisi', 'id_golongan']);
        });
        Schema::create('keluarga', function (Blueprint $table): void {
            $table->id('id_keluarga');
            $table->string('nip', 20);
            $table->foreign('nip')->references('nip')->on('pegawai')->restrictOnDelete();
            $table->string('nama', 100);
            $table->string('hubungan', 20);
            $table->boolean('status_aktif')->default(true);
            $table->date('tanggal_mulai_aktif')->nullable();
            $table->date('tanggal_akhir_aktif')->nullable();
            $table->timestamps();
            $table->index(['nip', 'status_aktif']);
        });
        Schema::create('riwayat_keluarga', function (Blueprint $table): void {
            $table->id('id_riwayat');
            $table->foreignId('id_keluarga')->constrained('keluarga', 'id_keluarga')->restrictOnDelete();
            $table->string('jenis_perubahan', 30);
            $table->date('tanggal_perubahan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->index(['tanggal_perubahan', 'jenis_perubahan']);
        });
        Schema::create('bpjs', function (Blueprint $table): void {
            $table->id('id_bpjs');
            $table->string('nip', 20);
            $table->foreign('nip')->references('nip')->on('pegawai')->restrictOnDelete();
            $table->char('periode', 7);
            $table->unsignedTinyInteger('kelas_bpjs');
            $table->unsignedInteger('jumlah_tanggungan');
            $table->decimal('tarif_per_orang', 15, 2);
            $table->unsignedTinyInteger('persentase_perusahaan')->default(60);
            $table->decimal('total_premi', 15, 2);
            $table->decimal('subsidi_perusahaan', 15, 2);
            $table->decimal('potongan_pegawai', 15, 2);
            $table->decimal('biaya_tambahan', 15, 2)->default(0);
            $table->decimal('gaji_pokok_eksternal', 15, 2)->nullable();
            $table->string('status_proses', 20)->default('draft');
            $table->timestamps();
            $table->unique(['nip', 'periode']);
            $table->index(['periode', 'kelas_bpjs']);
        });
        Schema::create('potongan_gaji', function (Blueprint $table): void {
            $table->id('id_potongan');
            $table->foreignId('id_bpjs')->unique()->constrained('bpjs', 'id_bpjs')->restrictOnDelete();
            $table->decimal('potongan_bpjs', 15, 2);
            $table->decimal('potongan_selisih_rs', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2);
            $table->timestamp('difinalisasi_pada')->nullable();
            $table->foreignId('difinalisasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        Schema::create('tagihan_rs', function (Blueprint $table): void {
            $table->id('id_tagihan');
            $table->string('nip', 20);
            $table->foreign('nip')->references('nip')->on('pegawai')->restrictOnDelete();
            $table->string('nama_rs', 100);
            $table->decimal('total_tagihan', 15, 2);
            $table->decimal('ditanggung_bpjs', 15, 2);
            $table->decimal('selisih_biaya', 15, 2);
            $table->string('status_bayar', 20);
            $table->date('tanggal_tagihan')->nullable();
            $table->string('status_pembebanan', 20)->default('belum_ditinjau');
            $table->timestamps();
            $table->index(['nip', 'status_bayar']);
        });
        Schema::create('klaim_exception', function (Blueprint $table): void {
            $table->id('id_klaim');
            $table->string('nip', 20);
            $table->foreign('nip')->references('nip')->on('pegawai')->restrictOnDelete();
            $table->string('jenis_klaim', 50);
            $table->decimal('jumlah_biaya', 15, 2);
            $table->string('status_persetujuan', 30);
            $table->string('penanggung_jawab', 30);
            $table->date('tanggal_kejadian')->nullable();
            $table->timestamps();
            $table->index(['nip', 'status_persetujuan']);
        });
        Schema::create('naik_kelas', function (Blueprint $table): void {
            $table->id('id_naik_kelas');
            $table->string('nip', 20);
            $table->foreign('nip')->references('nip')->on('pegawai')->restrictOnDelete();
            $table->unsignedTinyInteger('kelas_asal');
            $table->unsignedTinyInteger('kelas_tujuan');
            $table->string('alasan', 30);
            $table->decimal('selisih_tarif', 15, 2);
            $table->string('penanggung_selisih', 30);
            $table->date('tanggal_kejadian')->nullable();
            $table->timestamps();
            $table->index(['nip', 'tanggal_kejadian']);
        });
        Schema::create('potongan_gaji_item', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_potongan')->constrained('potongan_gaji', 'id_potongan')->cascadeOnDelete();
            $table->string('sumber_tipe', 20);
            $table->unsignedBigInteger('sumber_id');
            $table->decimal('nominal', 15, 2);
            $table->string('keterangan', 160)->nullable();
            $table->timestamps();
            $table->unique(['sumber_tipe', 'sumber_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('potongan_gaji_item');
        Schema::dropIfExists('naik_kelas');
        Schema::dropIfExists('klaim_exception');
        Schema::dropIfExists('tagihan_rs');
        Schema::dropIfExists('potongan_gaji');
        Schema::dropIfExists('bpjs');
        Schema::dropIfExists('riwayat_keluarga');
        Schema::dropIfExists('keluarga');
        Schema::dropIfExists('pegawai');
        Schema::dropIfExists('golongan_kelas');
        Schema::dropIfExists('tarif_kelas');
        Schema::dropIfExists('jabatan');
        Schema::dropIfExists('divisi');
    }
};
