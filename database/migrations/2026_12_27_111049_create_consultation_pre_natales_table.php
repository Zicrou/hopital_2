<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultation_pre_natales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('paf')->nullable();
            $table->string('facture_a_terme')->nullable();
            $table->string('pec_cas_sociaux')->nullable();
            $table->string('pec_personnel')->nullable();
            $table->string('gestite');
            $table->string('parite');
            $table->enum('rang', ['1', '2', '3', '4', '5', '6', '7', '8']);
            $table->string('jusqu_a_3_mois')->nullable();
            $table->string('quatrieme_mois')->nullable();
            $table->string('cinquieme_mois')->nullable();
            $table->string('sixieme_mois')->nullable();
            $table->string('septime_mois')->nullable();
            $table->string('huitieme_mois')->nullable();
            $table->string('huitieme_mois_un_demi')->nullable();
            $table->string('neuvieme_mois')->nullable();
            $table->string('poids');
            $table->string('taille');
            $table->string('p_b')->nullable();

            $table->string('t_a');
            $table->string('muq');
            $table->string('examens_des_seins');
            $table->string('oedemes');
            $table->string('h_u');
            $table->string('b_d_c_f');

            $table->string('m_g_f');
            $table->string('IVA_IVL')->nullable();
            $table->string('RPR_TPHA')->nullable();
            $table->string('GS_RH')->nullable();
            $table->string('TE')->nullable();
            $table->string('TxHemoglobine')->nullable();
            $table->string('ALB_Suc')->nullable();
            $table->string('Glycemie')->nullable();
            $table->string('Hep_b')->nullable();
            $table->date('TPI_1')->nullable();
            $table->date('TPI_2')->nullable();
            $table->date('TPI_3')->nullable();
            $table->string('TPI_4_et_plus')->nullable();
            $table->string('TPI_sous_TDO')->nullable();
            $table->string('VAT_date')->nullable();
            $table->string('VAT_rang')->nullable();
            $table->string('AM')->nullable();
            $table->string('MSP')->nullable();
            $table->string('AME')->nullable();
            $table->string('ACA')->nullable();
            $table->string('Counseling_PFPP')->nullable();
            $table->string('Fer_Acide')->nullable();
            $table->string('Milda')->nullable();
            $table->string('PROPOSE')->nullable();
            $table->string('ACCEPTE')->nullable();
            $table->string('REALISE')->nullable();
            $table->string('RETIRE')->nullable();
            $table->string('MEDECIN')->nullable();
            $table->string('SAGE_FEMME')->nullable();
            $table->string('INFIRMIER')->nullable();
            $table->string('ASSISTANT_INFIRMIER')->nullable();
            $table->date('OBSERVATIONS')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_pre_natales');
    }
};
