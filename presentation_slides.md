## 1. PLANTEAMIENTO DEL PROBLEMA

Pregunta problema:
¿Cómo agilizar el proceso para encontrar y contratar accesorios, repuestos o servicios relacionados con teléfonos Android, reduciendo tiempo, riesgo y fricción tanto para compradores como para vendedores?

Contexto y descripción:
- Muchas personas deben desplazarse o navegar por múltiples fuentes (tiendas físicas, redes, grupos) para encontrar repuestos o accesorios; proceso lento y poco centralizado.
- Vendedores (pequeñas tiendas/técnicos) tienen baja visibilidad y pocos recursos para publicar productos atractivamente.
- Falta de información completa (fotos, compatibilidad, stock) hace que usuarios descarten opciones válidas.
- Riesgo y comodidad: desplazamientos a zonas desconocidas sin suficiente información.

Efectos:
- Pérdida de oportunidades de venta.
- Consumidores frustrados y procesos de compra más largos.
- Necesidad de un canal digital que centralice ofertas, detalles técnicos y facilite la transacción.

---

## 2. JUSTIFICACIÓN

Por qué es importante:
- Digitalizar catálogos facilita búsqueda, comparación y decisión de compra.
- Mejora visibilidad de comercios y técnicos locales.
- Reduce tiempos y costes; aumenta la seguridad al permitir revisar info antes de desplazarse.
- Académicamente, integra PHP/MySQL/JS y herramientas Python, útil para demostrar competencias.

Beneficios esperados:
- Ahorro de tiempo para usuarios.
- Aumento de alcance y ventas para comercios.
- Datos centralizados para análisis y mejora continua.

---

## 3. OBJETIVOS

### 3.1 Objetivo general
Desarrollar una plataforma web (Celuflah) para buscar, visualizar y adquirir accesorios y repuestos para Android de forma eficiente, segura y accesible.

### 3.2 Objetivos específicos
- Optimizar búsqueda mediante filtros (categoría, marca, precio).
- Facilitar flujo de venta y gestión de inventario para comercios.
- Proveer fichas detalladas (imágenes, compatibilidad, stock, precio).
- Implementar checkout básico y registro de pedidos.
- Incluir herramientas para poblar catálogo (CSV / scraping).
- Aplicar buenas prácticas de seguridad (escape, configuración de BD).

---

## 4. POBLACIÓN

Población objetivo:
- Usuarios finales: personas con Android (jóvenes, técnicos, usuarios habituales).
- Proveedores: tiendas y técnicos locales.
- Alcance inicial: mercado local (ciudad/barrio) con posible escalado.

Muestra para pruebas piloto:
- Tamaño objetivo: 10–30 usuarios.
- Segmentación: edad, frecuencia de búsqueda, confianza en compras en línea.

---

## 5. DELIMITACIÓN TÉCNICA

### 5.1 Delimitación espacial
- Implementación y pruebas iniciales en el municipio elegido (ej. Soledad, Atlántico).
- Entrega y demo local (localhost / red local con XAMPP).

### 5.2 Delimitación temporal
- Análisis y diseño: 2 semanas.
- Implementación MVP: 4–6 semanas.
- Pruebas y ajustes: 2 semanas.
- Entrega final y documentación: 1 semana.

---

## 6. MARCO DE REFERENCIA

- Existen marketplaces (ej. MercadoLibre) que muestran la necesidad de filtros, fotos y reseñas.
- Soluciones exitosas: catálogo estructurado, filtros eficientes, fichas con imágenes y disponibilidad en tiempo real, procesos de pago/contacto claros.

Tendencias:
- Uso creciente de móviles para compras.
- Importancia de imágenes optimizadas y compatibilidad por modelo.

Modelos de negocio:
- Comisiones por venta, anuncios destacados, planes para comercios.

---

## 7. MARCO TEÓRICO

### 7.1 Desarrollos tecnológicos
- Arquitectura cliente-servidor con HTML generado en servidor (PHP).
- BD relacional (MySQL) para productos, usuarios y pedidos.
- JavaScript para interacción y AJAX a loaders.
- Python (pandas) para importar datos desde CSV.

### 7.2 Procesos administrativos
- Gestión de inventario por vendedor (alta/edición/baja).
- Flujo comercial: selección → carrito → confirmación → gestión envío.
- Registro y gestión de órdenes por administrador.

---

## 8. MARCO LEGAL

- Obligaciones de comercio electrónico: info veraz sobre productos, precios, impuestos y condiciones.
- Protección al consumidor: devoluciones, garantías y resolución de disputas.
- Legislación de datos personales: consentimiento y almacenamiento seguro (cumplir normativa local).
- Recomendación: usar HTTPS en producción, avisos de privacidad y términos visibles.

---

## 9. METODOLOGÍA

Enfoque: metodología ágil ligera (iterativa) en fases:
1. Análisis y requisitos: encuestas y definición de funcionalidades mínimas.
2. Diseño: esquema BD, pantallas y flujo.
3. Implementación: desarrollo MVP (login, carrito, checkout).
4. Pruebas: funcionales y con usuarios.
5. Ajustes y documentación.

Técnicas: entrevistas, encuestas, pruebas de usabilidad (5–10 usuarios), control de versiones (Git), XAMPP para despliegue de prueba.

---

## 10. CUESTIONARIO (lista para aplicar a 10–30 participantes)

Instrucciones: presentar consentimiento informado al inicio. Respuestas cortas o seleccionar opción.

Consentimiento informado:
- Texto breve: "Acepto participar voluntariamente en esta encuesta sobre hábitos de búsqueda de repuestos y accesorios para celulares. Los datos serán usados solo con fines académicos y no identificativos." (Sí / No)

Preguntas (ordenadas, con tipo de respuesta):

1. ¿Has buscado alguna vez repuestos o accesorios para tu celular? (Sí / No)
2. ¿Dónde sueles buscar este tipo de productos? (multiselección)
    - Tiendas físicas
    - Redes sociales
    - Marketplaces (ej. MercadoLibre)
    - Recomendaciones de conocidos
    - Otro (especificar)
3. ¿Cuál es el factor más importante al elegir un producto? (selección única)
    - Precio
    - Compatibilidad
    - Calidad
    - Garantía
    - Tiempo de entrega
4. ¿Cuánto tiempo sueles dedicar a encontrar el producto? (selección)
    - Menos de 1 día
    - 1–3 días
    - 1 semana
    - Más de 1 semana
5. ¿Usarías una web que centralice ofertas locales con filtros por modelo y precio? (Sí / No / Tal vez)
6. ¿Qué información consideras imprescindible en la ficha de producto? (multiselección)
    - Imágenes
    - Precio
    - Stock/disponibilidad
    - Compatibilidad por modelo
    - Condiciones de venta/garantía
    - Métodos de contacto
7. ¿Qué tan confiable consideras comprar repuestos en redes sociales/locales sin ficha detallada? (escala 1–5)
8. ¿Preferirías contacto directo con el vendedor o comprar online con pago integrado? (selección)
    - Contacto directo (mensaje/llamada)
    - Compra online (pago integrado)
    - Indiferente
9. ¿Qué dispositivos usas para buscar productos? (multiselección)
    - Smartphone
    - Computador de escritorio/portátil
    - Tablet
10. Datos demográficos (opcionales):
     - Edad:
     - Barrio/municipio:
     - Frecuencia de compra de repuestos (Nunca / Rara vez / Algunas veces / Frecuente)

Sugerencia de presentación de resultados:
- Tablas simples por pregunta y gráficos de barras/pastel.
- Ejemplo de resumen (muestra = 12): "¿Has buscado repuestos alguna vez?: 10/12 → 83.3%".

---

## 11. REQUERIMIENTOS

Requerimientos funcionales
- RF1 — Catálogo con búsqueda y filtros (marca, categoría, precio).
- RF2 — Ficha de producto con imágenes, descripción, compatibilidad y stock.
- RF3 — Registro y login de usuarios (sesiones seguras).
- RF4 — Carrito y proceso de checkout (registro de pedido).
- RF5 — Panel administrativo para pedidos e inventario.
- RF6 — Script/endpoint para importar productos (CSV / Python).

Requerimientos no funcionales
- RNF1 — Responsive y compatible con navegadores modernos.
- RNF2 — Tiempo de carga razonable (optimizar imágenes).
- RNF3 — Seguridad básica: escape de salidas (htmlspecialchars), prepared statements, charset en conexión.
- RNF4 — Documentación mínima (README) para despliegue local con XAMPP.

Recursos técnicos
- XAMPP (Apache + MySQL), PHP 7.x/8.x, MySQL, editor de código.
- Para importación: Python 3.x, pandas, mysql-connector.

---

## 12. DIAGRAMA DE CASOS DE USO (página 31 — descripción)

Actores: Usuario (cliente), Vendedor, Administrador.

Casos de uso (resumen):
- Usuario: registrarse/login, buscar y filtrar, ver ficha, añadir al carrito, completar compra, ver historial.
- Vendedor: publicar/editar/eliminar producto, ver pedidos.
- Administrador: gestionar usuarios, revisar pedidos, reportes básicos.

Sugerencia: dibujar en draw.io y exportar PNG para incluir en la página 31.

---

## 13. BIBLIOGRAFÍA (página 32)

- PHP Group. (2025). PHP: Hypertext Preprocessor. https://www.php.net/manual
- Oracle / MySQL. (2025). MySQL Reference Manual. https://dev.mysql.com/doc/
- pandas development team. (2025). pandas. https://pandas.pydata.org/
- Documentación XAMPP / Apache / PDO / MySQL Connector.
- Recursos locales sobre comercio electrónico y protección al consumidor.

---

ANEXOS Y RECURSOS TÉCNICOS (opcional)
- setupsprint_ecommerce_website.sql — script SQL para crear tablas.
- scraping_products_data.py — script para importar CSV con pandas.
- requirements.txt — dependencias Python.
- includes/database.php — revisar y añadir charset=utf8mb4 en DSN.

-- Fin --
