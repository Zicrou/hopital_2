<?php

namespace App\Http\Controllers;

use App\Models\ConsultationPreNatale;
use App\Models\OuiNon;
use Illuminate\Http\Request;

class ConsultationPreNataleController extends Controller
{
    private const Rang = [
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
        '5' => '5',
        '6' => '6',
        '7' => '7',
        '8' => '8',
    ];

    public function index()
    {
        //     $colonnes = [
        //     'Paf'               => 'PAF',
        //     'facture_a_terme'   => 'Facture à terme',
        //     'pec_cas_sociaux'   => 'PEC cas sociaux',
        //     'pec_personnel'     => 'PEC personnel',
        //     'gestite'           => 'Gestité',
        //     'parite'            => 'Parité',
        //     'rang'              => 'Rang',
        //     'jusqu_a_3_mois'    => '≤ 3 mois 12SA',
        //     '4_mois'    => '4ème mois 18SA',
        //     '5_mois'    => '5ème mois 22SA',
        //     '6_mois'    => '6ème mois 28SA',
        //     '7_mois'    => '7ème mois 32SA',
        //     '8_mois'    => '8ème mois 36SA',
        //     '8_mois_1/2'    => '8ème mois 1/2 38SA',
        //     '9_mois'    => '9ème mois 40SA',
        //     'poids'              => 'Poids',
        //     'taille'             => 'Taille',
        //     'p_b'                => 'P B(mm)',
        //     't_a'                => 'T A',
        //     'muq'                => 'Muq',
        //     'examens_des_seins'  => 'Examens des seins',
        //     'oedemes'            => 'Oedèmes',
        //     'h_u'                => 'H U',
        //     'b_d_c_f'            => 'B D C F',
        //     'm_g_f'              => 'M G F',
        //     'IVA/IVG'            => 'IVA/IVG',
        //     'PR/TPHA'            => 'PR/TPHA',
        //     'GS/RH'              => 'GS/RH',
        //     'TE'                 => 'TE',
        //     'TxHemoglobine'      => 'Tx Hemoglobine',
        //     'ALB/Suc'            => 'ALB/Suc',
        //     'Glycemie'           => 'Glycémie',
        //     'Hep_b'              => 'Hep b',
        //     'TPI_1'              => 'TPI 1',
        //     'TPI_2'              => 'TPI 2',
        //     'TPI_3'              => 'TPI 3',
        //     'TPI_4_et_+'         => 'TPI 4 et +',
        //     'TPI_sous_TDO'       => 'TPI sous TDO',
        //     'VAT_date'           => 'VAT date',
        //     'VAT_rang'           => 'VAT rang',
        //     'AM'                 => 'AM',
        //     'MSP'                => 'MSP',
        //     'AME'                => 'AME',
        //     'ACA'                => 'ACA',
        //     'Counseling_PFPP'    => 'Counseling PFPP',
        //     'fer/acide'           => 'Fer/Acide',
        //     'milda'              => 'Milda',
        //     'propose'             => 'PROPOSÉ',
        //     'accepte'             => 'ACCEPTÉ',
        //     'realise'             => 'RÉALISÉ',
        //     'retire'              => 'RETIRÉ',
        //     'medecin'             => 'MÉDECIN',
        //     'sage_femme'          => 'SAGE-FEMME',
        //     'infirmier'           => 'INFIRMIER',
        //     'assistant_infirmier'   => 'ASSISTANT INFIRMIER',
        //     'observations'        => 'Observations',

        // ];
        $cpns = ConsultationPreNatale::all();
        return view('consultation_pre_natale.index', compact('cpns'));
    }

    public function create()
    {

        $ouiNon = OuiNon::all();

        return view('consultation_pre_natale.form', [
            'cpn' => new ConsultationPreNatale,
            'ouiNon' => $ouiNon->pluck('libelle', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'paf' => ['nullable', 'string', 'max:100'],
            'facture_a_terme' => ['nullable', 'string', 'max:50'],
            'pec_cas_sociaux' => ['nullable', 'string', 'max:50'],
            'pec_personnel' => ['nullable', 'string', 'max:50'],
            'gestite' => ['required', 'string', 'max:100'],
            'parite' => ['required', 'string', 'max:100'],
            'rang' => ['required', 'string', 'in:1,2,3,4,5,6,7,8'],
            'jusqu_a_3_mois' => ['nullable', 'string', 'max:100'],
            'quatrieme_mois' => ['nullable', 'string', 'max:100'],
            'cinquieme_mois' => ['nullable', 'string', 'max:100'],
            'sixieme_mois' => ['nullable', 'string', 'max:100'],
            'septime_mois' => ['nullable', 'string', 'max:100'],
            'huitieme_mois' => ['nullable', 'string', 'max:100'],
            'huitieme_mois_un_demi' => ['nullable', 'string', 'max:100'],
            'neuvieme_mois' => ['nullable', 'string', 'max:100'],
            'poids' => ['required', 'string', 'max:100'],
            'taille' => ['required', 'string', 'max:100'],
            'p_b' => ['nullable', 'string', 'max:100'],
            't_a' => ['required', 'string', 'max:100'],
            'muq' => ['required', 'string', 'max:100'],
            'examens_des_seins' => ['required', 'string', 'max:100'],
            'oedemes' => ['required', 'string', 'max:100'],
            'h_u' => ['required', 'string', 'max:100'],
            'b_d_c_f' => ['required', 'string', 'max:100'],
            'm_g_f' => ['required', 'string', 'max:100'],
            'IVA_IVL' => ['nullable', 'string', 'max:100'],
            'RPR_TPHA' => ['nullable', 'string', 'max:100'],
            'GS_RH' => ['nullable', 'string', 'max:100'],
            'TE' => ['nullable', 'string', 'max:100'],
            'TxHemoglobine' => ['nullable', 'string', 'max:100'],
            'ALB_Suc' => ['nullable', 'string', 'max:100'],
            'Glycemie' => ['nullable', 'string', 'max:100'],
            'Hep_b' => ['nullable', 'string', 'max:100'],
            'TPI_1' => ['nullable', 'string'],
            'TPI_2' => ['nullable', 'string'],
            'TPI_3' => ['nullable', 'string'],
            'TPI_4_et_plus' => ['nullable', 'string', 'max:100'],
            'TPI_sous_TDO' => ['nullable', 'string', 'max:100'],
            'VAT_date' => ['nullable', 'string', 'max:100'],
            'VAT_rang' => ['nullable', 'string', 'max:100'],
            'AM' => ['nullable', 'string', 'max:100'],
            'MSP' => ['nullable', 'string', 'max:100'],
            'AME' => ['nullable', 'string', 'max:100'],
            'ACA' => ['nullable', 'string', 'max:100'],
            'Counseling_PFPP' => ['nullable', 'string', 'max:100'],
            'Fer_Acide' => ['nullable', 'string', 'max:100'],
            'Milda' => ['nullable', 'string', 'max:100'],
            'PROPOSE' => ['nullable', 'string', 'max:100'],
            'ACCEPTE' => ['nullable', 'string', 'max:100'],
            'REALISE' => ['nullable', 'string', 'max:100'],
            'RETIRE' => ['nullable', 'string', 'max:100'],
            'MEDECIN' => ['nullable', 'string', 'max:100'],
            'SAGE_FEMME' => ['nullable', 'string', 'max:100'],
            'INFIRMIER' => ['nullable', 'string', 'max:100'],
            'ASSISTANT_INFIRMIER' => ['nullable', 'string', 'max:100'],
            'OBSERVATIONS' => ['required', 'date'],
        ], self::validationMessages(), self::validationAttributes());

        $professionnels = [
            'MEDECIN' => $data['MEDECIN'] ?? null,
            'SAGE_FEMME' => $data['SAGE_FEMME'] ?? null,
            'INFIRMIER' => $data['INFIRMIER'] ?? null,
            'ASSISTANT_INFIRMIER' => $data['ASSISTANT_INFIRMIER'] ?? null,
        ];
        $nombreDeProfessionnels = count(array_filter(
            $professionnels,
            static fn (?string $professionnel): bool => filled($professionnel),
        ));

        if ($nombreDeProfessionnels !== 1) {
            $message = $nombreDeProfessionnels === 0
                ? 'Sélectionnez un professionnel pour cette consultation.'
                : 'Sélectionnez un seul professionnel pour cette consultation.';

            return back()->withErrors(['MEDECIN' => $message])->withInput();
        }

        // $resultats = [
        //     'PROPOSE' => $data['PROPOSE'] ?? null,
        //     'ACCEPTE' => $data['ACCEPTE'] ?? null,
        //     'REALISE' => $data['REALISE'] ?? null,
        //     'RETIRE' => $data['RETIRE'] ?? null,
        // ];
        // $nombreDeResultats = count(array_filter(
        //     $resultats,
        //     static fn (?string $resultat): bool => filled($resultat),
        // ));

        // if ($nombreDeResultats === 0) {
        //     $message = 'Sélectionnez un statut pour cette consultation.';

        //     return back()->withErrors(['Dépistage' => $message])->withInput();
        // }

        $periode_grossesse = [
            'jusqu_a_3_mois' => $data['jusqu_a_3_mois'] ?? null,
            'quatrieme_mois' => $data['quatrieme_mois'] ?? null,
            'cinquieme_mois' => $data['cinquieme_mois'] ?? null,
            'sixieme_mois' => $data['sixieme_mois'] ?? null,
            'septieme_mois' => $data['septieme_mois'] ?? null,
            'huitieme_mois' => $data['huitieme_mois'] ?? null,
            'huitieme_mois_un_demi' => $data['huitieme_mois_un_demi'] ?? null,
            'neuvieme_mois' => $data['neuvieme_mois'] ?? null,
        ];
        $nombreDeperiodes = count(array_filter(
            $periode_grossesse,
            static fn (?string $periode): bool => filled($periode),
        ));

        if ($nombreDeperiodes === 0) {
            $message = 'Sélectionnez une période de grossesse pour cette consultation.';

            return back()->withErrors(['PERIODE_GROSSESSE' => $message])->withInput();
        }

        ConsultationPreNatale::create($data);
        return redirect()->route('cpn.index')->with('success', 'Consultation prénatale créée avec succès.');

    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $cpn = ConsultationPreNatale::findOrFail($id);

        return view('consultation_pre_natale.form', [
            'cpn' => $cpn,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'paf' => ['nullable', 'string', 'max:100'],
            'facture_a_terme' => ['nullable', 'string', 'max:50'],
            'pec_cas_sociaux' => ['nullable', 'string', 'max:50'],
            'pec_personnel' => ['nullable', 'string', 'max:50'],
            'gestite' => ['required', 'string', 'max:100'],
            'parite' => ['required', 'string', 'max:100'],
            'rang' => ['required', 'string', 'in:1,2,3,4,5,6,7,8'],
            'jusqu_a_3_mois' => ['nullable', 'string', 'max:100'],
            'quatrieme_mois' => ['nullable', 'string', 'max:100'],
            'cinquieme_mois' => ['nullable', 'string', 'max:100'],
            'sixieme_mois' => ['nullable', 'string', 'max:100'],
            'septime_mois' => ['nullable', 'string', 'max:100'],
            'huitieme_mois' => ['nullable', 'string', 'max:100'],
            'huitieme_mois_un_demi' => ['nullable', 'string', 'max:100'],
            'neuvieme_mois' => ['nullable', 'string', 'max:100'],
            'poids' => ['required', 'string', 'max:100'],
            'taille' => ['required', 'string', 'max:100'],
            'p_b' => ['nullable', 'string', 'max:100'],
            't_a' => ['required', 'string', 'max:100'],
            'muq' => ['required', 'string', 'max:100'],
            'examens_des_seins' => ['required', 'string', 'max:100'],
            'oedemes' => ['required', 'string', 'max:100'],
            'h_u' => ['required', 'string', 'max:100'],
            'b_d_c_f' => ['required', 'string', 'max:100'],
            'm_g_f' => ['required', 'string', 'max:100'],
            'IVA_IVL' => ['nullable', 'string', 'max:100'],
            'RPR_TPHA' => ['nullable', 'string', 'max:100'],
            'GS_RH' => ['nullable', 'string', 'max:100'],
            'TE' => ['nullable', 'string', 'max:100'],
            'TxHemoglobine' => ['nullable', 'string', 'max:100'],
            'ALB_Suc' => ['nullable', 'string', 'max:100'],
            'Glycemie' => ['nullable', 'string', 'max:100'],
            'Hep_b' => ['nullable', 'string', 'max:100'],
            'TPI_1' => ['nullable', 'string'],
            'TPI_2' => ['nullable', 'string'],
            'TPI_3' => ['nullable', 'string'],
            'TPI_4_et_plus' => ['nullable', 'string', 'max:100'],
            'TPI_sous_TDO' => ['nullable', 'string', 'max:100'],
            'VAT_date' => ['nullable', 'string', 'max:100'],
            'VAT_rang' => ['nullable', 'string', 'max:100'],
            'AM' => ['nullable', 'string', 'max:100'],
            'MSP' => ['nullable', 'string', 'max:100'],
            'AME' => ['nullable', 'string', 'max:100'],
            'ACA' => ['nullable', 'string', 'max:100'],
            'Counseling_PFPP' => ['nullable', 'string', 'max:100'],
            'Fer_Acide' => ['nullable', 'string', 'max:100'],
            'Milda' => ['nullable', 'string', 'max:100'],
            'PROPOSE' => ['nullable', 'string', 'max:100'],
            'ACCEPTE' => ['nullable', 'string', 'max:100'],
            'REALISE' => ['nullable', 'string', 'max:100'],
            'RETIRE' => ['string', 'max:100'],
            'MEDECIN' => ['nullable', 'string', 'max:100'],
            'SAGE_FEMME' => ['nullable', 'string', 'max:100'],
            'INFIRMIER' => ['nullable', 'string', 'max:100'],
            'ASSISTANT_INFIRMIER' => ['nullable', 'string', 'max:100'],
            'OBSERVATIONS' => ['required', 'date'],
        ], self::validationMessages(), self::validationAttributes());

        $professionnels = [
            'MEDECIN' => $data['MEDECIN'] ?? null,
            'SAGE_FEMME' => $data['SAGE_FEMME'] ?? null,
            'INFIRMIER' => $data['INFIRMIER'] ?? null,
            'ASSISTANT_INFIRMIER' => $data['ASSISTANT_INFIRMIER'] ?? null,
        ];
        $nombreDeProfessionnels = count(array_filter(
            $professionnels,
            static fn (?string $professionnel): bool => filled($professionnel),
        ));

        if ($nombreDeProfessionnels !== 1) {
            $message = $nombreDeProfessionnels === 0
                ? 'Sélectionnez un professionnel pour cette consultation.'
                : 'Sélectionnez un seul professionnel pour cette consultation.';

            return back()->withErrors(['MEDECIN' => $message])->withInput();
        }


        $periode_grossesse = [
            'jusqu_a_3_mois' => $data['jusqu_a_3_mois'] ?? null,
            'quatrieme_mois' => $data['quatrieme_mois'] ?? null,
            'cinquieme_mois' => $data['cinquieme_mois'] ?? null,
            'sixieme_mois' => $data['sixieme_mois'] ?? null,
            'septieme_mois' => $data['septieme_mois'] ?? null,
            'huitieme_mois' => $data['huitieme_mois'] ?? null,
            'huitieme_mois_un_demi' => $data['huitieme_mois_un_demi'] ?? null,
            'neuvieme_mois' => $data['neuvieme_mois'] ?? null,
        ];
        $nombreDeperiodes = count(array_filter(
            $periode_grossesse,
            static fn (?string $periode): bool => filled($periode),
        ));

        if ($nombreDeperiodes === 0) {
            $message = 'Sélectionnez une période de grossesse pour cette consultation.';

            return back()->withErrors(['PERIODE_GROSSESSE' => $message])->withInput();
        }
        $cpn = ConsultationPreNatale::findOrFail($id);
        $cpn->update($data);

        return redirect()->route('cpn.index')->with('success', 'Consultation prénatale mise à jour avec succès.');
    }

    // public function destroy(string $id)
    // {
    //     $cpn = ConsultationPreNatale::findOrFail($id);
    //     $cpn->delete();
    //     return redirect()->route('cpn.index')->with('success', 'Consultation prénatale supprimée avec succès.');
    // }

    /**
     * Retourne les messages de validation en français.
     *
     * @return array<string, string>
     */
    private static function validationMessages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'in' => 'La valeur sélectionnée pour :attribute est invalide.',
            'date' => 'Le champ :attribute doit être une date valide.',
        ];
    }

    /**
     * Retourne les libellés français des champs validés.
     *
     * @return array<string, string>
     */
    private static function validationAttributes(): array
    {
        return [
            'paf' => 'PAF',
            'facture_a_terme' => 'facture à terme',
            'pec_cas_sociaux' => 'PEC cas sociaux',
            'pec_personnel' => 'PEC personnel',
            'gestite' => 'gestité',
            'parite' => 'parité',
            'rang' => 'rang',
            'jusqu_a_3_mois' => "jusqu'à 3 mois(12SA)",
            'quatrieme_mois' => '4e mois (18SA)',
            'cinquieme_mois' => '5e mois (22SA)',
            'sixieme_mois' => '6e mois (28SA)',
            'septime_mois' => '7e mois (32SA)',
            'huitieme_mois' => '8e mois (36SA)',
            'huitieme_mois_un_demi' => '8e mois et demi (38SA)',
            'neuvieme_mois' => '9e mois (40SA)',
            'poids' => 'poids',
            'taille' => 'taille',
            'p_b' => 'périmètre brachial',
            't_a' => 'tension artérielle',
            'muq' => 'MUQ',
            'examens_des_seins' => 'examen des seins',
            'oedemes' => 'œdèmes',
            'h_u' => 'hauteur utérine',
            'b_d_c_f' => 'BDCF',
            'm_g_f' => 'MGF',
            'IVA_IVL' => 'IVA/IVL',
            'RPR_TPHA' => 'RPR/TPHA',
            'GS_RH' => 'groupe sanguin et rhésus',
            'TE' => 'TE',
            'TxHemoglobine' => "taux d'hémoglobine",
            'ALB_Suc' => 'albumine/sucre',
            'Glycemie' => 'glycémie',
            'Hep_b' => 'hépatite B',
            'TPI_1' => 'TPI 1',
            'TPI_2' => 'TPI 2',
            'TPI_3' => 'TPI 3',
            'TPI_4_et_plus' => 'TPI 4 et plus',
            'TPI_sous_TDO' => 'TPI sous TDO',
            'VAT_date' => 'date VAT',
            'VAT_rang' => 'rang VAT',
            'AM' => 'AM',
            'MSP' => 'MSP',
            'AME' => 'AME',
            'ACA' => 'ACA',
            'Counseling_PFPP' => 'counseling PFPP',
            'Fer_Acide' => 'fer/acide folique',
            'Milda' => 'Milda',
            'PROPOSE' => 'proposition',
            'ACCEPTE' => 'acceptation',
            'REALISE' => 'réalisation',
            'RETIRE' => 'retrait',
            'MEDECIN' => 'médecin',
            'SAGE_FEMME' => 'sage-femme',
            'INFIRMIER' => 'infirmier',
            'ASSISTANT_INFIRMIER' => 'assistant infirmier',
            'OBSERVATIONS' => 'observations',
        ];
    }
}
