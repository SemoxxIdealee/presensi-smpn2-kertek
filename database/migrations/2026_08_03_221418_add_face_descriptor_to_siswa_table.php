public function up(): void
{
    Schema::table('siswa', function (Blueprint $table) {
        $table->longText('face_descriptor')->nullable()->after('qr_code');
    });
}

public function down(): void
{
    Schema::table('siswa', function (Blueprint $table) {
        $table->dropColumn('face_descriptor');
    });
}