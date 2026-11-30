
# Práctica A - Componentes Reutilizables en PHP

## Datos del estudiante

- Nombre: Abraham Ramos Lozano
- Carrera: Ingeniería en Sistemas Computacionales
- Institución: Instituto Tecnológico de Milpa Alta
- Asignatura: Programación Web (AEB-1055)
- Unidad 4: Programación del lado del servidor

## Objetivo

Desarrollar componentes reutilizables mediante programación
orientada a objetos en PHP, aplicando validación de datos,
generación dinámica de formularios y plantillas HTML.

## Tecnologías utilizadas

- PHP 8
- HTML5
- CSS
- XAMPP
- Apache
- Visual Studio Code

## Estructura del proyecto

- src/
  - Validador.php
  - FormBuilder.php
- templates/
  - header.php
  - footer.php
- demo_registro.php
- README.md

## Clase Validador

Contiene métodos estáticos para validar y sanitizar datos.

| Método | Descripción |
|---|---|
| limpiarTexto() | Limpia espacios y protege la salida HTML. |
| esRequerido() | Comprueba que un campo no esté vacío. |
| longitudValida() | Valida la longitud de un texto. |
| esCorreoValido() | Verifica el formato del correo. |
| esEnteroEnRango() | Valida números enteros dentro de un rango. |

## Clase FormBuilder

Permite generar controles HTML dinámicamente.

| Método | Descripción |
|---|---|
| input() | Genera campos de entrada. |
| select() | Genera listas desplegables. |
| renderError() | Muestra errores de validación. |

## Funcionalidades

- Validación del lado del servidor.
- Generación dinámica de formularios.
- Conservación de datos ante errores.
- Manejo de sesiones.
- Plantillas reutilizables.
- Protección de salidas HTML contra XSS.

## Requisitos

- PHP 8.1 o superior.
- Extensión mbstring habilitada.
- Servidor Apache.

## Instrucciones de ejecución

1. Instalar XAMPP.
2. Copiar el proyecto en la carpeta htdocs.
3. Iniciar Apache.
4. Abrir la siguiente dirección en el navegador:

http://localhost/practica_a_componentes/demo_registro.php

## Pruebas realizadas

- Validación de campos vacíos.
- Validación de datos incorrectos.
- Validación de datos correctos.

## Conclusión

La implementación de componentes reutilizables permite
reducir la duplicación de código, facilitar el mantenimiento
y mejorar la organización de las aplicaciones web
desarrolladas mediante PHP.
