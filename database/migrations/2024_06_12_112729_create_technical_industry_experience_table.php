<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Enums\LeadAuditor;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('technical_industry_experience', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_auditor');
            $table->foreign('id_auditor')->references('id')->on('users')->onDelete('cascade');

            $table->enum('Apparel&Home_Textile(I01)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Trims&Accessories_Apparel(I02)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Fabric(I03)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Luggage_Case(I04)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Bag(I05)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Hardware&Tools(I06)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('General_Hardgoods(I07)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Toys_Plush(I08)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Toys_E&E(I09)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Toys_Cosmetics/Paint/Dough(I10)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Toys - Others(I11)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Electrical&Electronic_Products(I12)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Candle_and_Candle_Accessories(I13)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Footwear(I14)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Furniture(I15)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Health_and_Beauty_Items(I16)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Home_Decoration/Home_Renovation(I17)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Kitchenware(I18)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Packaging_Materials(I19)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Pet_Supplies_Items(I20)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Sporting_Goods(I21)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Stationery_and_Art_Materials(I22)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Food(I23)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Leather(I24)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Chemical(I25)', LeadAuditor::lead_auditor())->nullable();
            $table->enum('Others', LeadAuditor::lead_auditor())->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('technical_industry_experience');
    }
};
