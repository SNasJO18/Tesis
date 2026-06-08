<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Listado de Pacientes' }}</title>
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
            margin-bottom: 10px;
            background-color: #f8f9fa;
        }
        .avoid-break {
            page-break-inside: avoid;
        }
        @page {
            margin: 1cm;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <!-- ENCABEZADO -->
    <div class="header">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 20%; text-align: left; border: none;">
                    <img src="{{ asset('storage/unerg-logo.png') }}"  alt="Logo" style="width: 100px; height: auto;">
                </td>
                <td style="width: 60%; text-align: center; border: none;">
                    <p style="margin: 0; font-weight: bold; font-size: 14px; border: none;">{{ $university }}</p>
                    <p style="margin: 0; font-weight: bold; font-size: 13px; border: none;">{{ $area }}</p>
                    <p style="margin: 0; font-weight: bold; font-size: 12px; border: none;">{{ $department }}</p>
                </td>
                <td style="width: 20%; text-align: right;border: none;">
                    <img src="{{ asset('storage/odontologia-logo.png') }}" alt="Logo" style="width: 80px; height: auto;">
                </td>
            </tr>
        </table>
        
        <h1 style="margin: 10px 0 5px 0; font-size: 16px; font-weight: bold;">{{ $title }}</h1>
        <p style="margin: 0; font-size: 12px;">Fecha de generación: {{ $date }}</p>
    </div>

    <!-- TABLA DE PACIENTES -->
    <table>
        <thead>
            <tr>
                <th>Historia</th>
                <th>Cédula</th>
                <th>Nombre Completo</th>
                <th>Edad</th>
                <th>Género</th>
                <th>Teléfono</th>
                <th>Fecha Creación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
            <tr>
                <td>{{ $patient->medical_history }}</td>
                <td>{{ $patient->dni }}</td>
                <td>{{ $patient->first_name }} {{ $patient->last_name }}</td>
                <td>{{ $patient->age }}</td>
                <td>{{ $patient->gender == 'male' ? 'Masculino' : 'Femenino' }}</td>
                <td>{{ $patient->phone }}</td>
                <td>{{ $patient->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- RESUMEN -->
    <div class="summary">
        <p><strong>Total de pacientes:</strong> {{ $patients->count() }}</p>
        <p><strong>Hombres:</strong> {{ $patients->where('gender', 'male')->count() }}</p>
        <p><strong>Mujeres:</strong> {{ $patients->where('gender', 'female')->count() }}</p>
        <p><strong>Edad promedio:</strong> {{ round($patients->avg('age'), 1) }} años</p>
    </div>
</body>
</html>