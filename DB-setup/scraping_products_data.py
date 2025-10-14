import pandas as pd
import mysql.connector
import os

# 1. Definir ruta del CSV
csv_file = "C:\\ecomerce_catalogo\\catalogo.csv"

# 2. Verificar si el archivo existe antes de leer
if not os.path.exists(csv_file):
    print(f"No se encontró el archivo CSV en la ruta: {csv_file}")
    print("Guarda el archivo 'catalogo.csv' en C:\\ecomerce_catalogo\\catalogo.csv y vuelve a ejecutar el programa.")
    exit()
else:
    print("Archivo encontrado, leyendo datos...")

# 3. Leer archivo CSV
df = pd.read_csv(csv_file, encoding='latin1', sep=';')

# 4. Mostrar vista previa
print("\nVista previa del CSV:")
print(df.head())

#  Función para limpiar precios y valores numéricos
def clean_float(value):
    try:
        # Convierte a string y elimina $, comas y espacios
        value = str(value).replace('$', '').replace(',', '').strip()
        # Si está vacío, devuelve 0.0
        return float(value) if value else 0.0
    except ValueError:
        return 0.0

def clean_int(value):
    try:
        return int(float(str(value).replace(',', '').strip()))
    except ValueError:
        return 0

# 5. Conexión a la base de datos MySQL
cnx = mysql.connector.connect(
    host="localhost",
    port=3306,
    user="root",
    password="",
    database="setupsprint_ecommerce_website"
)
cursor = cnx.cursor()

# 6. Query de inserción
insert_query = """
INSERT INTO product 
(ProductName, Description, Category, SupplierID, OldPrice, SpecialPrice, 
QuantityInStock, DateAdded, Discount, ImageURL, Rating, Status)
VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
"""

# 7. Insertar productos uno por uno
count = 0
for _, row in df.iterrows():
    values = (
        row.get('ProductName', ''),
        row.get('Description', ''),
        row.get('Category', ''),
        clean_int(row.get('SupplierID', 0)),
        clean_float(row.get('OldPrice', 0)),
        clean_float(row.get('SpecialPrice', 0)),
        clean_int(row.get('QuantityInStock', 0)),
        str(row.get('DateAdded', '')),
        str(row.get('Discount', '')),
        row.get('ImageURL', ''),
        clean_float(row.get('Rating', 0)),
        row.get('Status', '')
    )
    try:
        cursor.execute(insert_query, values)
        count += 1
    except Exception as e:
        print(f" Error insertando fila {count+1}: {e}")
        continue

cnx.commit()
cursor.close()
cnx.close()

print(f"\n {count} productos cargados correctamente desde el CSV.")
