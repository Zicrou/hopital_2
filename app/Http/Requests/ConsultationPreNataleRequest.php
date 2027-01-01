<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ConsultationPreNataleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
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
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validateExactlyOne(
                $validator,
                ['MEDECIN', 'SAGE_FEMME', 'INFIRMIER', 'ASSISTANT_INFIRMIER'],
                'MEDECIN',
                'Sélectionnez un professionnel pour cette consultation.',
                'Sélectionnez un seul professionnel pour cette consultation.',
            );

            // $this->validateExactlyOne(
            //     $validator,
            //     ['PROPOSE', 'ACCEPTE', 'REALISE', 'RETIRE'],
            //     'PROPOSE',
            //     'Sélectionnez un statut pour cette consultation.',
            //     'Sélectionnez un seul statut pour cette consultation.',
            // );

            $this->validateAtLeastOne(
                $validator,
                [
                    'jusqu_a_3_mois',
                    'quatrieme_mois',
                    'cinquieme_mois',
                    'sixieme_mois',
                    'septime_mois',
                    'huitieme_mois',
                    'huitieme_mois_un_demi',
                    'neuvieme_mois',
                ],
                'PERIODE_GROSSESSE',
                'Sélectionnez une période de grossesse pour cette consultation.',
            );
        });
    }

    public function messages(): array
    {
        return $this->validateMessages();
    }

    /**
     * @return array<string, string>
     */
    public function validateMessages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
            'in' => 'La valeur sélectionnée pour :attribute est invalide.',
            'date' => 'Le champ :attribute doit être une date valide.',
        ];
    }

    public function attributes(): array
    {
        return $this->validationAttributes();
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'paf' => 'PAF',
            'facture_a_terme' => 'facture à terme',
            'pec_cas_sociaux' => 'PEC cas sociaux',
            'pec_personnel' => 'PEC personnel',
            'gestite' => 'gestité',
            'parite' => 'parité',
            'rang' => 'rang',
            'jusqu_a_3_mois' => "jusqu'à 3 mois (12 SA)",
            'quatrieme_mois' => '4e mois (18 SA)',
            'cinquieme_mois' => '5e mois (22 SA)',
            'sixieme_mois' => '6e mois (28 SA)',
            'septime_mois' => '7e mois (32 SA)',
            'huitieme_mois' => '8e mois (36 SA)',
            'huitieme_mois_un_demi' => '8e mois et demi (38 SA)',
            'neuvieme_mois' => '9e mois (40 SA)',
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

    /**
     * @param  array<int, string>  $fields
     */
    private function validateExactlyOne(
        Validator $validator,
        array $fields,
        string $errorField,
        string $emptyMessage,
        string $multipleMessage,
    ): void {
        $selectedCount = count(array_filter(
            $fields,
            fn (string $field): bool => filled($this->input($field)),
        ));

        if ($selectedCount === 0) {
            $validator->errors()->add($errorField, $emptyMessage);
        } elseif ($selectedCount > 1) {
            $validator->errors()->add($errorField, $multipleMessage);
        }
    }

    /**
     * @param  array<int, string>  $fields
     */
    private function validateAtLeastOne(
        Validator $validator,
        array $fields,
        string $errorField,
        string $message,
    ): void {
        $selectedCount = count(array_filter(
            $fields,
            fn (string $field): bool => filled($this->input($field)),
        ));

        if ($selectedCount === 0) {
            $validator->errors()->add($errorField, $message);
        }
    }
}
