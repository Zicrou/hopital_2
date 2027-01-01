@extends("base")

@section("content")
@php
    $rang = [
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
        '5' => '5',
        '6' => '6',
        '7' => '7',
        '8' => '8',
    ];
@endphp
    <h1 class="text-center">{{ $cpn->exists? "Modifier une consultation prénatale" : "Ajouter une consultation prénatale" }}</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route($cpn->exists ? "cpn.update" : "cpn.store",  ['id' => $cpn->id]) }}" method="POST">
                @csrf
                @method($cpn->exists ? 'put' : 'post')
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>Mode de paiement</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-4">
                            @include('shared.input', ['class' => 'col', 'label' => 'PAF', 'name' => 'paf', 'value' => $cpn->paf])
                        </div>
                        <div class="mb-3 col-4">
                            @include('shared.input', ['class' => 'col', 'label' => 'Facture à terme', 'name' => 'facture_a_terme', 'value' => $cpn->facture_a_terme])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-4">
                            @include('shared.input', ['class' => 'col', 'label' => 'PEC CAS SOCAUX', 'name' => 'pec_cas_sociaux', 'value' => $cpn->pec_cas_sociaux])
                        </div>
                        <div class="mb-3 col-4">
                            @include('shared.input', ['class' => 'col', 'label' => 'PEC PERSONNEL', 'name' => 'pec_personnel', 'value' => $cpn->pec_personnel])
                        </div>
                    </div>
                </div>

                <!-- Antécédents -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>Antécédents</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'GESTITE', 'name' => 'gestite', 'value' => $cpn->gestite, 'required' => true])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Parité', 'name' => 'parite', 'value' => $cpn->parite, 'required' => true])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6 rang-field">
                            <select name="rang" id="rang" class="form-select rang-select">
                                <option class="" value="">Sélectionner le rang</option>
                                @foreach($rang as $key => $value)
                                    <option class="" value="{{ $key }}" {{ $cpn->rang == $key ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Période de la grossesse -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>PÉRIODE DE LA GROSSESSE (Mois/SA)</u></h3>
                    <div class="row d-flex flex-row justify-content-center align-items-center">
                        <div class="mb-3 col-4">
                            <label for="jusqu_a_3_mois">Jusqu'à 3 mois (12 SA)</label>

                            <input class="form-control @error('jusqu_a_3_mois') is-invalid @enderror"
                                type="text"
                                id="jusqu_a_3_mois"
                                name="jusqu_a_3_mois"
                                value="{{ old('jusqu_a_3_mois', isset($cpn) && $cpn->jusqu_a_3_mois ? $cpn->jusqu_a_3_mois : '') }}">

                            @error('jusqu_a_3_mois')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-4">
                            <label for="quatrieme_mois">4ème mois 18SA</label>
                            <input class="form-control @error('quatrieme_mois') is-invalid @enderror" type="text" id="quatrieme_mois" name="quatrieme_mois"
                                value="{{ old('quatrieme_mois', isset($cpn) && $cpn->quatrieme_mois ? $cpn->quatrieme_mois : '') }}"  >
                            @error('quatrieme_mois')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row d-flex flex-row justify-content-center align-items-center">
                        <div class="mb-3 col-4">
                            <label for="cinquieme_mois">5ème mois (22 SA)</label>

                            <input
                                class="form-control @error('cinquieme_mois') is-invalid @enderror"
                                type="text"
                                id="cinquieme_mois"
                                name="cinquieme_mois"
                                value="{{ old('cinquieme_mois', isset($cpn) && $cpn->cinquieme_mois ? $cpn->cinquieme_mois : '') }}">

                            @error('cinquieme_mois')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-4">
                            <label for="sixieme_mois">6ème mois (28SA)</label>
                            <input class="form-control @error('sixieme_mois') is-invalid @enderror" type="text" id="sixieme_mois" name="sixieme_mois"
                                value="{{ old('sixieme_mois', isset($cpn) && $cpn->sixieme_mois ? $cpn->sixieme_mois : '') }}" >
                            @error('sixieme_mois')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row d-flex flex-row justify-content-center align-items-center">
                        <div class="mb-3 col-4">
                            <label for="septime_mois">7ème mois (32SA)</label>

                            <input
                                class="form-control @error('septime_mois') is-invalid @enderror"
                                type="text"
                                id="septime_mois"
                                name="septime_mois"
                                value="{{ old('septime_mois', isset($cpn) && $cpn->septime_mois ? $cpn->septime_mois : '') }}">

                            @error('septime_mois')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-4">
                            <label for="huitieme_mois">8ème mois (36SA)</label>
                            <input class="form-control @error('huitieme_mois') is-invalid @enderror" type="text" id="huitieme_mois" name="huitieme_mois"
                                value="{{ old('huitieme_mois', isset($cpn) && $cpn->huitieme_mois ? $cpn->huitieme_mois : '') }}" >
                            @error('huitieme_mois')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row d-flex flex-row justify-content-center align-items-center">
                        <div class="mb-3 col-4">
                            <label for="huitieme_mois_un_demi">8ème mois 1/2(38SA)</label>

                            <input
                                class="form-control @error('huitieme_mois_un_demi') is-invalid @enderror"
                                type="text"
                                id="huitieme_mois_un_demi"
                                name="huitieme_mois_un_demi"
                                value="{{ old('huitieme_mois_un_demi', isset($cpn) && $cpn->huitieme_mois_un_demi ? $cpn->huitieme_mois_un_demi : '') }}">

                            @error('huitieme_mois_un_demi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> <!-- $cpn->huitieme_mois_un_demi -->

                        <div class="mb-3 col-4">
                            <label for="neuvieme_mois">9ème mois (40SA)</label>
                            <input class="form-control @error('neuvieme_mois') is-invalid @enderror" type="text" id="neuvieme_mois" name="neuvieme_mois"
                                value="{{ old('neuvieme_mois', isset($cpn) && $cpn->neuvieme_mois ? $cpn->neuvieme_mois : '') }}" >
                            @error('neuvieme_mois')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                 <!-- Constantes -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>Constantes</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Poids(kg)', 'name' => 'poids', 'value' => $cpn->poids, 'required' => true])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Taille(cm)', 'name' => 'taille', 'value' => $cpn->taille, 'required' => true])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'P B(mm)', 'name' => 'p_b', 'value' => $cpn->p_b])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'T A', 'name' => 't_a', 'value' => $cpn->t_a, 'required' => true])
                        </div>
                </div>

                 <!-- Examens Cliniques -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>Examens Cliniques</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Muq', 'name' => 'muq', 'value' => $cpn->muq, 'required' => true])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Examens des seins', 'name' => 'examens_des_seins', 'value' => $cpn->examens_des_seins, 'required' => true])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Oedémes', 'name' => 'oedemes', 'value' => $cpn->oedemes, 'required' => true])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'H U', 'name' => 'h_u', 'value' => $cpn->h_u, 'required' => true])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'B D C F', 'name' => 'b_d_c_f', 'value' => $cpn->b_d_c_f, 'required' => true])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'MGf OUI/NON (préciser le type si OUI)', 'name' => 'm_g_f', 'value' => $cpn->m_g_f, 'required' => true])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'IVA/IVL', 'name' => 'IVA_IVL', 'value' => $cpn->IVA_IVL, 'required' => true])
                        </div>
                    </div>
                </div>

                 <!-- Examens ParaCliniques -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>Examens Paracliniques</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'RPR/TPHA', 'name' => 'RPR_TPHA', 'value' => $cpn->RPR_TPHA])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'GS/RH', 'name' => 'GS_RH', 'value' => $cpn->GS_RH])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'TE', 'name' => 'TE', 'value' => $cpn->TE])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'TxHemoglobine', 'name' => 'TxHemoglobine', 'value' => $cpn->TxHemoglobine])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'ALB/Suc', 'name' => 'ALB_Suc', 'value' => $cpn->ALB_Suc])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Glycémie', 'name' => 'Glycemie', 'value' => $cpn->Glycemie])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Hep b', 'name' => 'Hep_b', 'value' => $cpn->Hep_b])
                        </div>
                    </div>
                </div>

                <!-- TPI -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>TPI</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => '1', 'name' => 'TPI_1', 'value' => $cpn->TPI_1])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => '2', 'name' => 'TPI_2', 'value' => $cpn->TPI_2])
                            {{-- @include('shared.input', ['class' => 'col', 'label' => '2', 'name' => 'TPI_2', 'value' => $cpn->TPI_2]) --}}
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => '3', 'name' => 'TPI_3', 'value' => $cpn->TPI_3])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => '4 et +', 'name' => 'TPI_4_et_plus', 'value' => $cpn->TPI_4_et_plus])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Sous TDO', 'name' => 'TPI_sous_TDO', 'value' => $cpn->TPI_sous_TDO])
                        </div>
                    </div>
                </div>

                <!-- VAT -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>VAT</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Date', 'name' => 'VAT_date', 'value' => $cpn->VAT_date])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Rang', 'name' => 'VAT_rang', 'value' => $cpn->VAT_rang])
                        </div>
                    </div>
                </div>

                <!-- CONSEILS AM/ANJE -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>CONSEILS AM/ANJE</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'AM', 'name' => 'AM', 'value' => $cpn->AM])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'MSP', 'name' => 'MSP', 'value' => $cpn->MSP])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'AME', 'name' => 'AME', 'value' => $cpn->AME])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'ACA', 'name' => 'ACA', 'value' => $cpn->ACA])
                        </div>
                    </div>
                </div>

                <!-- Prévention / Traitements -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>PRÉVENTION / TRAITEMENTS</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Counseling PFPP', 'name' => 'Counseling_PFPP', 'value' => $cpn->Counseling_PFPP])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Fer/Acide', 'name' => 'Fer_Acide', 'value' => $cpn->Fer_Acide])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'Milda', 'name' => 'Milda', 'value' => $cpn->Milda])
                        </div>
                    </div>
                </div>

                <!-- Dépistage eTME -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>DÉPISTAGE eTME</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'PROPOSÉ', 'name' => 'PROPOSE', 'value' => $cpn->PROPOSE])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'ACCEPTÉ', 'name' => 'ACCEPTE', 'value' => $cpn->ACCEPTE])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'REALISÉ', 'name' => 'REALISE', 'value' => $cpn->REALISE])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'RETIRÉ', 'name' => 'RETIRE', 'value' => $cpn->RETIRE])
                        </div>
                    </div>
                </div>

                <!-- Qualification -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>QUALIFICATION / PROFESIONNEL</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'MEDECIN', 'name' => 'MEDECIN', 'value' => $cpn->MEDECIN])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'SAGE-FEMME', 'name' => 'SAGE_FEMME', 'value' => $cpn->SAGE_FEMME])
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'INFIRMIER', 'name' => 'INFIRMIER', 'value' => $cpn->INFIRMIER])
                        </div>
                        <div class="mb-3 col-6">
                            @include('shared.input', ['class' => 'col', 'label' => 'ASSISTANT_INFIRMIER', 'name' => 'ASSISTANT_INFIRMIER', 'value' => $cpn->ASSISTANT_INFIRMIER])
                        </div>
                    </div>

                </div>

                <!-- OBSERVATIONS -->
                <div class="border m-3 p-3">
                    <h3 class="form-label text-center mb-3"><u>OBSERVATIONS</u></h3>
                    <div class="row d-flex justify-content-center align-items-center">
                        <div class="mb-3">
                            <label for="OBSERVATIONS" class="form-label">Observations (Date)</label>
                            <input
                                type="text"
                                id="OBSERVATIONS"
                                name="OBSERVATIONS"
                                class="form-control datepicker @error('OBSERVATIONS') is-invalid @enderror"
                                placeholder="jj-mm-aaaa"
                                value="{{ old('OBSERVATIONS', isset($cpn) && $cpn->OBSERVATIONS ? \Carbon\Carbon::parse($cpn->OBSERVATIONS)->format('Y-m-d') : '') }}"
                                required>
                            @error('OBSERVATIONS')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                    </div>

                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
