# Creación de Eventos

El sistema debe permitir al Administrador, mediante el botón Crear Evento, habilitar un formulario para ingresar la mayor cantidad posible de datos sobre el evento, que incluirán:

## **Generación Automática de ID**

- ID del evento, generado automáticamente por el sistema a partir de las siguientes reglas:
    - Se extraen las letras principales del nombre del evento (por ejemplo, las iniciales de cada palabra).
    - Se concatenan el día, mes y año del evento en formato numérico con guiones.
    - Ejemplo: para el evento “Carrera Ruta Rosa” programado el 3 de agosto de 2025, el ID será CRR03-08-2025.

## Formulario

- Nombre del Evento: campo de texto para ingresar el nombre completo del evento.
- Lugar: campo de texto para especificar la ubicación del evento.
- Modalidad: opción para seleccionar entre Física o Virtual.
- Hora de Inicio: campo para ingresar la hora de inicio del evento.
- Precio: campo numérico para definir el costo de inscripción o acceso.
- Fecha: campo para seleccionar la fecha del evento.
- Tipo de Carrera: campo de texto o lista desplegable para especificar el tipo de carrera (por ejemplo, pedestre, ciclismo, etc.).

## Carga de Archivos

El sistema debe incluir en el formulario de creación de evento los siguientes campos para cargar archivos:

- Logotipo del Evento: campo para subir una imagen mediante un botón “Elegir archivo”, que permita formatos comunes como JPG, PNG, con un tamaño máximo permitido.
- Convocatoria del Evento: campo para subir un archivo de la convocatoria (por ejemplo, PDF o documento), mediante un botón “Elegir archivo”, con restricciones de formato y tamaño.
- Imagen cargada mediante un botón de selección de archivo.

## Descripción Detallada del Evento

El sistema debe incluir un campo de texto libre en el formulario de creación de eventos, donde el Administrador pueda escribir una descripción detallada que explique las razones, objetivos y cualquier información relevante del evento.

## Descripción Detallada de la Premiación

El sistema debe incluir un campo de texto libre en el formulario de creación de eventos, donde el Administrador pueda ingresar una descripción detallada sobre la premiación, especificando los premios que se entregarán a los ganadores y demás información relevante al respecto.

## Gestión de Patrocinadores

El sistema debe permitir al Administrador cargar múltiples archivos de logos de patrocinadores mediante un módulo específico, con las siguientes características:

- Permitir la carga simultánea de uno o más logos en formatos de imagen comunes (JPG, PNG).
- Permitir Describir el Nombre del Patrocinador
- Para cada logo cargado, el Administrador podrá configurar un enlace URL que redirija al participante a las redes sociales o sitio web del patrocinador.
- En el apartado de visualización para los participantes, los logos se mostrarán como elementos clicables que abrirán el enlace configurado, facilitando la publicidad y promoción de los patrocinadores.

## Módulo de Selección de Categoría

El sistema debe incluir un módulo de selección de categoría para cada evento, utilizando un menú desplegable con las siguientes opciones predefinidas:

- Virtual
- Infantil
- Juvenil
- Libre
- Máster
- Veterano
- Capacidades Diferentes
- Recreativa

## Módulo de Selección de Rama

El sistema debe incluir un módulo para que el Administrador seleccione la rama, mediante un menú con las siguientes dos opciones:

- Varonil
- Femenil

## Módulo de Registro de Distancias a Recorrer

El sistema debe permitir al Administrador ingresar una distancia, expresadas en kilómetros (km).

Las distancias deben aceptarse como valores numéricos con hasta una cifra decimal (por ejemplo: 2.5 km).

## Ingreso Individual y Guardar Cambios de: Categoría, Rama y Distancia

El sistema debe permitir al Administrador ingresar de forma individual los datos de Categoría, Rama y Distancia para cada vez que se requiera según la convocatoria o según lo requiera el evento, mediante formularios, campos o menús desplegables. Cada vez que se agregue una nueva entrada, esta deberá:

Mostrarse de inmediato en una lista visible, permitiendo la visualización de los elementos ya cargados.

- Incluir opciones para editar o eliminar cualquier entrada antes de guardar los datos.
- Permitir múltiples combinaciones de Categoría, Rama y Distancia dentro del mismo.

Ejemplo:

| Categoría | Rama | Distancia | Acciones |
| --- | --- | --- | --- |
| Juvenil | Varonil/Femenil | 5 km | [Editar] [Eliminar] |
| Libre | Varonil/Femenil | 10 km | [Editar] [Eliminar] |
| Infantil | Mixto | 50 m libres | [Editar] [Eliminar] |
| Master | Varonil/Femenil | 40 km | [Editar] [Eliminar] |
| Juvenil | Varonil/Femenil | 800 m | [Editar] [Eliminar] |
| Libre | Mixto | Relevos 4x100 m | [Editar] [Eliminar] |

## Módulo de Rutas del Evento

(Imagen y Ubicación en Mapa)
El sistema debe permitir al Administrador agregar información sobre la ruta del evento, ofreciendo dos opciones complementarias:

Carga de Imagen de la Ruta: el Administrador podrá subir una imagen representativa del recorrido (por ejemplo, un mapa escaneado o infografía del trayecto), en formatos JPG, PNG, u otros formatos de imagen.

Ubicación Geográfica: el Administrador podrá añadir una ubicación precisa en un mapa interactivo (por ejemplo, mediante selección en un mapa o introducción de coordenadas/ubicación) para que los participantes puedan visualizar y ubicar el punto de partida o desarrollo del evento con exactitud.

En la vista pública del evento, los participantes deberán poder ver tanto la imagen como el mapa si ambos han sido cargados.

El sistema debe permitir al Administrador asociar una descripción específica a cada imagen de ruta cargada, indicando la distancia correspondiente del recorrido representado.

Esta descripción será un campo de texto visible junto a la imagen.

En caso de múltiples distancias por evento, cada imagen deberá poder ser identificada claramente con su recorrido correspondiente (por ejemplo: "Ruta 5K", "Ruta 10K").

## Módulo de Carga de Imagen del Diseño de Playera

El sistema debe permitir al Administrador cargar una o varias imágenes del diseño de la playera del evento, en caso de que este ofrezca dicho artículo.

Las imágenes podrán subirse en formatos estándar (JPG, PNG).

Debe habilitarse un campo para subir múltiples archivos (por ejemplo, vista frontal, trasera, lateral).

## Módulo de Carga de Imagen del Diseño de Medallas

El sistema debe permitir al Administrador cargar una o varias imágenes del diseño de las medallas del evento, en caso de que este incluya dicha premiación.

Las imágenes podrán subirse en formatos como JPG o PNG.

El módulo debe permitir la carga de múltiples archivos para mostrar diferentes vistas del diseño (frontal, reverso, detalles, etc.).

Las imágenes deberán visualizarse en una galería o vista previa antes de guardar el evento.

## Módulo de Carga de Otros Diseños Promocionales

El sistema debe permitir al Administrador cargar una o varias imágenes correspondientes a otros diseños promocionales u obsequios que el evento ofrezca, distintos a playeras o medallas (por ejemplo: gorras, termos, bolsas, pulseras, etc.).

Las imágenes podrán subirse en formatos comunes como JPG o PNG.

Debe permitirse la carga de múltiples archivos con una vista previa inmediata.

El módulo debe incluir un campo opcional de descripción por imagen, para que el Administrador detalle de qué tipo de obsequio se trata.

Este módulo será opcional y podrá activarse únicamente si el evento incluye este tipo de elementos promocionales.