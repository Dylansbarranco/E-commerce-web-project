## Instructivo: Cómo ejecutar el proyecto paso a paso 📝
Asegúrate de que tu PC cumpla con los siguientes requisitos antes de iniciar:

### Requisitos previos

- **Sistema operativo:** Windows 10/11, macOS o Linux.  
- **RAM:** Mínimo 4 GB (recomendado 8 GB para pruebas más fluidas).  
- **Python:** Versión 3.8 o superior instalada.  
   Descárgalo desde https://www.python.org/downloads/.  
- **XAMPP:** Instalado y funcionando.  
   Descárgalo desde https://www.apachefriends.org/download.html.  
- **Navegador web:** Chrome, Firefox, Edge, etc.  
- **Git:** (Opcional) Para clonar el repositorio.  
   Descárgalo desde https://git-scm.com/downloads.

---

### 1. Instala XAMPP

- Descarga e instala XAMPP según tu sistema operativo.
- Abre el panel de control de XAMPP.

---

### 2. Instala Python y dependencias

- Instala Python si no lo tienes.
- Abre una terminal y navega a la carpeta raíz del proyecto.
- Instala las dependencias usando `requirements.txt`:
```bash
pip install -r requirements.txt
```
Esto instalará los paquetes necesarios para los scripts en `DB-setup/`.

---

### 3. Clona o copia el repositorio

- Copia el proyecto en la carpeta `htdocs` de XAMPP.  
   Ejemplo en Windows:
```
C:\xampp\htdocs\E-commerce-web-project
```

- (Opcional) Si usas Git:
```bash
git clone <url-del-repositorio> C:\xampp\htdocs\E-commerce-web-project
```

---

### 4. Inicia los servicios

- Desde el panel de XAMPP, inicia **Apache** y **MySQL**.
- Si MySQL usa un puerto distinto al predeterminado (3306), actualiza el puerto en:
   - `includes/database.php`
   - `DB-setup/scraping_products_data.py`

---

### 5. Configura la base de datos

- Abre phpMyAdmin en: http://localhost/phpmyadmin/
- Crea una base de datos llamada:
```
setupsprint_ecommerce_website
```
- Importa las tablas ejecutando las consultas SQL desde:
```
DB-setup/setupsprint_ecommerce_website.sql
```

- Para cargar productos desde CSV:
   - Coloca el archivo `catalogo.csv` en una ruta accesible, por ejemplo:
```
C:\ecommerce_catalogo\catalogo.csv
```
   - Ejecuta el script Python para insertar los datos en la base de datos:
```bash
python DB-setup/scraping_products_data.py
```
   - El script leerá el CSV y hará INSERTs en la tabla `product`. Ajusta rutas y credenciales si fuera necesario.

---

### 6. Accede al sitio web

- Abre tu navegador y visita:
```
http://localhost/E-commerce-web-project/homePage.php
```
- Navega por la tienda, prueba login, añadir al carrito y checkout.

---

Si surgen errores comunes: revisa credenciales y host/puerto en `includes/database.php`, permisos de archivos, que Apache y MySQL estén corriendo y que el CSV tenga el formato esperado.

***

## Diagramas pertinentes

A continuación se incluyen diagramas en formato Mermaid (y un árbol de carpetas). Si el visor no renderiza Mermaid, el árbol y la explicación siguen siendo legibles como texto.

### 1) Diagrama de arquitectura (flujo general)
```mermaid
flowchart LR
    Browser[Cliente (Navegador)]
    Browser -->|HTTP / HTTPS| Apache[Servidor Apache (PHP)]
    Apache --> PHP[Archivos PHP (pages/, config/, loaders/)]
    PHP -->|PDO| MySQL[(MySQL)]
    PHP --> Assets[assets (css, js, images)]
    Browser -->|fetch/AJAX| Loaders[loaders/ (cartItemsLoader, shopProductLoader)]
    Loaders --> PHP
    Python[Scripts Python (DB-setup)]
    Python -->|conexión MySQL| MySQL
```

### 2) Estructura de carpetas (resumen)
```
E-commerce-web-project/
├─ homePage.php
├─ README.md
├─ requirements.txt
├─ admin/
├─ assets/
│  ├─ css/
│  ├─ js/
│  └─ images/
├─ config/
├─ includes/
│  ├─ database.php
│  ├─ header.php
│  └─ footer.php
├─ loaders/
├─ pages/
├─ DB-setup/
│  ├─ setupsprint_ecommerce_website.sql
│  └─ scraping_products_data.py
└─ images/
```

### 3) Diagrama ER (tablas principales)
```mermaid
erDiagram
    USERS {
         int id PK
         varchar name
         varchar email
         varchar password
    }
    PRODUCT {
         int id PK
         varchar name
         decimal price
         varchar image
         int category_id FK
    }
    CATEGORY {
         int id PK
         varchar name
    }
    ORDER {
         int id PK
         int user_id FK
         datetime created_at
         decimal total
         varchar status
    }
    ORDER_ITEM {
         int id PK
         int order_id FK
         int product_id FK
         int quantity
         decimal unit_price
    }

    USERS ||--o{ ORDER : places
    ORDER ||--o{ ORDER_ITEM : contains
    PRODUCT ||--o{ ORDER_ITEM : "referenced by"
    CATEGORY ||--o{ PRODUCT : classifies
```

### 4) Diagrama de secuencia (añadir producto al carrito)
```mermaid
sequenceDiagram
    participant U as Usuario
    participant B as Navegador
    participant S as Servidor (PHP)
    participant DB as MySQL

    U->>B: Clic "Añadir al carrito"
    B->>S: POST /config/add_to_cart.php (AJAX)
    S->>DB: INSERT/UPDATE en tabla cart/order_items
    DB-->>S: Resultado (OK / error)
    S-->>B: JSON { success: true, cartCount: N }
    B-->>U: Actualiza contador UI y muestra feedback
```

Si quieres, puedo generar PNG/SVG exportables de estos diagramas o preparar versiones simplificadas para diapositivas.