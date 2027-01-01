<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasUuid;
class ConsultationPreNatale extends Model
{
    use HasUuid;
    protected $table = 'consultation_pre_natales';

    protected $fillable = [
        'paf',
        'facture_a_terme',
        'pec_cas_sociaux',
        'pec_personnel',
        'gestite',
        'parite',
        'rang',
        'jusqu_a_3_mois',
        'quatrieme_mois',
        'cinquieme_mois',
        'sixieme_mois',
        'septime_mois',
        'huitieme_mois',
        'huitieme_mois_un_demi',
        'neuvieme_mois',
        'poids',
        'taille',
        'p_b',
        't_a',
        'muq',
        'examens_des_seins',
        'oedemes',
        'h_u',
        'b_d_c_f',
        'm_g_f',
        'IVA_IVL',
        'RPR_TPHA',
        'GS_RH',
        'TE',
        'TxHemoglobine',
        'ALB_Suc',
        'Glycemie',
        'Hep_b',
        'TPI_1',
        'TPI_2',
        'TPI_3',
        'TPI_4_et_plus',
        'TPI_sous_TDO',
        'VAT_date',
        'VAT_rang',
        'AM',
        'MSP',
        'AME',
        'ACA',
        'Counseling_PFPP',
        'Fer_Acide',
        'Milda',
        'PROPOSE',
        'ACCEPTE',
        'REALISE',
        'RETIRE',
        'MEDECIN',
        'SAGE_FEMME',
        'INFIRMIER',
        'ASSISTANT_INFIRMIER',
        'OBSERVATIONS',
    ];

    protected function casts(): array
{
    return [
        'OBSERVATIONS' => 'date',
    ];
}

}
