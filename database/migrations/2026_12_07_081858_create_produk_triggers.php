<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        $this->down();

        if ($driver === 'mysql') {
            DB::unprepared('
                CREATE TRIGGER trg_produk_after_insert
                AFTER INSERT ON produk
                FOR EACH ROW
                BEGIN
                    UPDATE kategori_produk
                    SET jumlah_produk = jumlah_produk + 1
                    WHERE id = NEW.kategori_id;
                END
            ');

            DB::unprepared('
                CREATE TRIGGER trg_produk_after_delete
                AFTER DELETE ON produk
                FOR EACH ROW
                BEGIN
                    UPDATE kategori_produk
                    SET jumlah_produk = GREATEST(CAST(jumlah_produk AS SIGNED) - 1, 0)
                    WHERE id = OLD.kategori_id;
                END
            ');

            DB::unprepared('
                CREATE TRIGGER trg_produk_after_update
                AFTER UPDATE ON produk
                FOR EACH ROW
                BEGIN
                    IF OLD.kategori_id <> NEW.kategori_id THEN
                        UPDATE kategori_produk
                        SET jumlah_produk = GREATEST(CAST(jumlah_produk AS SIGNED) - 1, 0)
                        WHERE id = OLD.kategori_id;

                        UPDATE kategori_produk
                        SET jumlah_produk = jumlah_produk + 1
                        WHERE id = NEW.kategori_id;
                    END IF;
                END
            ');

            return;
        }

        if ($driver === 'sqlite') {
            DB::unprepared('
                CREATE TRIGGER trg_produk_after_insert
                AFTER INSERT ON produk
                BEGIN
                    UPDATE kategori_produk
                    SET jumlah_produk = jumlah_produk + 1
                    WHERE id = NEW.kategori_id;
                END;
            ');

            DB::unprepared('
                CREATE TRIGGER trg_produk_after_delete
                AFTER DELETE ON produk
                BEGIN
                    UPDATE kategori_produk
                    SET jumlah_produk = MAX(jumlah_produk - 1, 0)
                    WHERE id = OLD.kategori_id;
                END;
            ');

            DB::unprepared('
                CREATE TRIGGER trg_produk_after_update
                AFTER UPDATE ON produk
                WHEN OLD.kategori_id != NEW.kategori_id
                BEGIN
                    UPDATE kategori_produk
                    SET jumlah_produk = MAX(jumlah_produk - 1, 0)
                    WHERE id = OLD.kategori_id;

                    UPDATE kategori_produk
                    SET jumlah_produk = jumlah_produk + 1
                    WHERE id = NEW.kategori_id;
                END;
            ');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produk_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produk_after_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_produk_after_update');
    }
};
