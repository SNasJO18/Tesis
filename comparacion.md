# Comparación: Instrucciones del Módulo Periodontograma/Control de Placa vs. Proyecto Actual

## Resumen

El documento **"Instrucciones modulo Periodontograma-control de placa.docx"** describe dos módulos especializados que **no existen en el proyecto actual**. El proyecto tiene un sistema de odontograma básico en DentalSurgeries y Triages, pero carece por completo de la lógica de periodontograma digital y control de placa bacteriana.

---

## 1. Módulo Periodontograma Digital

### Lo que piden las instrucciones:
| Característica | Estado en el proyecto |
|----------------|----------------------|
| **Encabezado**: Selección de paciente por cédula + profesor por nombre + historia PD | ❌ **No implementado**. No existe tabla/modelo PD ni flujo asociado. |
| **Tabla de Datos Clínicos (Grid numérico)**: Por cada diente, inputs para PS (Profundidad de Sondaje), MG (Margen Gingival), NIC (Nivel de Inserción Clínica), EA (Encía Adherida) | ❌ **No implementado**. No hay tabla ni vista para estos datos. |
| **Odontograma/Periodontograma Visual (Lienzo interactivo SVG)**: Representación bucal/palatino/lingual con colores independientes para raíz, corona y caras | ❌ **No implementado**. El proyecto solo tiene un odontograma básico con imágenes PNG de dientes completos. |
| **Herramientas de Trazado**: Contorno gingival (rojo), línea de sondaje (negra) — dibujo libre sobre SVG | ❌ **No implementado**. No hay canvas/SVG interactivo. |
| **Herramientas de Relleno**: Caries leve (amarillo), moderada (naranja), severa (rojo), restauraciones (azul), endodoncias (rojo/azul), pernos, furca, etc. | ❌ **No implementado**. El proyecto actual usa imágenes PNG fijas para cada estado dental. |
| **Simbología/Sellos**: Diente ausente (línea azul), extraer (cruz roja), absceso (círculo), fístula, diastema, prótesis, implante, etc. | ❌ **No implementado**. Solo tiene estado "Exodoncia realizada/diente ausente" como texto. |
| **Etiquetas de Texto**: AB, AF, ER, AT, F (desgastes), H/P/S (exudado), F1-F3 (furca), I-IV (movilidad) | ❌ **No implementado**. Sin estos códigos. |
| **Clasificación Seibert** (dropdown: Clase I, II, III) | ❌ **No implementado**. |
| **Biotipo Gingival** (dropdown: Delgado, Medio, Grueso) | ❌ **No implementado**. |
| **Observaciones** (textarea) | ✅ **Implementado parcialmente** en DentalSurgery como campo de texto libre, pero no vinculado a periodontograma. |

### Lo que SÍ tiene el proyecto (y cómo se compara):
| Proyecto actual | Comparación |
|-----------------|-------------|
| **Odontograma en DentalSurgeries** con 30 estados (Saludable, Caries, Fractura, etc.) usando imágenes PNG | Básico comparado con lo solicitado. No permite selección por cara del diente ni dibujo. |
| **Odontograma en Triages** similar al de DentalSurgeries | Misma limitación. |
| **GumEtiologicalFactors** con campos: color, consistencia, tamaño, sangrado, exudado, bolsas, placa, cálculo | Cubre la parte de factores etiológicos pero sin vinculación geométrica por diente. |

---

## 2. Módulo Control de Placa (Registro y Control de Placa - Índice O'Leary)

### Lo que piden las instrucciones:
| Característica | Estado en el proyecto |
|----------------|----------------------|
| **Gráfica de Líneas Automática** (Eje Y: 0-100%, Eje X: 1°-10° Control) con Chart.js o similar | ❌ **No implementado**. No hay Chart.js ni gráficas de ningún tipo. |
| **Odontogramas de Sangramiento y Exudado**: 2 diagramas con círculos divididos en 4-6 segmentos (caras dentales). Clic = pintar rojo (sangrado) o azul (exudado) | ❌ **No implementado**. No hay representación por segmentos/caras. |
| **6 Controles de Placa**: 6 bloques con odontogramas de círculos segmentados. Clic para marcar/desmarcar placa (rojo/fucsia). | ❌ **No implementado**. No existe el concepto de múltiples controles de placa. |
| **Autocálculo del Índice Actual**: `(Superficies con placa / Superficies totales) * 100`, donde superficies totales = (n° dientes presentes × 4 caras). | ❌ **No implementado**. No hay lógica de conteo de superficies. |
| **Índice Anterior**: Copia automática del índice actual del control previo | ❌ **No implementado**. |
| **Fecha**: DatePicker por control | ❌ **No implementado**. |
| **Vinculación con dientes ausentes** del periodontograma anterior | ❌ **No implementado** (el periodontograma tampoco existe). |

### Lo que SÍ tiene el proyecto:
| Proyecto actual | Comparación |
|-----------------|-------------|
| N/A | No hay nada similar al control de placa O'Leary en el código. |

---

## 3. Brecha Técnica

### Stack tecnológico faltante:
| Requerido | En el proyecto |
|-----------|----------------|
| **SVG interactivo** para periodontograma | ❌ No presente. Usa PNG estáticos. |
| **Chart.js** (o similar) para gráfica de línea | ❌ No presente en npm ni package.json. |
| **Lógica de segmentos/caras dentales** | ❌ No existe modelo de datos para esto. Modelo actual trata cada diente como una unidad, no con caras. |

### Modelos de datos necesarios:
Las instrucciones requieren nuevas tablas/modelos que no existen:
- `periodontograms` o `periodontal_records` (PD history, paciente, estudiante, profesor)
- `periodontal_measurements` (por diente: PS, MG, NIC, EA)
- `plaque_controls` (1° a 6° o 10° control)
- `plaque_control_teeth` (marcas de placa por diente/cara)
- `bleeding_records` (sangrado/exudado por diente/cara)

### Vistas/Componentes Livewire que faltarían:
- `Periodontograms/Create`, `Periodontograms/Show`, `Periodontograms/Update`
- `PlaqueControls/Create`, `PlaqueControls/Show`, `PlaqueControls/Update`

---

## 4. Conclusión

| Aspecto | Estado |
|---------|--------|
| Módulo Periodontograma | **0% implementado** — No existe ninguna tabla, modelo, componente o vista |
| Módulo Control de Placa | **0% implementado** — No existe ninguna tabla, modelo, componente o vista |
| Odontograma básico existente | Sirve como base conceptual pero usa un enfoque diferente (PNG estático vs SVG interactivo) |
| Factor etiológico gingival | Existe como datos generales del paciente, no por diente |
| Esfuerzo estimado de implementación | **Alto** — requiere nuevo schema, modelos, componentes Livewire, librería Chart.js, y lógica SVG interactiva significativa |
