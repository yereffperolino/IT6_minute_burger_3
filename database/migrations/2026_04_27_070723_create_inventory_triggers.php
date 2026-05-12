<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // TRIGGER 1 ADD THE RECEIVED QUANTITY TO THE TOTAL QUANTITY OF PRODUCTS
        DB::unprepared('
            CREATE TRIGGER trg_AfterBatchInsert
            AFTER INSERT ON delivery_details
            FOR EACH ROW
            BEGIN
                UPDATE products
                SET    total_quantity = total_quantity + NEW.quantity_received
                WHERE  product_id = NEW.product_id;
            END
        ');

        // TRIGGER 2 PANG PREVENT PARA KUNG MASUBRAAN OG DEDUC I REJECT NIYA

        DB::unprepared('
            CREATE TRIGGER trg_BeforeStockOutInsert
            BEFORE INSERT ON stock_outs
            FOR EACH ROW
            BEGIN
                DECLARE v_remaining INT DEFAULT 0;

                SELECT remaining_stock
                INTO   v_remaining
                FROM   delivery_details
                WHERE  delivery_detail_id = NEW.delivery_detail_id;

                IF NEW.quantity_removed > v_remaining THEN
                    SIGNAL SQLSTATE \'45000\'
                    SET MESSAGE_TEXT = \'Over-deduction prevented: quantity_removed exceeds remaining_stock in this batch.\';
                END IF;
            END
        ');

        // TRIGGER 3 AFTER STOCK OUT MAG DEDUCTS ANG QUANTITY SA BATCH AND TOTAL PRODUCT
        
        DB::unprepared('
            CREATE TRIGGER trg_AfterStockOutInsert
            AFTER INSERT ON stock_outs
            FOR EACH ROW
            BEGIN
                UPDATE delivery_details
                SET    remaining_stock = remaining_stock - NEW.quantity_removed
                WHERE  delivery_detail_id = NEW.delivery_detail_id;

                UPDATE products
                SET    total_quantity = total_quantity - NEW.quantity_removed
                WHERE  product_id = NEW.product_id;
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_BeforeStockOutInsert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_AfterStockOutInsert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_AfterBatchInsert');
    }
};
