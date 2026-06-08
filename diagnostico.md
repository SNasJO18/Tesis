# Diagnóstico del Proyecto Sisteodon

## Resumen General

Sistema de gestión odontológica construido con **Laravel 12 + Livewire 3 + Flux UI + Volt**. Utiliza SQLite como base de datos, Spatie Laravel Permission para roles/permisos, DomPDF para generación de PDFs, y Laravel-Excel para exportaciones.

---

## Funcionalidades Implementadas

### Gestión de Usuarios y Roles
- **Users**: CRUD completo con roles (super-admin, admin, profesor, estudiante)
- **Roles**: CRUD con asignación de permisos por checkboxes
- **Autenticación**: Login, registro, recuperación de contraseña (Volt)

### Gestión de Pacientes
- **Patients**: CRUD completo con datos personales, asignación de estudiante/profesor, sello de aprobación
- PDF individual descargable con todos los datos del paciente

### Módulos Clínicos (CRUD completos, cada uno vinculado a un paciente)
| Módulo | Descripción |
|--------|-------------|
| **Triages** | Historia de triaje, odontograma interactivo, diagnóstico por especialidad |
| **ClinicalData** | Motivo de consulta, historia de la enfermedad actual |
| **ClinicalFindings** | Signos vitales (presión arterial, pulso, temperatura) |
| **FamilyHistory** | 8 enfermedades familiares (cardiovascular, cáncer, etc.) |
| **PersonalHistory I-V** | 5 formularios de historia personal (síntomas, medicamentos, enfermedades, hábitos, conclusiones) |
| **Tissues** | Examen de tejidos blandos y duros (13 campos + 6 dentales) |
| **GumEtiologicalFactors** | Factores etiológicos gingivales (color, sangrado, placa, cálculo, etc.) |
| **MandibularDisorders** | Trastornos mandibulares (dolor ATM, ruidos, desviaciones) |
| **OcclusalExaminations** | Examen oclusal (línea media, caninos, molares, mordida) |
| **OtherRecords** | Diagnóstico presuntivo/definitivo, pronóstico, plan de tratamiento |
| **RxImages** | Carga de imágenes radiográficas (panorámica, periapical) con interpretación |

### Módulo de Operatoria Dental
- **DentalSurgeries**: Odontograma interactivo con 30 estados dentales
- **Evaluations**: Sistema de 10 evaluaciones por cirugía con puntuación automática
- **Evolutions**: Evolución post-operatoria con odontograma

### Reportes
- **Filtro de pacientes** con múltiples criterios (cédula, nombre, edad, rango de fechas)
- **Exportación a Excel** de pacientes filtrados
- **PDF de listado de pacientes**

---

## Fallos y Problemas Detectados

> Estado de verificación: Migraciones OK ✅ | Seeders OK ✅ | Sintaxis PHP OK (0 errores) ✅ | Enrutamiento OK (115 rutas) ✅ | Prueba runtime: Ejecutada

### 🔴 Críticos (Causan errores en ejecución)

1. **Evaluation::create() no está scoped a DentalSurgery** (`app/Livewire/Evaluations/Create.php:39`)
   - Busca el primer slot vacío en TODA la tabla `evaluations`, no solo en la cirugía actual.
   - Si la cirugía A ya tiene 10 evaluaciones y la B tiene 0, igual asigna los datos a la A.

2. **Relación Evolution::patient() CONFIRMADO ROTO** (`app/Models/Evolution.php:30`)
   - Error en runtime: `BadMethodCallException: Call to undefined method Illuminate\Database\Eloquent\Relations\BelongsTo::getLocalKeyName()`
   - El método `->has('patient')` no existe en `HasOneThrough`. Debe usarse `hasOneThrough()` correctamente.

3. **PatientsPdfExport.php está vacío (0 bytes)** (`app/Exports/PatientsPdfExport.php`)
   - Confirmado: archivo de 0 bytes. No está referenciado actualmente en código (safe to delete), pero si se importa en el futuro causará error fatal.

4. **ClinicalDatas Update redirige a ruta incorrecta** (`app/Livewire/ClinicalDatas/Update.php`)
   ```php
   return redirect()->route('family-histories.update', $this->patient_id);
   ```
   Debería redirigir a `clinical-datas.index` o `clinical-datas.show`.

5. **Sidebar layout accede a `auth()->user()` sin null check** (`resources/views/components/layouts/app/sidebar.blade.php:160`)
   - En páginas sin autenticación que usen este layout, lanza: `Attempt to read property "name" on null`
   - Líneas 160-163, 173, 178-179, 211, 223 usan `auth()->user()->name`, `auth()->user()->initials()`, `auth()->user()->email` sin verificar si el usuario existe.

### 🟡 Importantes (Lógica incorrecta)

6. **Users Create/Update no permite asignar rol 'estudiante'** (`app/Livewire/Users/Create.php`)
   ```php
   $this->roles = Role::whereIn('name', ['super-admin', 'profesor'])->get();
   ```
   Falta `'estudiante'` en el filtro. Los estudiantes no pueden crearse desde la UI.

7. **Patient Show no carga relación teacher** (`app/Livewire/Patients/Show.php:14`)
   ```php
   $this->patient = Patient::with(['student'])->findOrFail($patient);
   ```
   No incluye `teacher`, por lo que los datos del profesor no se muestran en la vista.

8. **Patient Model no tiene relaciones inversas** (`app/Models/Patient.php`)
   - No hay `hasOne()`/`hasMany()` hacia los submódulos (ClinicalData, FamilyHistory, etc.)
   - El controlador PDF hace consultas manuales con `where('patient_id', ...)`

9. **Confusión de campos Triage: `teeth_data` vs `dx_odontogram`**
   - El modelo tiene `dx_odontogram` en fillable pero la migración crea `teeth_data` como JSON
   - La vista blade usa ambos nombres de forma inconsistente

10. **PDF views esperan variable `$title` no siempre definida** (`resources/views/livewire/pdf/patient.blade.php:4` y `patients-filtered.blade.php:4`)
    - `Undefined variable $title` al renderizar sin pasar el dato explícitamente.

### 🟠 Menores

11. **Dashboard sin contenido real** — solo placeholders SVG, sin datos ni estadísticas
12. **Traducciones**: Usan `__()` helper pero no hay archivos `lang/es/` — las strings en español se muestran igual pero sin traducción real
13. **Máximo de 10 evaluaciones hardcodeado** — no escalable
14. **Sin verificación de `teacher_seal` en PDF controller** — se genera incluso si no está sellado
15. **UserFactory.php incompleto** — Solo tiene `name` y `email`, no incluye `dni`, `last_name`, `age`, `gender` etc. que son campos requeridos. Si `PatientFactory` intenta crear usuarios vía `User::factory()`, fallaría por falta de datos obligatorios.

### ✅ Pruebas Superadas (Lo que SÍ funciona)

- Migraciones: 22/22 ejecutadas correctamente
- Seeders: Todos ejecutados (5 usuarios, 10 pacientes, 3 roles, 39 permisos)
- Enrutamiento: 115 rutas registradas sin conflictos
- Sintaxis PHP: 0 errores en todos los archivos de `app/`
- Modelos: 20/20 modelos se instancian correctamente
- Controladores PDF: Ambos se cargan sin errores de compilación
- Welcome page: Responde HTTP 200 correctamente
- Páginas auth (login): Responden HTTP 200 correctamente
- Redirección por autenticación: Funciona (302 → /login)

---

## Funcionalidades NO Implementadas (vs. lo esperado)

Basado en las instrucciones encontradas:

- ❌ **Módulo Periodontograma** — No existe en el código
  - Tabla de datos clínicos por diente (PS, MG, NIC, EA)
  - Odontograma interactivo avanzado con caras dentales
  - Herramientas de trazado (contorno gingival, línea de sondaje)
  - Relleno de caries, restauraciones, endodoncias
  - Símbolos (ausente, extraer, absceso, fístula, etc.)
  - Etiquetas de texto (AB, AF, ER, AT, F, H, P, S, F1-F3, I-IV)
  - Clasificación Seibert, Biotipo gingival

- ❌ **Módulo Control de Placa** — No existe en el código
  - Gráfica de línea automática (Chart.js)
  - Odontogramas de sangramiento y exudado
  - 6 controles de placa con índice O'Leary
  - Autocálculo del índice de placa
  - Segmentos dentales interactivos (4-6 caras por diente)

- ❌ **Sin librería Chart.js** — No está en package.json ni npm

---

## Tecnologías Usadas

| Tecnología | Versión |
|------------|---------|
| PHP | ^8.2 |
| Laravel | ^12.0 |
| Livewire | ^3.6 |
| Flux UI | ^2.0 |
| Volt | ^1.6.7 |
| Spatie Permission | ^6.16 |
| DomPDF | ^3.1 |
| Laravel-Excel | ^3.1 |
| Blade Icons | ^1.8 |
| Base de datos | SQLite |
| Build tool | Vite |
