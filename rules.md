# SISTEODON — Reglas del Proyecto y Contexto para IA

> **Archivo de referencia para que cualquier IA entienda el proyecto a la perfección.**
> Última actualización: 2026-06-04

---

## 1. ¿Qué es Sisteodon?

Sistema web para la **gestión de historias clínicas odontológicas** en una universidad. Permite a estudiantes registrar pacientes y su historial clínico completo, y a profesores revisar, evaluar y sellar digitalmente los registros.

### Flujo principal
```
Estudiante → Crea paciente → Llena 15 módulos de historia clínica
         → Registra cirugías → Evalúa evoluciones
         → Registra radiografías
         → Crea periodontogramas digitales
         → Registra controles de placa (Índice O'Leary)

Profesor → Revisa registros → Evalúa al estudiante (1-10)
         → Sella digitalmente los registros aprobados
```

---

## 2. Stack Tecnológico

| Capa | Tecnología | Versión |
|------|-----------|---------|
| Backend | Laravel | 12.x |
| Frontend | Livewire + Flux UI | 3.x / 2.x |
| CSS | Tailwind CSS | 4.x |
| Build | Vite | 6.x |
| DB | **SQLite** (desarrollo), MySQL (producción) |
| Auth | Laravel Breeze + Spatie Permissions |
| PDF | DomPDF |
| Excel | Maatwebsite Excel |
| Tests | Pest PHP | 3.x |
| PHP | 8.2+ |

---

## 3. Configuración del Entorno

### Archivo `.env` clave
```
APP_URL=http://127.0.0.1:8080
APP_LOCALE=es
DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=database
```

### Iniciar el servidor
```bash
npm run serve          # Arranca Laravel (puerto 8080) + Vite (puerto 5173) juntos
```

### Credenciales de prueba
| Usuario | Email | Contraseña | Rol |
|---------|-------|-----------|-----|
| admin | admin@gmail.com | 12345678 | super-admin |
| Vanesa Luna | profesor@gmail.com | 12345678 | profesor |
| Luis Reyes | profesor2@gmail.com | 12345678 | profesor |
| Daniela Gomez | estudiante@gmail.com | 12345678 | estudiante |
| Manuel Perez | estudiante2@gmail.com | 12345678 | estudiante |

### Ejecutar tests
```bash
php artisan test
php artisan test --filter=NewModulesFlowTest
php artisan test --filter=CompletePatientFlowTest
```

---

## 4. Arquitectura del Proyecto

### Estructura de directorios clave
```
app/
  Livewire/          ← Componentes UI (93 archivos, ~25 módulos)
  Models/            ← 26 modelos Eloquent
  Observers/         ← PatientObserver, DentalSurgeryObserver, UserObserver
  Policies/          ← RolePolicy, UserPolicy
  Http/Controllers/  ← PatientPdfController, PatientsPdfController
  Exports/           ← PatientsExport (Maatwebsite)

database/
  migrations/        ← 28 migraciones
  seeders/           ← PermissionSeeeder, RoleSeeeder, UserSeeder
  database.sqlite    ← Base de datos actual

resources/views/
  components/layouts/app/sidebar.blade.php  ← Sidebar de navegación
  livewire/          ← Vistas Blade para cada componente Livewire
  partials/head.blade.php  ← Include de Vite (@vite)

routes/web.php       ← Todas las rutas web
```

### Convenciones de nombres
- **Componentes Livewire**: `Modulo/Index.php`, `Modulo/Create.php`, `Modulo/Show.php`, `Modulo/Update.php`
- **Rutas**: `modulo.index`, `modulo.create`, `modulo.show`, `modulo.update` (todas GET, Livewire maneja la lógica)
- **Vistas**: `livewire/modulo/index.blade.php`, etc.
- **Tablas**: snake_case plural (`patients`, `dental_surgeries`, `periodontograms`)
- **Modelos**: PascalCase singular (`Patient`, `DentalSurgery`, `Periodontogram`)
- **Permisos**: `show modulo`, `create modulo`, `edit modulo`, `delete modulo`
- **FK en tablas**: `patient_id`, `student_user_id`, `teacher_user_id`

---

## 5. Base de Datos — Todas las Tablas

### Tablas principales

| Tabla | Descripción | FKs importantes |
|-------|-------------|-----------------|
| `users` | Usuarios del sistema (admin, profesores, estudiantes) | — |
| `patients` | Pacientes odontológicos | `student_user_id`, `teacher_user_id` |
| `triages` | Triages de pacientes | `patient_id`, `student_user_id`, `teacher_user_id` |
| `clinical_data` | Datos clínicos iniciales | `patient_id` |
| `clinical_findings` | Hallazgos clínicos (signos vitales) | `patient_id` |
| `tissues` | Evaluación de tejidos blandos y duros | `patient_id` |
| `family_histories` | Antecedentes familiares | `patient_id` |
| `personal_histories_i` | Antecedentes personales I (odontológicos) | `patient_id` |
| `personal_histories_ii` | Antecedentes personales II (medicación) | `patient_id` |
| `personal_histories_iii` | Antecedentes personales III (enfermedades) | `patient_id` |
| `personal_histories_iv` | Antecedentes personales IV (hábitos) | `patient_id` |
| `personal_histories_v` | Antecedentes personales V (conclusiones) | `patient_id` |
| `gum_etiological_factors` | Factores etiológicos gingivales | `patient_id` |
| `mandibular_disorders` | Trastornos mandibulares | `patient_id` |
| `occlusal_examinations` | Exámenes oclusales | `patient_id` |
| `other_records` | Otros registros (dx, pronóstico, plan) | `patient_id` |
| `rx_images` | Imágenes radiográficas | `patient_id`, `student_user_id`, `teacher_user_id` |
| `dental_surgeries` | Cirugías dentales | `patient_id`, `student_user_id`, `teacher_user_id` |
| `evaluations` | Evaluaciones del estudiante (10 slots) | `dental_surgery_id` |
| `evolutions` | Evoluciones de cirugía | `dental_surgery_id` |
| `periodontograms` | Periodontogramas digitales | `patient_id`, `student_user_id`, `teacher_user_id` |
| `periodontal_measurements` | Mediciones por diente (PS, MG, NIC, EA) | `periodontogram_id` |
| `plaque_controls` | Controles de placa (Índice O'Leary) | `patient_id`, `student_user_id`, `teacher_user_id` |
| `plaque_control_teeth` | Marca de placa por cara dental | `plaque_control_id` |
| `bleeding_records` | Sangrado/exudado por cara dental | `plaque_control_id` |

### Tablas de sistema
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (Spatie)
- `sessions`, `cache`, `cache_locks`, `jobs`, `failed_jobs`

---

## 6. Roles y Permisos

### Roles

| Rol | Permisos | Descripción |
|-----|----------|-------------|
| `super-admin` | TODOS los permisos | Bypass total (Gate::before retorna true) |
| `profesor` | CRUD de todos los módulos clínicos + reportes | Puede crear, editar, evaluar y sellar |
| `estudiante` | CRUD de todos los módulos clínicos (sin reportes, sin admin) | Crea registros, no puede sellar |

### Permisos (44 total)
```
show/create/edit/delete: users, roles, permissions, patients, triages,
  rx_images, dental_surgeries, evaluations, evolutions,
  periodontograms, plaque_controls
show: reports, report_patient, report_patients
```

### Regla de negocio: Gate::before
```php
// En AppServiceProvider.php
Gate::before(function ($user, $ability) {
    return $user->hasRole('super-admin') ? true : null;
});
```
El super-admin ignora TODOS los controles de permisos.

---

## 7. Reglas de Negocio Críticas

### 7.1 Observers — Creación automática de registros

**PatientObserver** → Al crear un Paciente, se crean automáticamente **13 registros vacíos**:
- ClinicalData, FamilyHistory, PersonalHistoryI-V, ClinicalFinding, Tissue, GumEtiologicalFactor, MandibularDisorder, OcclusalExamination, OtherRecord

**DentalSurgeryObserver** → Al crear una Cirugía, se crean automáticamente:
- Evaluation (10 slots vacíos, scores = 0)
- Evolution (texto: "Evolucion inicial creada automaticamente.")

### 7.2 Roles en la creación de registros

Cuando un **estudiante** crea un registro (Paciente, Triage, Cirugía, RxImage, Periodontogram, Control de Placa):
- Su `student_user_id` se asigna automáticamente
- Debe especificar el profesor evaluador

Cuando un **profesor** crea un registro:
- Su `teacher_user_id` se asigna automáticamente
- Puede seleccionar el estudiante responsable

### 7.3 Sello docente (teacher_seal)

Cada registro clínico tiene un campo `teacher_seal` (boolean). Solo el profesor puede "sellar" un registro, lo que indica que fue revisado y aprobado. Los estudiantes **no pueden sellar**.

### 7.4 Evaluaciones — Puntuación

Cada evaluación tiene **10 slots** con 6 criterios:
| Criterio | Puntaje máximo |
|----------|---------------|
| Puntualidad | 0.25 |
| Bioseguridad | 0.5 |
| Responsabilidad | 0.25 |
| Conocimiento teórico | 4.0 |
| Instrumental | 1.0 |
| Decisiones de procedimiento | 4.0 |
| **Total máximo** | **10.0** |

El `total_score_N` se auto-calcula en el `saving` event del modelo `Evaluation`.

### 7.5 Periodontograma Digital

**Numeración dental (FDI/ISO 3950):**
```
Superior: 18 17 16 15 14 13 12 11 | 21 22 23 24 25 26 27 28
Inferior: 48 47 46 45 44 43 42 41 | 31 32 33 34 35 36 37 38

Temporales:
Superior: 55 54 53 52 51 | 61 62 63 64 65
Inferior: 85 84 83 82 81 | 71 72 73 74 75
```

**Mediciones por diente:**
- PS (Profundidad de Sondaje)
- MG (Margen Gingival)
- NIC (Nivel de Inserción Clínica)
- EA (Encía Adherida)

**Etiquetas por diente:** absceso, fístula, diastema, implante, prótesis, extracción
**Clasificaciones:** movilidad (I-IV), furca (F1-F3), Seibert (Clase I-III), biotipo gingival (Delgado/Medio/Grueso)

**SVG del odontograma:**
- Selección de dientes por **Alpine.js** (client-side, instantáneo, sin AJAX)
- Mediciones por **Livewire** `wire:model.live.debounce.500ms`
- viewBox: 1100×380, dientes centrados en cuadrantes
- Cuadrante 1 (x=149-403), Cuadrante 2 (x=701-955)

### 7.6 Control de Placa (Índice O'Leary)

**Cada diente tiene 4 caras:** mesial, distal, vestibular, lingual/palatal

**Cálculo del índice:**
```
Índice O'Leary = (superficies con placa / total superficies) × 100
```

**Sangrado/Exudado:** Se registra por cara dental con `is_bleeding` boolean

### 7.7 Búsqueda de profesores

La validación de profesores usa búsqueda por partes del nombre:
```php
$teacher = User::role('profesor')->where(function ($q) use ($value) {
    $parts = explode(' ', $value);
    foreach ($parts as $part) {
        $q->where(function ($q2) use ($part) {
            $q2->where('name', 'like', "%{$part}%")
               ->orWhere('last_name', 'like', "%{$part}%");
        });
    }
})->first();
```
Esto permite buscar "Luis Reyes" aunque el campo sea `name="Luis"` y `last_name="Reyes"` por separado.

---

## 8. Patrón de Componentes Livewire

### Estructura típica de un Create component

```php
class Create extends Component
{
    // 1. Propiedades públicas (form fields)
    public $field_name;

    // 2. Propiedades para datos de referencia (dropdowns)
    public $patients = [];
    public $students = [];
    public $teachers = [];

    // 3. mount() — carga datos de referencia UNA vez
    public function mount()
    {
        $this->patients = Patient::all([...]);
        $this->students = User::role('estudiante')->get([...]);
        $this->teachers = User::role('profesor')->get([...]);
    }

    // 4. rules() — validación
    protected function rules() { ... }

    // 5. save() — crear registro
    public function save() { ... }

    // 6. render() — SOLO retorna view, sin queries pesadas
    public function render()
    {
        return view('livewire.modulo.create');
    }
}
```

### REGLAS DE ORO para componentes Livewire

1. **NUNCA** poner `Patient::all()`, `User::role()->get()` u otras queries en `render()` — van en `mount()`
2. **Siempre** usar `Patient::all(['id', 'dni', 'first_name', 'last_name'])` — limitar columnas
3. Usar `wire:model.live.debounce.500ms` en inputs de texto/número
4. Usar `wire:model` en checkboxes y selects (eventos únicos)
5. Para selección instantánea (SVG, tabs), usar **Alpine.js** con `@click` y `x-show`, NO `wire:click`

---

## 9. Navegación (Sidebar)

El sidebar está en `resources/views/components/layouts/app/sidebar.blade.php` y usa componentes Flux UI (`<flux:sidebar>`, `<flux:menu.item>`).

Los módulos se agrupan en secciones:
- **Administración** (solo super-admin): Usuarios, Roles
- **Módulos** (profesor/estudiante): Pacientes, Triages, Datos Clínicos, Hallazgos, Tejidos, Antecedentes (I-V), Factores Etiológicos, Trastornos Mandibulares, Exámenes Oclusales, Otros Registros, Cirugías Dentales, Evoluciones, Imágenes Rx
- **Nuevos** (profesor/estudiante): **Periodontogramas Digitales**, **Control de Placa O'Leary**
- **Reportes** (solo profesor): Reportes

---

## 10. Archivos Importantes

| Archivo | Propósito |
|---------|-----------|
| `app/Livewire/Patients/Create.php` | Crear pacientes (referencia de validación) |
| `app/Livewire/Periodontograms/Create.php` | Periodontograma con SVG interactivo (Alpine.js) |
| `app/Livewire/PlaqueControls/Create.php` | Control de placa con cálculo O'Leary |
| `app/Models/Patient.php` | Modelo con 19 relaciones |
| `app/Observers/PatientObserver.php` | Creación automática de 13 registros |
| `app/Observers/DentalSurgeryObserver.php` | Creación automática de Evaluation + Evolution |
| `app/Providers/AppServiceProvider.php` | Gate::before (super-admin bypass), observers, Carbon locale |
| `database/seeders/PermissionSeeeder.php` | 44 permisos |
| `database/seeders/RoleSeeeder.php` | 3 roles (super-admin, profesor, estudiante) |
| `database/seeders/UserSeeder.php` | 5 usuarios de prueba |
| `resources/views/livewire/periodontograms/create.blade.php` | SVG del odontograma |
| `resources/views/livewire/plaque-controls/create.blade.php` | SVG del control de placa |
| `routes/web.php` | Todas las rutas |
| `vite.config.js` | Configuración de Vite (host: 127.0.0.1) |
| `package.json` | Script `npm run serve` (Laravel + Vite juntos) |
| `tests/Feature/CompletePatientFlowTest.php` | Test del flujo completo (6 tests) |
| `tests/Feature/NewModulesFlowTest.php` | Test de periodontogramas y controles de placa (12 tests) |

---

## 11. Problemas Conocidos y Soluciones

### Patient::all() en render()
**Problema:** 24+ componentes tenían `Patient::all()` en `render()`, causando queries en cada re-render de Livewire.
**Solución:** Movido a `mount()` con propiedades públicas.

### Selección de dientes lenta
**Problema:** `wire:click` en el SVG disparaba AJAX por cada click.
**Solución:** Convertido a Alpine.js (`@click`, `sel` variable local, `x-show` para paneles).

### Búsqueda de profesor "No se encontró"
**Problema:** `orWhere` rompía el scope del rol, y `LIKE "%Luis Reyes%"` no matcheaba contra `name` y `last_name` separados.
**Solución:** Split del input por espacios + where closure anidada.

### Texto superpuesto en Show view
**Problema:** PS y MG se renderizaban en la misma posición x dentro del diente (w=28px).
**Solución:** Apilamiento vertical: PS en y+14, MG en y+24, ambos centrados.

---

## 12. Comandos Útiles

```bash
# Servidor
npm run serve                     # Laravel + Vite juntos
php artisan serve --port=8080     # Solo Laravel
npx vite --host                   # Solo Vite

# Base de datos
php artisan migrate --fresh --seed  # Reset completo
php artisan db:seed                # Re-ejecutar seeders

# Cache
php artisan view:clear             # Limpiar vistas compiladas
php artisan cache:clear            # Limpiar cache
php artisan config:clear           # Limpiar config

# Tests
php artisan test                   # Todos los tests
php artisan test --filter=NewModulesFlowTest
php artisan test --filter=CompletePatientFlowTest

# Debug
php artisan tinker                 # Shell interactivo
php artisan route:list             # Listar todas las rutas
```

---

## 13. Notas para la IA

### Al editar componentes Livewire:
1. Siempre verificar si el componente ya tiene `mount()` antes de agregar uno nuevo
2. Los queries pesados van en `mount()`, NO en `render()`
3. Las propiedades públicas se pasan automáticamente a la vista en Livewire 3
4. Para SVG interactivo, preferir Alpine.js sobre Livewire

### Al crear nuevos módulos:
1. Seguir el patrón: `Index`, `Create`, `Show`, `Update` en `app/Livewire/Modulo/`
2. Agregar rutas en `routes/web.php` (solo GET, Livewire maneja POST)
3. Agregar sidebar en `resources/views/components/layouts/app/sidebar.blade.php`
4. Agregar permisos en `PermissionSeeeder.php` y `RoleSeeeder.php`
5. Crear migración, modelo, y seeders si es necesario

### Al modificar el SVG del odontograma:
1. El SVG usa viewBox="0 0 1100 380"
2. Centro en x=550 (línea punteada vertical)
3. Cuadrante 1: x = 149 + i×32 (i=0..7)
4. Cuadrante 2: x = 701 + (i-8)×32 (i=8..15)
5. Selección manejada por Alpine.js (`x-data="{ sel: null }"`)
6. Paneles de mediciones con `x-show="sel === '{{ $tooth }}'"` y `wire:model`

### Al modificar el SVG del control de placa:
1. viewBox="0 0 1100 380"
2. Cada diente es un círculo con 4 segmentos (mesial, distal, vestibular, lingual)
3. Selección por Alpine.js
4. Cálculo de índice O'Leary en PHP (no en JS)
