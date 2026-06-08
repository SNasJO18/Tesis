<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Ficha del Paciente' }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .patient-info {
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 5px;
            background-color: #f8f9fa;
        }
        .avoid-break {
            page-break-inside: avoid;
        }
        @page {
            margin: 1cm;
        }
    </style>
</head>
<body>
    <!-- ENCABEZADO -->
    <table style="width: 100%; border: 1px solid rgb(255, 255, 255);">
        <tbody>
            <tr>
                <td style="width: 20%; text-align: left; vertical-align: middle;">
                    <img src="{{ asset('storage/unerg-logo.png') }}" alt="Logo" style="width: 130px; height: auto;">
                </td>
                <td style="width: 60%; text-align: center; vertical-align: middle;">
                    <p style="margin: 0; font-weight: bold;">{{ $university }}</p>
                    <p style="margin: 0; font-weight: bold;">{{ $area }}</p>
                    <p style="margin: 0; font-weight: bold;">{{ $department }}</p>
                </td>
                <td style="width: 20%; text-align: right; vertical-align: middle;">
                    <img src="{{ asset('storage/odontologia-logo.png') }}" alt="Logo" style="width: 100px; height: auto;">
                </td>
            </tr>
        </tbody>
    </table>
    
    <p style="text-align: center; margin: 0; font-weight: bold;">{{ $title }}</p>
    <div style="text-align: right;">
        <p>Fecha: {{ $patient->created_at->format('d/m/Y') }}</p>
        <p>N° Historia: {{ $patient->medical_history }}</p>
    </div>

    <!-- DATOS PERSONALES -->
    <table class="patient-info avoid-break" style="width: 100%;">
        <tr>
            <td style="text-align: left;">
                <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                    DATOS PERSONALES
                </p>
                          <!-- Subtítulo y cuadro de texto PEGADOS -->
                <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                                    <p style="margin-top: 0; margin-bottom: 0; "><strong>Nombres y apellidos:</strong> {{ $patient->first_name }} {{ $patient->last_name }}  <strong>C.I.:</strong> {{ $patient->dni }}  <strong>Edad:</strong> {{ $patient->age }}</p>
                <p style="margin-top: 0; margin-bottom: 0; "><strong>Sexo:</strong> {{ $patient->gender == 'male' ? 'Masculino' : 'Femenino' }}  <strong>Lugar de Nacimiento:</strong> {{ $patient->place_of_birth }}  <strong>Fecha de Nacimiento:</strong> {{ $patient->birthdate->format('d/m/Y') }}</p>
                <p style="margin-top: 0; margin-bottom: 0; "><strong>Teléfono:</strong> {{ $patient->phone }} <strong>Ocupación:</strong> {{ $patient->job }}  <strong>Correo Electrónico:</strong> {{ $patient->email }}</p>
                </div>
                
            </td>
        </tr>
    </table>

    <!-- DATOS CLÍNICOS -->
    <table class="patient-info avoid-break" style="width: 100%; table-layout: fixed;">
        <tr>
            <td style="padding: 0;">
                <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                    DATOS CLÍNICOS
                </p>
                <div style="margin: 0; padding: 0;">
                    <p style="font-weight: bold;  padding: 0; line-height: 1; margin-top: 0">Motivo de la Consulta:</p>
                    <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                        {{ $clinicalData->reason_visit }}
                    </div>
                    <p style="font-weight: bold; padding: 0; line-height: 1;">Enfermedad Actual:</p>
                    <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                        {{ $clinicalData->history_present }}
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- HISTORIA FAMILIAR -->
    <table class="patient-info avoid-break" style="width: 100%;">
        <tr>
            <td style="padding: 0;">
                <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                    HISTORIA FAMILIAR
                </p>
                <div style="margin: 0; padding: 5px; line-height: 1.6;">
                    @php
                        function formatCheckbox($value) {
                            $redX = '<span style="color: red; font-weight: bold; font-size: 1.1em;">X</span>';
                            $blackX = '<span style="font-weight: bold; font-size: 1.1em;">X</span>';
                            
                            if(!isset($value)) return 'No registrado';
                            
                            return $value 
                                ? 'Si ('.$redX.') No ( )' 
                                : 'Si ( ) No ('.$blackX.')';
                        }
                    @endphp
                    
                    @if($familyHistory)
                        <p style="margin: 2px 0;">Cardiovascular: {!! formatCheckbox($familyHistory->family_cardiovascular) !!}</p>
                        <p style="margin: 2px 0;">Hematológico: {!! formatCheckbox($familyHistory->family_hematologic) !!}</p>
                        <p style="margin: 2px 0;">Endocrino: {!! formatCheckbox($familyHistory->family_endocriner) !!}</p>
                        <p style="margin: 2px 0;">Tuberculosis: {!! formatCheckbox($familyHistory->family_tuberculosis) !!}</p>
                        <p style="margin: 2px 0;">Venéreas: {!! formatCheckbox($familyHistory->family_venereal) !!}</p>
                        <p style="margin: 2px 0;">Alergias: {!! formatCheckbox($familyHistory->family_allergies) !!}</p>
                        <p style="margin: 2px 0;">Cáncer: {!! formatCheckbox($familyHistory->family_cancer) !!}</p>
                        <p style="margin: 2px 0;">Otros: {!! formatCheckbox($familyHistory->family_other) !!}</p>
                    @else
                        <p>No hay historia familiar registrada</p>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- SALTO DE PÁGINA -->
    <div style="page-break-after: always;"></div>

    <!-- ANTECEDENTES PERSONALES I -->
    <table class="patient-info avoid-break" style="width: 100%;">
        <tr>
            <td style="padding: 0;">
                <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                    ANTECEDENTES PERSONALES (1/5)
                </p>
                <div style="margin: 0; padding: 5px; line-height: 1.6;">
                    @if($personalHistoryI)
                        <p style="margin: 2px 0;">1. ¿Se siente nervioso al tener al odontólogo?: {!! formatCheckbox($personalHistoryI->nervous) !!}</p>
                        <p style="margin: 2px 0;">2. ¿Tiene actualmente dolor o molestias en la boca?: {!! formatCheckbox($personalHistoryI->oral_pain) !!}</p>
                        <p style="margin: 2px 0;">3. ¿Ha tenido recientemente dolor en su dentadura?: {!! formatCheckbox($personalHistoryI->tooth_pain) !!}</p>
                        <p style="margin: 2px 0;">4. ¿Tiene usted algunos dientes sensibles?: {!! formatCheckbox($personalHistoryI->tooth_sensitivity) !!}</p>
                        <p style="margin: 2px 0;">5. ¿Le sangran a usted las encías?: {!! formatCheckbox($personalHistoryI->bleeding_gums) !!}</p>
                        <p style="margin: 2px 0;">6. ¿Ha llevado aparato ortopédico u ortodóncico en boca?: {!! formatCheckbox($personalHistoryI->orthopedic_or_orthodontic) !!}</p>
                        <p style="margin: 2px 0;">7. ¿Ha tenido alguna ulceración o inflamación en boca o mandíbula?: {!! formatCheckbox($personalHistoryI->inflammation_or_ulcer) !!}</p>
                        <p style="margin: 2px 0;">8. ¿Le han realizado algún tratamiento quirúrgico o RX en la boca o mandíbula?: {!! formatCheckbox($personalHistoryI->surgical_treatment_or_rx) !!}</p>
                        <p style="margin: 2px 0;">9. ¿Tiene usted dificultad para masticar alimentos?: {!! formatCheckbox($personalHistoryI->difficulty_chewing) !!}</p>
                        <p style="margin: 2px 0;">10. ¿Se le hace difícil abrir la boca tanto como le gustaría?: {!! formatCheckbox($personalHistoryI->difficulty_opening_mouth) !!}</p>
                        <p style="margin: 2px 0;">11. ¿Le suena la mandíbula cuando mastica?: {!! formatCheckbox($personalHistoryI->jaw_clicking) !!}</p>
                        <p style="margin: 2px 0;">12. ¿Tiene usted problemas con los senos de la cabeza o de la cara (Sinusitis)?: {!! formatCheckbox($personalHistoryI->sinusitis) !!}</p>
                    @else
                        <p style="margin: 2px 0;">No se han registrado antecedentes personales</p>
                    @endif
                </div>
            </td>
        </tr>
    </table>


    <!-- ANTECEDENTES PERSONALES II -->
    <table class="patient-info avoid-break" style="width: 100%;">
        <tr>
            <td style="padding: 0;">
                <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                    ANTECEDENTES PERSONALES (2/5)
                </p>
                <div style="margin: 0; padding: 5px; line-height: 1.6;">
                    @if($personalHistoryII)
                        <!-- Estado de Salud General -->
                        <p style="margin: 2px 0;">13. ¿Sufre de hemorragias nasales?: {!! formatCheckbox($personalHistoryII->nosebleeds) !!}</p>
                        <p style="margin: 2px 0;">14. ¿Ha tenido usted alguna herida grave?: {!! formatCheckbox($personalHistoryII->severe_wounds) !!}</p>
                        <p style="margin: 2px 0;">15. ¿Sangra usted por un largo periodo cuando se corta?: {!! formatCheckbox($personalHistoryII->bleeding_long_time) !!}</p>
                        <p style="margin: 2px 0;">16. ¿Le ha tratado algún medico en los últimos dos años?: {!! formatCheckbox($personalHistoryII->last_two_years) !!}</p>
                        <p style="margin: 2px 0;">17. ¿Ha estado hospitalizado alguna vez?: {!! formatCheckbox($personalHistoryII->hospitalized) !!}</p>
                        <p style="margin: 2px 0;">18. ¿Está actualmente bajo tratamiento médico?: {!! formatCheckbox($personalHistoryII->under_medical_treatment) !!}</p>

                        <!-- Medicamentos -->
                        <p style="margin: 2px 0;">19. ¿Está tomando Antibióticos?: {!! formatCheckbox($personalHistoryII->antibiotics) !!}</p>
                        <p style="margin: 2px 0;">20. ¿Está tomando Anticoagulantes?: {!! formatCheckbox($personalHistoryII->anticoagulants) !!}</p>
                        <p style="margin: 2px 0;">21. ¿Está tomando Antidepresivos?: {!! formatCheckbox($personalHistoryII->antidepressants) !!}</p>
                        <p style="margin: 2px 0;">22. ¿Está tomando Esteroides (Cortisona)?: {!! formatCheckbox($personalHistoryII->steroids) !!}</p>
                        <p style="margin: 2px 0;">23. ¿Está tomando Aspirina?: {!! formatCheckbox($personalHistoryII->aspirin) !!}</p>
                        <p style="margin: 2px 0;">24. ¿Está tomando Dilantin u otro anticonvulsivo?: {!! formatCheckbox($personalHistoryII->anticonvulsant) !!}</p>
                        <p style="margin: 2px 0;">25. ¿Está tomando Antiglicemiante (Dabinese, Euglucon)?: {!! formatCheckbox($personalHistoryII->antiglycemic) !!}</p>
                        <p style="margin: 2px 0;">26. ¿Está tomando Bifosfonatos?: {!! formatCheckbox($personalHistoryII->bisphosphonates) !!}</p>
                        <p style="margin: 2px 0;">27. ¿Está tomando Otros medicamentos?: {!! formatCheckbox($personalHistoryII->others_medications) !!}</p>
                    @else
                        <p style="margin: 2px 0;">No se han registrado antecedentes personales (Parte 2)</p>
                    @endif
                </div>
            </td>
        </tr>
    </table>
   <!-- SALTO DE PÁGINA -->
    <div style="page-break-after: always;"></div>

    <!-- ANTECEDENTES PERSONALES III -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                ANTECEDENTES PERSONALES (3/5)
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($personalHistoryIII)
                    <!-- Alergias -->
                    <p style="margin: 2px 0;">28. ¿Es alérgico a anestésicos locales?: {!! formatCheckbox($personalHistoryIII->anesthetics_allergy) !!}</p>
                    <p style="margin: 2px 0;">29. ¿Es alérgico a penicilina u otro antibiótico?: {!! formatCheckbox($personalHistoryIII->penicillin_allergy) !!}</p>
                    <p style="margin: 2px 0;">30. ¿Es alérgico a sulfamidas?: {!! formatCheckbox($personalHistoryIII->sulfonamides_allergy) !!}</p>
                    <p style="margin: 2px 0;">31. ¿Es alérgico a barbitúricos sedantes o pastillas para dormir?: {!! formatCheckbox($personalHistoryIII->sedatives_allergy) !!}</p>
                    <p style="margin: 2px 0;">32. ¿Es alérgico a aspirina?: {!! formatCheckbox($personalHistoryIII->aspirin_allergy) !!}</p>
                    <p style="margin: 2px 0;">33. ¿Es alérgico a otros medicamentos?: {!! formatCheckbox($personalHistoryIII->others_allergy) !!}</p>
                    
                    <!-- Hemorragia -->
                    <p style="margin: 2px 0;">34. ¿Ha experimentado hemorragia excesiva?: {!! formatCheckbox($personalHistoryIII->excessive_bleeding) !!}</p>
                    
                    <!-- Condiciones médicas -->
                    <p style="margin: 2px 0;">35. ¿Tiene o ha tenido insuficiencia cardiaca?: {!! formatCheckbox($personalHistoryIII->heart_failure) !!}</p>
                    <p style="margin: 2px 0;">36. ¿Tiene o ha tenido tuberculosis?: {!! formatCheckbox($personalHistoryIII->tuberculosis) !!}</p>
                    <p style="margin: 2px 0;">37. ¿Tiene o ha tenido ataque al corazón?: {!! formatCheckbox($personalHistoryIII->heart_attack) !!}</p>
                    <p style="margin: 2px 0;">38. ¿Tiene o ha tenido asma?: {!! formatCheckbox($personalHistoryIII->asthma) !!}</p>
                    <p style="margin: 2px 0;">39. ¿Tiene o ha tenido COVID-19?: {!! formatCheckbox($personalHistoryIII->covid_19) !!}</p>
                    <p style="margin: 2px 0;">40. ¿Tiene o ha tenido hipertensión arterial?: {!! formatCheckbox($personalHistoryIII->high_blood_pressure) !!}</p>
                    <p style="margin: 2px 0;">41. ¿Tiene o ha tenido artritis?: {!! formatCheckbox($personalHistoryIII->arthritis) !!}</p>
                    <p style="margin: 2px 0;">42. ¿Tiene o ha tenido enfermedades venéreas?: {!! formatCheckbox($personalHistoryIII->venereal_diseases) !!}</p>
                    <p style="margin: 2px 0;">43. ¿Tiene o ha tenido diabetes?: {!! formatCheckbox($personalHistoryIII->diabetes) !!}</p>
                    <p style="margin: 2px 0;">44. ¿Tiene o ha tenido enfermedades de las válvulas cardiacas?: {!! formatCheckbox($personalHistoryIII->heart_valves) !!}</p>
                    <p style="margin: 2px 0;">45. ¿Tiene o ha tenido enfermedades de la tiroides?: {!! formatCheckbox($personalHistoryIII->thyroid_diseases) !!}</p>
                    <p style="margin: 2px 0;">46. ¿Tiene marcapasos?: {!! formatCheckbox($personalHistoryIII->pacemaker) !!}</p>
                    <p style="margin: 2px 0;">47. ¿Tiene o ha tenido cáncer?: {!! formatCheckbox($personalHistoryIII->cancer) !!}</p>
                    <p style="margin: 2px 0;">48. ¿Tiene o ha tenido fiebre reumática?: {!! formatCheckbox($personalHistoryIII->rheumatic_fever) !!}</p>
                    <p style="margin: 2px 0;">49. ¿Tiene o ha tenido enfermedades de las glándulas suprarrenales?: {!! formatCheckbox($personalHistoryIII->adrenal_diseases) !!}</p>
                    <p style="margin: 2px 0;">50. ¿Tiene o ha tenido soplo cardíaco?: {!! formatCheckbox($personalHistoryIII->heart_murmur) !!}</p>
                    <p style="margin: 2px 0;">51. ¿Ha recibido radioterapia?: {!! formatCheckbox($personalHistoryIII->radiotherapy) !!}</p>
                    <p style="margin: 2px 0;">52. ¿Tiene o ha tenido anemia?: {!! formatCheckbox($personalHistoryIII->anemia) !!}</p>
                    <p style="margin: 2px 0;">53. ¿Tiene o ha tenido SIDA?: {!! formatCheckbox($personalHistoryIII->aids) !!}</p>
                    <p style="margin: 2px 0;">54. ¿Tiene o ha tenido hepatitis, ictericia o enfermedad del hígado?: {!! formatCheckbox($personalHistoryIII->hepatitis) !!}</p>
                    <p style="margin: 2px 0;">55. ¿Ha recibido quimioterapia?: {!! formatCheckbox($personalHistoryIII->chemotherapy) !!}</p>
                @else
                    <p style="margin: 2px 0;">No se han registrado antecedentes personales (Parte 3)</p>
                @endif
            </div>
        </td>
    </tr>
</table>

   <!-- SALTO DE PÁGINA -->
    <div style="page-break-after: always;"></div>

    <!-- ANTECEDENTES PERSONALES IV -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                ANTECEDENTES PERSONALES (4/5)
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($personalHistoryIV)
                    <!-- Salud general -->
                    <p style="margin: 2px 0;">56. ¿Le han realizado alguna transfusión sanguínea?: {!! formatCheckbox($personalHistoryIV->blood_transfusion) !!}</p>
                    <p style="margin: 2px 0;">57. ¿Ha sufrido urticaria o de alguna erupción en la piel?: {!! formatCheckbox($personalHistoryIV->hives) !!}</p>
                    <p style="margin: 2px 0;">58. ¿Se le producen hematomas o magulladuras con facilidad?: {!! formatCheckbox($personalHistoryIV->bruises) !!}</p>
                    <p style="margin: 2px 0;">59. ¿Le han dado a usted ataques o convulsiones alguna vez?: {!! formatCheckbox($personalHistoryIV->seizures) !!}</p>
                    <p style="margin: 2px 0;">60. ¿Orina más de seis veces al día?: {!! formatCheckbox($personalHistoryIV->urinating_six_times_a_day) !!}</p>
                    <p style="margin: 2px 0;">61. ¿Está siempre usted sediento?: {!! formatCheckbox($personalHistoryIV->thirsty) !!}</p>
                    
                    <!-- Cardiovascular -->
                    <p style="margin: 2px 0;">62. ¿Ha sentido dolor en el pecho o le ha faltado el aire al realizar esfuerzos?: {!! formatCheckbox($personalHistoryIV->chest_pain) !!}</p>
                    <p style="margin: 2px 0;">63. ¿Se le hinchan los tobillos durante el día?: {!! formatCheckbox($personalHistoryIV->swollen_ankles) !!}</p>
                    <p style="margin: 2px 0;">64. ¿Ha ganado o ha perdido mas de 5 kg en el último año?: {!! formatCheckbox($personalHistoryIV->weight_gain_five_kg) !!}</p>
                    <p style="margin: 2px 0;">65. ¿Se ha despertado alguna vez porque le ha faltado el aire?: {!! formatCheckbox($personalHistoryIV->shortness_of_breath) !!}</p>
                    <p style="margin: 2px 0;">66. ¿Sigue alguna dieta especial por orden médica?: {!! formatCheckbox($personalHistoryIV->special_diet) !!}</p>
                    <p style="margin: 2px 0;">67. ¿Fuma tabaco, cigarrillo u otros?: {!! formatCheckbox($personalHistoryIV->smokes) !!}</p>
                    
                    <!-- Hábitos -->
                    <p style="margin: 2px 0;">68. ¿Tiene hábito de onicofagia (morderse las uñas)?: {!! formatCheckbox($personalHistoryIV->nail_biting) !!}</p>
                    <p style="margin: 2px 0;">69. ¿Tiene hábito de queilofagia (morderse los labios)?: {!! formatCheckbox($personalHistoryIV->cheek_biting) !!}</p>
                    <p style="margin: 2px 0;">70. ¿Tiene hábito de succión digital?: {!! formatCheckbox($personalHistoryIV->digital_sucking) !!}</p>
                    <p style="margin: 2px 0;">71. ¿Abre ganchos con los dientes?: {!! formatCheckbox($personalHistoryIV->dental_hooks) !!}</p>
                    <p style="margin: 2px 0;">72. ¿Es respirador bucal?: {!! formatCheckbox($personalHistoryIV->mouth_breather) !!}</p>
                    <p style="margin: 2px 0;">73. ¿Tiene otros hábitos?: {!! formatCheckbox($personalHistoryIV->others_habits) !!}</p>
                    
                    <!-- Salud de la mujer -->
                    <p style="margin: 2px 0;">74. ¿Está embarazada?: {!! formatCheckbox($personalHistoryIV->pregnant) !!}</p>
                    <p style="margin: 2px 0;">75. ¿Toma pastillas anticonceptivas?: {!! formatCheckbox($personalHistoryIV->birth_control_pill) !!}</p>
                    <p style="margin: 2px 0;">76. ¿Sufre de desarreglos menstruales?: {!! formatCheckbox($personalHistoryIV->menstrual_irregularities) !!}</p>
                    <p style="margin: 2px 0;">77. ¿Tiene menopausia?: {!! formatCheckbox($personalHistoryIV->menopause) !!}</p>
                @else
                    <p style="margin: 2px 0;">No se han registrado antecedentes personales (Parte 4)</p>
                @endif
            </div>
        </td>
    </tr>
</table>


    <!-- ANTECEDENTES PERSONALES V -->
    <table class="patient-info avoid-break" style="width: 100%; table-layout: fixed;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                ANTECEDENTES PERSONALES (5/5)
            </p>
                          <div style="margin: 0; padding: 0;">
                    <p style="font-weight: bold;  padding: 0; line-height: 1; margin-top: 0">Conclusiones sobre las respuestas positivas:</p>
                    <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                        {{ $personalHistoryV->conclusions ?? 'No registrado' }}
                    </div>         
            </div>
        </td>
    </tr>
</table>
   <!-- SALTO DE PÁGINA -->
    <div style="page-break-after: always;"></div>
<!-- HALLAZGOS CLÍNICOS -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                HALLAZGOS CLÍNICOS
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                <p style="margin: 2px 0;"><b>Signos Vitales</b></p>
                @if($clinicalFinding)
                    <p style="margin: 2px 0;">Presión Arterial: __ {{ $clinicalFinding->blood_pressure ?? 'No registrado' }} __    Pulso: __{{ $clinicalFinding->pulse ?? 'No registrado' }}  __</p>
                    <p style="margin: 2px 0;">Frecuencia Respiratoria: __ {{ $clinicalFinding->heart_rate ?? 'No registrado' }} __     Temperatura: __{{ $clinicalFinding->temperature ?? 'No registrado' }}  __</p>
                @else
                    <p style="margin: 2px 0;">No se han registrado hallazgos clínicos</p>
                @endif
            </div>
        </td>
    </tr>
</table>

 <!-- REGISTRO DE TEJIDOS -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                EXÁMEN TEJIDOS BLANDOS
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($tissueRecord)
                    <!-- Tejidos blandos -->
                    <p style="margin: 2px 0;">Cara: {{ $tissueRecord->face ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Cuello: {{ $tissueRecord->neck ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Ganglio Linfático: {{ $tissueRecord->lymph_node ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Piel: {{ $tissueRecord->skin ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Simetría Facial: {{ $tissueRecord->facial_symmetry ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Labios: {{ $tissueRecord->lips ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Carrillos: {{ $tissueRecord->cheeks ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Lengua: {{ $tissueRecord->tongue ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Paladar: {{ $tissueRecord->palate ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Piso de Boca: {{ $tissueRecord->floor_mouth ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Orofaringe: {{ $tissueRecord->oropharynx ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Encía: {{ $tissueRecord->gum ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Otros: {{ $tissueRecord->other_soft_tissue ?? 'No registrado' }}</p>
                @else
                    <p style="margin: 2px 0;">No se han registrado datos de tejidos</p>
                @endif
            </div>
        </td>
    </tr>
</table>


    <!-- REGISTRO DE TEJIDOS -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                EXÁMEN TEJIDOS DUROS
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($tissueRecord)                 
                    
                    <!-- Tejidos duros -->
                    <p style="margin: 2px 0;">Fractura: {{ $tissueRecord->fracture ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Ps Calcificadas: {{ $tissueRecord->calcified_ps ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Alteraciones de Tamaño: {{ $tissueRecord->size_alteration ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Posición: {{ $tissueRecord->position ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Forma: {{ $tissueRecord->shape ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Número: {{ $tissueRecord->number ?? 'No registrado' }}</p>
                @else
                    <p style="margin: 2px 0;">No se han registrado datos de tejidos</p>
                @endif
            </div>
        </td>
    </tr>
</table>



<!-- FACTORES ETIOLÓGICOS -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                FACTORES ETIOLÓGICOS
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($gumEtiologicalFactors)
                    
                    <p style="margin: 2px 0;">Hábitos: __ {{ $gumEtiologicalFactors->habits ?? 'No registrado' }} __ Placa: __ {{ $gumEtiologicalFactors->plaque ?? 'No registrado' }} __</p>
                    <p style="margin: 2px 0;">Cálculo: __ {{ $gumEtiologicalFactors->calculus ?? 'No registrado' }} __ Sialometría: __ {{ $gumEtiologicalFactors->sialometry ?? 'No registrado' }} __</p>
                    <p style="margin: 2px 0;">Restauraciones defectuosas: {{ $gumEtiologicalFactors->defective_restorations ?? 'No registrado' }}</p>
                @else
                    <p style="margin: 2px 0;">No se han registrado factores etiológicos de la encía</p>
                @endif
            </div>
        </td>
    </tr>
</table>
   <!-- SALTO DE PÁGINA -->
    <div style="page-break-after: always;"></div>

    <!--  ENCÍA -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                ENCÍA
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($gumEtiologicalFactors)
                    <p style="margin: 2px 0;">Alteración de color: {{ $gumEtiologicalFactors->color_alteration ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Consistencia: {{ $gumEtiologicalFactors->consistency ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Tamaño: {{ $gumEtiologicalFactors->size ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Apariencia: {{ $gumEtiologicalFactors->appearance ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Sangrado: {{ $gumEtiologicalFactors->bleeding ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Exudado: {{ $gumEtiologicalFactors->exudate ?? 'No registrado' }}</p>
                    <p style="margin: 2px 0;">Bolsas patológicas: {{ $gumEtiologicalFactors->pathological_pockets ?? 'No registrado' }}</p>
                    
                @else
                    <p style="margin: 2px 0;">No se han registrado factores etiológicos de la encía</p>
                @endif
            </div>
        </td>
    </tr>
</table>

<!-- TRASTORNOS MANDIBULARES -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                TRASTORNOS MANDIBULARES
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($mandibularDisorder)
                    @php
                        function formatYesNo($value) {
                            if($value === null) return 'No registrado';
                            return $value ? 'Sí' : 'No';
                        }
                    @endphp
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px;">
                        <p style="margin: 2px 0;"><b>Dolor ATM:</b> ({{ formatYesNo($mandibularDisorder->tmj_pain) }}) <b>Dolor facial:</b> ({{ formatYesNo($mandibularDisorder->facial_pain) }}) <b>Limitación de apertura:</b> ({{ formatYesNo($mandibularDisorder->limitation_of_opening) }}) </p>
                        <p style="margin: 2px 0;"><b>Ruidos ATM:</b> ({{ formatYesNo($mandibularDisorder->tmj_noises) }}) <b>Desviaciones mandibulares:</b> ({{ formatYesNo($mandibularDisorder->mandibular_deviations) }})</p>
                    </div>
                    
                    <p style=" margin: 10px 0 5px 0;">Observaciones:</p>
                    <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                        {{ $mandibularDisorders->observations ?? 'No hay observaciones registradas' }}
                    </div>
                @else
                    <p style="margin: 2px 0;">No se han registrado trastornos mandibulares</p>
                @endif
            </div>
        </td>
    </tr>
</table>


<!-- EXAMEN OCLUSAL -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                EXÁMEN OCLUSAL
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($occlusalExamination)
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px;">
                        <p style="margin: 2px 0;">Línea media: {{ $occlusalExamination->midline ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Canino derecho: {{ $occlusalExamination->right_canine ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Canino izquierdo: {{ $occlusalExamination->left_canine ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Guía anterior: {{ $occlusalExamination->anterior_guidance ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Overjet/Overbite: {{ $occlusalExamination->overjet_overbite ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Molar derecho: {{ $occlusalExamination->right_molar ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Molar izquierdo: {{ $occlusalExamination->left_molar ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Tipo de mordida: {{ $occlusalExamination->bite_type ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Perfil: {{ $occlusalExamination->profile ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Apiñamiento: {{ $occlusalExamination->crowding ?? 'No registrado' }}</p>
                        <p style="margin: 2px 0;">Diastemas: {{ $occlusalExamination->diastemas ?? 'No registrado' }}</p>
                    </div>
                @else
                    <p style="margin: 2px 0;">No se ha registrado examen oclusal</p>
                @endif
            </div>
        </td>
    </tr>
</table>

<!-- SALTO DE PÁGINA -->
<div style="page-break-after: always;"></div>

<!-- OTROS REGISTROS -->
<table class="patient-info avoid-break" style="width: 100%;">
    <tr>
        <td style="padding: 0;">
            <p style="margin: 0 0 5px 0; font-weight: bold; font-size: 12px; border-bottom: 1px solid #eee; padding-bottom: 3px;">
                OTROS REGISTROS CLÍNICOS
            </p>
            <div style="margin: 0; padding: 5px; line-height: 1.6;">
                @if($otherRecord)
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Diagnóstico Presuntivo:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->presumptive_diagnosis ?? 'No registrado' }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Exámenes Complementarios:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->complementary_examinations ?? 'No registrado' }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Diagnóstico Definitivo:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->definitive_diagnosis ?? 'No registrado' }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Pronóstico:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->prognosis ?? 'No registrado' }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Plan de Tratamiento:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->treatment_plan ?? 'No registrado' }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Recomendaciones:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->recommendations ?? 'No registrado' }}
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <p style="font-weight: bold; margin: 5px 0;">Conclusiones:</p>
                        <div style="margin: 0; padding: 5px; background: #fff; border: 1px solid #f0f0f0; word-wrap: break-word;">
                            {{ $otherRecord->conclusions ?? 'No registrado' }}
                        </div>
                    </div>
                @else
                    <p style="margin: 2px 0;">No se han registrado otros datos clínicos</p>
                @endif
            </div>
        </td>
    </tr>
</table>

 
    

</body>
</html>