<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Pastikan kolom BRD ada di tabel users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'no_whatsapp')) {
                $table->string('no_whatsapp')->unique()->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'customer'])->default('customer')->after('password');
            }
            if (!Schema::hasColumn('users', 'kuota')) {
                $table->integer('kuota')->default(0)->after('role');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->boolean('status')->default(true)->after('kuota');
            }
        });

        // 2. Tabel quota_histories
        if (!Schema::hasTable('quota_histories')) {
            Schema::create('quota_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('admin_id')->nullable()->constrained('users')->onDelete('set null');
                $table->integer('jumlah');
                $table->enum('jenis', ['tambah', 'kurang', 'pakai']);
                $table->string('keterangan')->nullable();
                $table->timestamps();
            });
        }

        // 3. Tabel invitations
        if (!Schema::hasTable('invitations')) {
            Schema::create('invitations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('template_id')->constrained('templates')->onDelete('restrict');
                $table->string('slug')->unique();
                $table->dateTime('tayang_mulai');
                $table->dateTime('tayang_berakhir');

                // Data Mempelai
                $table->string('nama_lengkap_pria');
                $table->string('panggilan_pria');
                $table->string('ortu_pria');
                $table->string('foto_pria')->nullable();

                $table->string('nama_lengkap_wanita');
                $table->string('panggilan_wanita');
                $table->string('ortu_wanita');
                $table->string('foto_wanita')->nullable();

                $table->string('thumbnail');
                $table->string('link_musik')->nullable();
                $table->string('guest_token', 64)->unique()->nullable();
                $table->boolean('guest_token_active')->default(true);
                $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // 4. Tabel invitation_events (Akad & Resepsi)
        if (!Schema::hasTable('invitation_events')) {
            Schema::create('invitation_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->enum('jenis', ['akad', 'resepsi']);
                $table->date('tanggal');
                $table->string('jam');
                $table->text('alamat');
                $table->text('link_maps')->nullable();
                $table->timestamps();
            });
        }

        // 5. Tabel invitation_galleries (Maks 10 foto)
        if (!Schema::hasTable('invitation_galleries')) {
            Schema::create('invitation_galleries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->string('foto');
                $table->integer('urutan')->default(1);
                $table->timestamps();
            });
        }

        // 6. Tabel love_stories
        if (!Schema::hasTable('love_stories')) {
            Schema::create('love_stories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->string('judul');
                $table->string('periode');
                $table->text('isi');
                $table->integer('urutan')->default(1);
                $table->timestamps();
            });
        }

        // 7. Tabel digital_wallets
        if (!Schema::hasTable('digital_wallets')) {
            Schema::create('digital_wallets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->string('penyedia'); // BCA, Mandiri, Dana, GoPay, dll
                $table->string('no_rekening');
                $table->string('atas_nama');
                $table->timestamps();
            });
        }

        // 8. Tabel guests
        if (!Schema::hasTable('guests')) {
            Schema::create('guests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->string('nama');
                $table->string('no_hp')->nullable();
                $table->string('kode_unik', 32)->unique();
                $table->boolean('status_kirim')->default(false);
                $table->timestamps();
            });
        }

        // 9. Tabel rsvps
        if (!Schema::hasTable('rsvps')) {
            Schema::create('rsvps', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->foreignId('guest_id')->nullable()->constrained('guests')->onDelete('cascade');
                $table->string('nama_tamu')->nullable();
                $table->enum('status_kehadiran', ['hadir', 'tidak_hadir', 'ragu']);
                $table->integer('jumlah_orang')->default(1);
                $table->timestamps();
            });
        }

        // 10. Tabel wishes
        if (!Schema::hasTable('wishes')) {
            Schema::create('wishes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained('invitations')->onDelete('cascade');
                $table->foreignId('guest_id')->nullable()->constrained('guests')->onDelete('cascade');
                $table->string('nama');
                $table->text('pesan');
                $table->boolean('is_visible')->default(true);
                $table->timestamps();
            });
        }

        // 11. Pastikan activity_logs ada
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('aksi');
                $table->text('deskripsi');
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
        Schema::dropIfExists('rsvps');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('digital_wallets');
        Schema::dropIfExists('love_stories');
        Schema::dropIfExists('invitation_galleries');
        Schema::dropIfExists('invitation_events');
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('quota_histories');
    }
};