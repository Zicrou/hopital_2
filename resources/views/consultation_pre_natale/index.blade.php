@extends("base")

@section("content")
    <span class="h1 text-center">Consultation Pré-Natale</span> <a href="{{ route("cpn.create") }}" class="h1 btn btn-primary">Ajouter</a>
  <div class="table-responsive table-container">
    <table class="table table-bordered table-striped table-hover table-sm align-middle text-nowrap mb-0 table-consultations">

        <thead class="sticky-top">

            <tr class="text-center table-secondary">
                <th colspan="4">Mode paiement</th>
                <th colspan="3">Antécédents</th>
                <th colspan="8">PÉRIODE DE LA GROSSESSE (Mois/SA)</th>
                <th colspan="4">CONSTANTES</th>
                <th colspan="7">EXAMENS CLINIQUES</th>
                <th colspan="7">EXAMENS PARACLINIQUES</th>
                <th colspan="5">TPI</th>
                <th colspan="2">VAT</th>
                <th colspan="4">CONSEILS AM/ANJE</th>
                <th colspan="3">Prévention / Traitement</th>
                <th colspan="4">Dépistage eTME</th>
                <th colspan="4">Qualification</th>
                <th colspan="2"></th>
            </tr>

            <tr class="text-center table-active">
                <!-- Conserve ici toutes tes colonnes exactes -->
                        <th>PAF</th>
                        <th>Facture à terme</th>
                        <th>PEC CAS SOCIAUX</th>
                        <th>PEC PERSONNEL</th>
                        <th>GESTITÉ</th>
                        <th>PARITÉ</th>
                        <th>RANG</th>
                        <th>Jusqu'à 3 mois 12SA</th>
                        <th>4 mois 18SA</th>
                        <th>5 mois 22SA</th>
                        <th>6 mois 28SA</th>
                        <th>7 mois 32SA</th>
                        <th>8 mois 36SA</th>
                        <th>8 mois (1/2) 38SA</th>
                        <th>9 mois 40SA</th>
                        <th>Poids</th>
                        <th>Taille</th>
                        <th>P.B(mm)</th>
                        <th>T.A</th>
                        <th>Muq</th>
                        <th>Examens des seins</th>
                        <th>Œdèmes</th>
                        <th>H.U</th>
                        <th>B.D.C.F</th>
                        <th>M.G.F</th>
                        <th>IVA/TV</th>
                        <th>PR/TPHA</th>
                        <th>GS/RH</th>
                        <th>TE</th>
                        <th>Tx Hémoglobine</th>
                        <th>ALB/Suc</th>
                        <th>Glycémie</th>
                        <th>Hep b</th>
                        <th>1</th>
                        <th>2</th>
                        <th>3</th>
                        <th>4 et +</th>
                        <th>sous TDO</th>
                        <th>Date</th>
                        <th>Rang</th>
                        <th>AM</th>
                        <th>MSP</th>
                        <th>AME</th>
                        <th>ACA</th>
                        <th>Counseling PFPP</th>
                        <th>Fer/Acide</th>
                        <th>Milda</th>
                        <th>PROPOSÉ</th>
                        <th>ACCEPTÉ</th>
                        <th>RÉALISÉ</th>
                        <th>RETIRÉ</th>
                        <th>MÉDECIN</th>
                        <th>SAGE-FEMME</th>
                        <th>INFIRMIER</th>
                        <th>ASSISTANT INFIRMIER</th>
                        <th>OBSERVATIONS</th>
                        <th class="sticky-action">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($cpns as $cpn)
            <tr class="text-center">
                <td>{{ $cpn->paf }}</td>
                <td>{{ $cpn->facture_a_terme }}</td>
                <td>{{ $cpn->pec_cas_sociaux }}</td>
                <td>{{ $cpn->pec_personnel }}</td>
                <td>{{ $cpn->gestite }}</td>
                <td>{{ $cpn->parite }}</td>
                <td>{{ $cpn->rang }}</td>
                <td>{{ $cpn->jusqu_a_3_mois }}</td>
                <td>{{ $cpn->quatrieme_mois }}</td>
                <td>{{ $cpn->cinquieme_mois }}</td>
                <td>{{ $cpn->sixieme_mois }}</td>
                <td>{{ $cpn->septieme_mois }}</td>
                <td>{{ $cpn->huitieme_mois }}</td>
                <td>{{ $cpn->huitieme_mois_un_demi }}</td>
                <td>{{ $cpn->neuvieme_mois }}</td>
                <td>{{ $cpn->poids }}</td>
                <td>{{ $cpn->taille }}</td>
                <td>{{ $cpn->pb }}</td>
                <td>{{ $cpn->ta }}</td>
                <td>{{ $cpn->muq }}</td>
                <td>{{ $cpn->examens_des_seins }}</td>
                <td>{{ $cpn->oedemes }}</td>
                <td>{{ $cpn->hu }}</td>
                <td>{{ $cpn->bdcf }}</td>
                <td>{{ $cpn->mgf }}</td>
                <td>{{ $cpn->IVA_IVL }}</td>
                <td>{{ $cpn->RPR_TPHA }}</td>
                <td>{{ $cpn->GS_RH }}</td>
                <td>{{ $cpn->TE }}</td>
                <td>{{ $cpn->TxHemoglobine }}</td>
                <td>{{ $cpn->ALB_Suc }}</td>
                <td>{{ $cpn->Glycemie }}</td>
                <td>{{ $cpn->Hep_b }}</td>
                <td>{{ $cpn->TPI_1 }}</td>
                <td>{{ $cpn->TPI_2 }}</td>
                <td>{{ $cpn->TPI_3 }}</td>
                <td>{{ $cpn->TPI_4_et_plus }}</td>
                <td>{{ $cpn->TPI_sous_TDO }}</td>
                <td>{{ $cpn->VAT_date }}</td>
                <td>{{ $cpn->VAT_rang }}</td>
                <td>{{ $cpn->AM }}</td>
                <td>{{ $cpn->MSP }}</td>
                <td>{{ $cpn->AME }}</td>
                <td>{{ $cpn->ACA }}</td>
                <td>{{ $cpn->Counseling_PFPP }}</td>
                <td>{{ $cpn->Fer_Acide }}</td>
                <td>{{ $cpn->Milda }}</td>
                <td>{{ $cpn->PROPOSE }}</td>
                <td>{{ $cpn->ACCEPTE }}</td>
                <td>{{ $cpn->REALISE }}</td>
                <td>{{ $cpn->RETIRE }}</td>
                <td>{{ $cpn->MEDECIN }}</td>
                <td>{{ $cpn->SAGE_FEMME }}</td>
                <td>{{ $cpn->INFIRMIER }}</td>
                <td>{{ $cpn->ASSISTANT_INFIRMIER }}</td>
                <td>{{ $cpn->OBSERVATIONS->format('d-m-Y') }}</td>


                <td class="sticky-action bg-white">
                    <a href="{{ route('cpn.edit', $cpn->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
