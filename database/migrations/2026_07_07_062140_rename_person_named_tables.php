<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop dulu FK constraint yang menempel di anggi_documents
        //    (referensi ke anggi_users) supaya rename tabel aman
        Schema::table('anggi_documents', function (Blueprint $table) {
            $table->dropForeign('anggi_documents_uploaded_by_foreign');
            $table->dropForeign('anggi_documents_reviewed_by_foreign');
        });

        // 2. Rename tabel-tabel yang pakai nama orang
        Schema::rename('anggi_documents', 'documents');
        Schema::rename('anggi_users', 'portal_users');
        Schema::rename('dinda_sensors', 'weather_sensors');
        Schema::rename('transaksi_dita', 'transactions');

        // 3. Buat ulang FK constraint dengan nama baru, mengarah ke portal_users
        Schema::table('documents', function (Blueprint $table) {
            $table->foreign('uploaded_by', 'documents_uploaded_by_foreign')
                  ->references('id')->on('portal_users')
                  ->onDelete('cascade');

            $table->foreign('reviewed_by', 'documents_reviewed_by_foreign')
                  ->references('id')->on('portal_users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        // Rollback: drop FK baru dulu
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign('documents_uploaded_by_foreign');
            $table->dropForeign('documents_reviewed_by_foreign');
        });

        // Balikin nama tabel ke semula
        Schema::rename('documents', 'anggi_documents');
        Schema::rename('portal_users', 'anggi_users');
        Schema::rename('weather_sensors', 'dinda_sensors');
        Schema::rename('transactions', 'transaksi_dita');

        // Buat ulang FK constraint dengan nama & target lama
        Schema::table('anggi_documents', function (Blueprint $table) {
            $table->foreign('uploaded_by', 'anggi_documents_uploaded_by_foreign')
                  ->references('id')->on('anggi_users')
                  ->onDelete('cascade');

            $table->foreign('reviewed_by', 'anggi_documents_reviewed_by_foreign')
                  ->references('id')->on('anggi_users')
                  ->onDelete('set null');
        });
    }
};
