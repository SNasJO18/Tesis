# Propuesta de Diseño e Implementación: Módulo de Reportes para Periodontograma y Control de Placa

Este documento presenta una propuesta completa y un plan de desarrollo para añadir un **Módulo de Reportes Analíticos** en el sistema **Sisteodon**, enfocado específicamente en los módulos de **Periodontograma Digital** y **Control de Placa O'Leary**. El objetivo es brindar a estudiantes y profesores una herramienta avanzada para evaluar el estado periodontal del paciente y la evolución de su higiene bucal.

---

## 1. Análisis de Datos y Métricas Clave (¿Qué reportar?)

Para construir un módulo de reportes verdaderamente útil, debemos extraer y consolidar los datos que se registran en las tablas `periodontograms`, `periodontal_measurements`, `plaque_controls`, `plaque_control_teeth` y `bleeding_records`.

### A. Para el Control de Placa (Índice de O'Leary)
El control de placa mide la efectividad de la higiene oral. Los datos clave a extraer son:
1. **Índice de Placa Actual vs. Anterior**: Comparación directa del porcentaje de superficies con placa bacteriana.
2. **Evolución Histórica (Progreso)**: Un gráfico de línea del índice de placa a lo largo de las citas (del 1° al N° control). El objetivo clínico es ver la curva descender por debajo del **20%** (nivel clínicamente aceptable).
3. **Índice de Sangrado al Sondaje (BOP - Bleeding on Probing)**: Porcentaje de superficies que presentaron sangrado o exudado (`bleeding_records.is_bleeding`). Es el indicador principal de inflamación activa.
4. **Distribución por Zonas (Cuadrantes/Caras)**: Identificar qué áreas de la boca del paciente (superior, inferior, vestibular, lingual, mesial o distal) acumulan más placa, lo cual permite al estudiante dar instrucciones de cepillado personalizadas.

### B. Para el Periodontograma Digital
El periodontograma registra el estado del soporte óseo y de las encías. Los datos clave a consolidar son:
1. **Promedios Globales**:
   - **Profundidad de Sondaje Promedio (PS)**: Un promedio general de la profundidad de los surcos gingivales. Bolsas $\ge 4\text{ mm}$ indican periodontitis activa.
   - **Nivel de Inserción Clínica Promedio (NIC)**: Indica la pérdida de soporte periodontal real.
   - **Margen Gingival Promedio (MG)**: Permite evaluar recesiones gingivales generalizadas.
   - **Encía Adherida Promedio (EA)**: Evaluación del tejido queratinizado.
2. **Resumen de Patologías y Hallazgos**:
   - **Bolsas Activas / Sitios de Riesgo**: Cantidad de dientes y superficies con $\text{PS} \ge 4\text{ mm}$ (resaltados en rojo).
   - **Pérdida de Soporte Severa**: Cantidad de sitios con $\text{NIC} \ge 5\text{ mm}$.
   - **Dientes Ausentes y a Extraer**: Total de piezas perdidas e indicadas para extracción.
   - **Presencia de Infección**: Conteo de abscesos y fístulas activas.
   - **Afectación de Furca**: Conteo de dientes con furca activa (grados F1 a F3).
   - **Movilidad Dentaria**: Conteo de piezas con movilidad (grados I a IV).
3. **Clasificaciones Diagnósticas**:
   - **Clasificación Seibert**: Resumen de defectos en zonas edéntulas.
   - **Biotipo Gingival**: Tipo predominante de encía (Delgado, Medio, Grueso).

---

## 2. Concepto del Módulo: "Resumen Ejecutivo" vs. "Ficha Completa"

Para responder al requerimiento de *"visualizar las cosas más importantes o visualizar todo"*, se propone un diseño de reporte dual:

```mermaid
graph TD
    A[Selector de Reporte en UI] --> B[Vista A: Resumen Ejecutivo - Más Importante]
    A --> C[Vista B: Ficha Clínica Completa - Todo]
    
    B --> B1[KPIs rápidos de salud periodontal]
    B --> B2[Gráfico de línea de Evolución de Placa]
    B --> B3[Alertas de bolsas periodontales >= 4mm]
    
    C --> C1[Tabla detallada diente por diente: PS, MG, NIC, EA]
    C --> C2[Lienzo SVG interactivo/estático de periodontograma]
    C --> C3[Diagrama de caras dentales con placa/sangrado]
    C --> C4[Observaciones clínicas completas]
```

### Vista A: Resumen Ejecutivo (Lo más importante)
Orientada a una rápida lectura por parte del **Profesor** para evaluar al estudiante o del **Estudiante** para explicarle la situación de salud al **Paciente**.
* **Aesthetics Premium**: Tarjetas de métricas modernas con bordes redondeados, sombras suaves, iconos representativos (Flux UI) y colores semafóricos (Verde para niveles sanos, Naranja para cuidado, Rojo para alerta).
* **Gráfico de Evolución**: Una curva elegante con Chart.js o un gráfico SVG puro autocontenido que muestre la mejoría del índice de placa del paciente a través del tiempo.
* **Sección de Alertas**: Un panel con badges que adviertan rápidamente:
  * *Ejemplo*: `"⚠️ 8 dientes con bolsas periodontales activas (PS >= 4mm)"`
  * *Ejemplo*: `"🔴 Índice de placa actual en 45.3% (Crítico - Objetivo: <20%)"`

### Vista B: Ficha Clínica Completa (Todo)
Orientada al registro formal de la historia clínica.
* **Estructura Tabular**: Grillas compactas y limpias que muestren para cada diente (del 18 al 48) los valores exactos en mesial, central y distal de cada variable.
* **Gráficos SVG de Periodontograma y Control de Placa**: Inclusión de los diagramas SVG con sus respectivas líneas de contorno gingival y sondaje (del último periodontograma) y los segmentos marcados en rojo/azul (del control de placa).

---

## 3. Propuesta de Interfaz de Usuario (UI/UX)

Se sugiere añadir una nueva pestaña o sub-módulo dentro de la sección **Reportes** llamada **"Reporte Periodontal y Control de Placa"**, donde el usuario (profesor o estudiante) selecciona un paciente y visualiza una pantalla estructurada de la siguiente manera:

### Mockup Estructural:

```
+---------------------------------------------------------------------------------------------------+
|  [PACIENTE: Juan Pérez (C.I. V-123456)]                     [Exportar PDF]  [Exportar Excel]      |
+---------------------------------------------------------------------------------------------------+
|  [Pestaña 1: Resumen Ejecutivo]              [Pestaña 2: Ficha Completa (Detalle)]                 |
+---------------------------------------------------------------------------------------------------+
|                                                                                                   |
|  +---------------------------------------------------------------------------------------------+  |
|  |  MÉTRICAS CLAVE (Última Consulta: 18/07/2026)                                               |  |
|  |                                                                                             |  |
|  |  +---------------------+  +---------------------+  +-------------------+  +---------------+  |  |
|  |  | Índice O'Leary      |  | Promedio Sondaje PS |  | Promedio NIC      |  | Bolsas Activas|  |  |
|  |  | 24.5%               |  | 2.8 mm              |  | 3.1 mm            |  | 6 superficies |  |  |
|  |  | (Baja: -15.5% vs.ant) |  | (Estado Aceptable)  |  | (Pérdida Leve)    |  | (PS >= 4mm)   |  |  |
|  |  +---------------------+  +---------------------+  +-------------------+  +---------------+  |  |
|  +---------------------------------------------------------------------------------------------+  |
|                                                                                                   |
|  +--------------------------------------------+  +---------------------------------------------+  |
|  | EVOLUCIÓN ÍNDICE DE PLACA (O'LEARY)         |  | DISTRIBUCIÓN DE PLACA POR CUADRANTE         |  |
|  |                                            |  |                                             |  |
|  |   100%|                                    |  |          Superior Derecho: 30%              |  |
|  |    80%| * (Control 1: 65%)                 |  |          Superior Izquierdo: 20%             |  |
|  |    60%|                                    |  |          Inferior Derecho: 40%              |  |
|  |    40%|       * (Control 2: 40%)           |  |          Inferior Izquierdo: 10%             |  |
|  |    20%|-------------* (Control 3: 24.5%)---|  |                                             |  |
|  |     0%+- - - - - - - - - - - - - - - - -   |  |  *Recomendación: Enfatizar cepillado en     |  |
|  |         C1        C2        C3             |  |   el cuadrante inferior derecho.            |  |
|  +--------------------------------------------+  +---------------------------------------------+  |
|                                                                                                   |
|  +---------------------------------------------------------------------------------------------+  |
|  | DETALLE DE HALLAZGOS PERIODONTALES                                                          |  |
|  |                                                                                             |  |
|  | * Biotipo Gingival: Delgado  |  Clasificación Seibert: Clase I                              |  |
|  | * Movilidad detectada en: Diente 11 (Grado I), Diente 46 (Grado II)                          |  |
|  | * Afectación de Furca en: Diente 36 (Grado F1)                                              |  |
|  | * Infecciones: Absceso en Diente 12 | Fístula en Diente 24                                   |  |
|  +---------------------------------------------------------------------------------------------+  |
+---------------------------------------------------------------------------------------------------+
```

---

## 4. Arquitectura Técnica y Flujo de Implementación

Para implementar este módulo de manera limpia dentro del stack actual (Laravel 12 + Livewire 3 + Flux UI + DomPDF), se detallan los componentes a crear:

### A. Nuevas Rutas (`routes/web.php`)
```php
// Rutas de Reporte Periodontal (dentro del grupo con middleware auth y can:show reports)
Route::get('/reports/periodontal', \App\Livewire\Reports\PeriodontalReportIndex::class)
    ->name('reports.periodontal.index');

Route::get('/reports/periodontal/{patient}', \App\Livewire\Reports\PeriodontalReportShow::class)
    ->name('reports.periodontal.show');

Route::get('/reports/periodontal/{patient}/pdf', [\App\Http\Controllers\PeriodontalPdfController::class, 'generatePdf'])
    ->name('reports.periodontal.pdf');
```

### B. Componentes Livewire
1. **`Reports/PeriodontalReportIndex.php`**: Permite al profesor/estudiante buscar un paciente por cédula o nombre (usando el mismo filtro optimizado de pacientes) y muestra un listado de pacientes con enlaces para ver sus reportes.
2. **`Reports/PeriodontalReportShow.php`**: Recupera el paciente y carga la información de periodontogramas y controles de placa de forma optimizada en `mount()`:
   ```php
   public function mount(Patient $patient)
   {
       $this->patient = $patient;
       
       // Cargar el último periodontograma con sus mediciones
       $this->latestPeriodontogram = Periodontogram::with('measurements')
           ->where('patient_id', $patient->id)
           ->latest()
           ->first();
           
       // Cargar todos los controles de placa en orden cronológico
       $this->plaqueControls = PlaqueControl::with(['teeth', 'bleedingRecords'])
           ->where('patient_id', $patient->id)
           ->orderBy('control_number', 'asc')
           ->get();
           
       $this->calculateMetrics();
   }
   ```

### C. Lógica de Autocálculo de Métricas en PHP
Para evitar sobrecargar la base de datos o el navegador, la lógica de agregación se ejecuta una sola vez en el servidor:
* **Promedio de PS / NIC**: Iterar sobre `$this->latestPeriodontogram->measurements` sumando las mediciones de cada cara y dividiendo por el total de sitios activos.
* **Sitios con Sangrado**: Contar cuántos `bleedingRecords` del último control tienen `is_bleeding => true` y dividirlo por el total de caras de dientes presentes × 4.
* **Gráfica Histórica**: Formatear un array JSON de índices de placa para pasárselo a Chart.js o para dibujar líneas SVG dinámicas nativas en Blade (ideal para soporte PDF sin JS).

### D. Exportación a PDF (DomPDF)
DomPDF tiene limitaciones con Javascript dinámico, por lo que para el reporte PDF:
1. **Gráfico de Líneas en PDF**: Usar un gráfico SVG estático dibujado mediante directivas Blade a partir de las coordenadas del array de control de placa. Esto garantiza que la gráfica se imprima de forma nativa e instantánea en el PDF sin necesidad de Chart.js.
2. **Tablas detalladas**: Renderizar tablas HTML estructuradas idénticas a las del periodontograma tradicional (FDI 3950) con colores e indicadores personalizados.

---

## 5. Plan de Acción / Hoja de Ruta

Para implementar este módulo, el orden recomendado de tareas es:

1. **Paso 1: Crear Componente de Selección (Index)**
   * Crear la vista de búsqueda de paciente en `resources/views/livewire/reports/periodontal-report-index.blade.php`.
   * Vincularla al menú lateral (Sidebar) debajo de la sección de "Reportes".
2. **Paso 2: Desarrollar la lógica matemática del Reporte (Show Controller)**
   * Crear el componente `PeriodontalReportShow.php`.
   * Implementar los métodos de cálculo para promedios de PS, NIC, recuento de patologías, evolución de O'Leary e índice de sangrado.
3. **Paso 3: Construir la Vista Web Dinámica (Tabs)**
   * **Tab de Resumen**: Diseñar las tarjetas e integrar el gráfico.
   * **Tab Detallada**: Integrar las grillas y representaciones visuales (puedes reutilizar los componentes SVG que ya se crearon para `Periodontograms/Show` y `PlaqueControls/Show`).
4. **Paso 4: Crear el Reporte PDF Imprimible**
   * Crear `resources/views/livewire/pdf/periodontal-report.blade.php` optimizado para impresión A4.
   * Crear el controlador `PeriodontalPdfController.php` y probar la salida con DomPDF.
5. **Paso 5: Pruebas y Validación**
   * Verificar con pacientes reales (o datos semilla) que las curvas de evolución y los promedios matemáticos coinciden exactamente con los registros clínicos individuales.
