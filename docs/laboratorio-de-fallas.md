# Laboratorio de fallas — U3S07

| # | Qué rompí | Lo que predije | Excepción y mensaje real | ¿El mensaje me orienta? |
| --- | --- | --- | --- | --- |
| 1 | La ruta del archivo, puse dato.json sin s | Que no iba a encontrar el archivo | Warning file_get_contents Failed to open stream + Fatal error json_decode bool given | Sí, me dice que no encontró el archivo |
| 2 | El JSON, borré una coma | Que el JSON iba a fallar y no iba a cargar nada | Warning foreach argument must be array, null given, página vacía | Más o menos, no dice en qué línea está el error |
| 3 | Un campo, borré stock de un libro | Que iba a faltar un dato al crear el Libro | Warning Undefined array key stock + Fatal error TypeError | Sí, me dice justo qué campo falta |
| 4 | La búsqueda, busqué id 9999 sin try/catch | Que iba a tronar porque no existe | Fatal error Uncaught OutOfBoundsException: No existe un libro con id 9999. | Sí, es el más claro de todos |
| 5 | Un tipo de dato, cambié precio a gratis | Que iba a fallar porque precio debe ser número | Fatal error Uncaught TypeError: must be of type float, string given | Sí, me dice que esperaba número y llegó texto |

**El más peligroso es el 2**, porque el JSON roto no te dice dónde está el error, solo te deja la página vacía y tienes que buscar la coma tú.