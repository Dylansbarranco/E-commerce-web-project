## Instructivo: Cómo ejecutar el proyecto paso a paso 📝
Asegúrate de que tu PC cumpla con los siguientes requisitos antes de iniciar:

### Requisitos previos

- **Sistema operativo:** Windows 10/11, macOS, o Linux.
- **RAM:** Mínimo 4GB recomendados.
- **Python:** Versión 3.8 o superior instalada.  
   Descárgalo desde [python.org](https://www.python.org/downloads/).
- **XAMPP:** Instalado y funcionando.  
   Descárgalo desde [apachefriends.org](https://www.apachefriends.org/download.html).
- **Navegador web:** Chrome, Firefox, Edge, etc.
- **Git:** (Opcional) Para clonar el repositorio.  
   Descárgalo desde [git-scm.com](https://git-scm.com/downloads).

### 1. Instala XAMPP

- Descarga e instala XAMPP según tu sistema operativo.
- Abre el panel de control de XAMPP.

### 2. Instala Python y dependencias

- Instala Python si no lo tienes.
- Abre una terminal y navega a la carpeta raíz del proyecto.
- Instala todas las dependencias usando el archivo `requirements.txt`:
   ```bash
   pip install -r requirements.txt
   ```
   Esto instalará automáticamente todos los paquetes necesarios para el proyecto.

### 3. Clona o copia el repositorio

- Copia el proyecto en la carpeta `htdocs` de XAMPP.  
   Ejemplo en Windows:
   ```
   C:\xampp\htdocs\E-commerce-web-project
   ```

### 4. Inicia los servicios

- Desde el panel de XAMPP, inicia **Apache** y **MySQL**.
- Si MySQL usa un puerto diferente al predeterminado, actualiza el número de puerto en:
   - `includes/database.php`
   - `DB-setup/scraping_products_data.py`

### 5. Configura la base de datos

- Abre [phpMyAdmin](http://localhost/phpmyadmin/) en tu navegador.
- Crea una base de datos llamada:
   ```
   setupsprint_ecommerce_website
   ```
- Importa las tablas ejecutando las consultas SQL del archivo:
   ```
   DB-setup/setupsprint_ecommerce_website.sql
   ```
- Para cargar los productos:
   - Coloca el archivo `catalogo.csv` en la ruta:
      ```
      c/ecomerce_catalogo/catalogo.csv
      ```
   - Ejecuta el script Python:
      ```bash
      python DB-setup/scraping_products_data.py
      ```
      Este script extraerá los datos del CSV y los insertará en la base de datos.

### 6. Accede al sitio web

- Abre tu navegador y visita:
   ```
   http://localhost/E-commerce-web-project/homePage.php
   ```
- ¡Listo! Ya puedes explorar y probar todas las funcionalidades del sitio.

***

Si tienes dudas o problemas, revisa la configuración de XAMPP, los permisos de archivos, la instalación de Python y la conexión a la base de datos.
