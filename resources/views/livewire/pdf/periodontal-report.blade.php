<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 10px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { font-size: 14px; margin: 5px 0; }
        .header h2 { font-size: 11px; font-weight: normal; color: #555; margin: 2px 0; }
        .section { margin-bottom: 15px; }
        .section h3 { font-size: 12px; background: #f0f0f0; padding: 5px 10px; margin-bottom: 8px; border-left: 3px solid #3b82f6; }
        .patient-info { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 10px; }
        .patient-info div { flex: 1; }
        .kpi-grid { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 15px; }
        .kpi-card { flex: 1; min-width: 120px; border: 1px solid #ddd; border-radius: 4px; padding: 8px; text-align: center; }
        .kpi-card .value { font-size: 18px; font-weight: bold; }
        .kpi-card .label { font-size: 8px; color: #666; margin-top: 2px; }
        .kpi-card.green .value { color: #16a34a; }
        .kpi-card.yellow .value { color: #ca8a04; }
        .kpi-card.red .value { color: #dc2626; }
        table { width: 100%; border-collapse: collapse; font-size: 8px; margin-bottom: 10px; }
        th, td { border: 1px solid #ddd; padding: 3px 4px; text-align: center; }
        th { background: #f5f5f5; font-weight: bold; }
        .highlight { background: #fef2f2; color: #dc2626; font-weight: bold; }
        .alert { padding: 5px 8px; margin-bottom: 5px; border-radius: 3px; font-size: 9px; }
        .alert-red { background: #fef2f2; border-left: 3px solid #dc2626; }
        .alert-yellow { background: #fefce8; border-left: 3px solid #ca8a04; }
        .alert-green { background: #f0fdf4; border-left: 3px solid #16a34a; }
        .footer { text-align: center; font-size: 8px; color: #999; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $university }}</h1>
        <h2>{{ $area }} - {{ $department }}</h2>
        <h1 style="margin-top: 10px;">{{ $title }}</h1>
        <p>Fecha de generacion: {{ $date }}</p>
    </div>

    <div class="patient-info">
        <div><strong>Paciente:</strong> {{ $patient->first_name }} {{ $patient->last_name }}</div>
        <div><strong>C.I.:</strong> {{ $patient->dni }}</div>
        <div><strong>Historia:</strong> {{ $patient->medical_history }}</div>
        <div><strong>Edad:</strong> {{ $patient->age }} anios</div>
    </div>

    <div class="section">
        <h3>METRICAS CLAVE</h3>
        <div class="kpi-grid">
            <div class="kpi-card {{ $metrics['oleary_current'] <= 20 ? 'green' : ($metrics['oleary_current'] <= 40 ? 'yellow' : 'red') }}">
                <div class="value">{{ $metrics['oleary_current'] }}%</div>
                <div class="label">Indice O'Leary</div>
            </div>
            <div class="kpi-card {{ $metrics['avg_ps'] < 3 ? 'green' : 'red' }}">
                <div class="value">{{ $metrics['avg_ps'] }} mm</div>
                <div class="label">Promedio Sondaje (PS)</div>
            </div>
            <div class="kpi-card {{ $metrics['avg_nic'] < 3 ? 'green' : 'red' }}">
                <div class="value">{{ $metrics['avg_nic'] }} mm</div>
                <div class="label">Promedio NIC</div>
            </div>
            <div class="kpi-card {{ $metrics['active_pockets'] == 0 ? 'green' : 'red' }}">
                <div class="value">{{ $metrics['active_pockets'] }}</div>
                <div class="label">Bolsas Activas (PS >= 4mm)</div>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>HALLAZGOS CLINICOS</h3>
        @if($metrics['active_pockets'] > 0)
            <div class="alert alert-red">ALERTA: {{ $metrics['active_pockets'] }} sitios con bolsas periodontales activas (PS >= 4mm)</div>
        @endif
        @if($metrics['severe_loss'] > 0)
            <div class="alert alert-red">ALERTA: {{ $metrics['severe_loss'] }} sitios con perdida de soporte severa (NIC >= 5mm)</div>
        @endif
        @if($metrics['mobility_count'] > 0)
            <div class="alert alert-yellow">AVISO: {{ $metrics['mobility_count'] }} dientes con movilidad</div>
        @endif
        @if($metrics['furca_count'] > 0)
            <div class="alert alert-yellow">AVISO: {{ $metrics['furca_count'] }} dientes con afectacion de furca</div>
        @endif
        @if($metrics['abscess_count'] > 0 || $metrics['fistula_count'] > 0)
            <div class="alert alert-red">INFECCION: {{ $metrics['abscess_count'] }} absceso(s), {{ $metrics['fistula_count'] }} fistula(s)</div>
        @endif
        <div class="alert alert-{{ $metrics['bleeding_percentage'] <= 10 ? 'green' : 'yellow' }}">
            Sangrado al sondaje (BOP): {{ $metrics['bleeding_percentage'] }}%
        </div>
    </div>

    @if($latestPeriodontogram)
        <div class="section">
            <h3>MEDICIONES PERIODONTALES</h3>
            @php
                $allTeeth = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28',
                             '48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
                $measurementsByTooth = $latestPeriodontogram->measurements->keyBy('tooth_number');
            @endphp
            <table>
                <thead>
                    <tr>
                        <th>Diente</th>
                        <th colspan="3">Vestibular (M/C/D)</th>
                        <th colspan="3">Palatino (M/C/D)</th>
                        <th>PS</th><th>MG</th><th>NIC</th><th>EA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allTeeth as $tooth)
                        @php
                            $m = $measurementsByTooth->get($tooth);
                            $sd = $m ? ($m->sites_data ?? []) : [];
                            $absent = $sd['absent'] ?? false;
                        @endphp
                        <tr @if($absent) style="background:#f5f5f5; opacity:0.5;" @endif>
                            <td><strong>{{ $tooth }}</strong></td>
                            @foreach(['vestibular', 'palatino'] as $face)
                                @foreach(['mesial', 'central', 'distal'] as $site)
                                    @php $val = $sd[$face][$site]['ps'] ?? '-'; @endphp
                                    <td class="{{ is_numeric($val) && $val >= 4 ? 'highlight' : '' }}">{{ $val }}</td>
                                @endforeach
                            @endforeach
                            <td><strong>{{ $m->ps ?? '-' }}</strong></td>
                            <td>{{ $m->mg ?? '-' }}</td>
                            <td>{{ $m->nic ?? '-' }}</td>
                            <td>{{ $m->ea ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($plaqueControls->isNotEmpty())
        <div class="section">
            <h3>HISTORIAL DE CONTROLES DE PLACA</h3>
            <table>
                <thead>
                    <tr>
                        <th>Control</th>
                        <th>Fecha</th>
                        <th>Indice O'Leary</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plaqueControls as $control)
                        <tr>
                            <td>#{{ $control->control_number }}</td>
                            <td>{{ $control->control_date->format('d/m/Y') }}</td>
                            <td class="{{ $control->plaque_index <= 20 ? '' : 'highlight' }}">{{ $control->plaque_index }}%</td>
                            <td>{{ $control->plaque_index <= 20 ? 'Aceptable' : ($control->plaque_index <= 40 ? 'Regular' : 'Critico') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="footer">
        <p>{{ $university }} - {{ $department }} | Reporte generado el {{ $date }}</p>
    </div>
</body>
</html>
