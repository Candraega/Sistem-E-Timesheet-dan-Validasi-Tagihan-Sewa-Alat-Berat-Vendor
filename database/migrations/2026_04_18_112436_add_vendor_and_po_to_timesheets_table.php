<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('timesheets', function (Blueprint $table) {
        // Tambahin Vendor (Setelah kolom foreman_id biar rapi)
        // $table->foreignId('vendor_id')->after('foreman_id')->constrained('vendors')->onDelete('cascade');
        
        // Tambahin PO (Nullable karena awalnya kosong, diisi Manager nanti)
        $table->foreignId('purchase_order_id')->nullable()->after('vendor_id')->constrained('purchase_orders')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('timesheets', function (Blueprint $table) {
        $table->dropForeign(['vendor_id']);
        $table->dropColumn('vendor_id');
        
        $table->dropForeign(['purchase_order_id']);
        $table->dropColumn('purchase_order_id');
    });
}
};
