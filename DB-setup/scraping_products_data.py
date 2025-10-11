import pandas as pd
import mysql.connector

# 1. Leer archivo CSV
# Asegúrate de que la ruta del archivo sea correcta
csv_file = "C:\\ecomerce_catalogo\\Formatcatalogo.csv"
df = pd.read_csv(csv_file, encoding='latin1', sep=';')

# 2. Mostrar para verificar
print("Vista previa del CSV:")
print(df.head())

# 3. Conexión a la base de datos MySQL
cnx = mysql.connector.connect(
    host="localhost",
    port=3306,
    user="root",
    password="",
    database="setupsprint_ecommerce_website"
)
cursor = cnx.cursor()

# 4. Query de inserción
insert_query = """
INSERT INTO product 
(ProductName, Description, Category, SupplierID, OldPrice, SpecialPrice, 
QuantityInStock, DateAdded, Discount, ImageURL, Rating, Status)
VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
"""

# 5. Insertar productos uno por uno
count = 0
for _, row in df.iterrows():
    values = (
        row['ProductName'],
        row['Description'],
        row['Category'],
        int(row['SupplierID']),
        float(row['OldPrice']),
        float(row['SpecialPrice']),
        int(row['QuantityInStock']),
        str(row['DateAdded']),
        str(row['Discount']),
        row['ImageURL'],
        float(row['Rating']),
        row['Status']
    )
    cursor.execute(insert_query, values)
    count += 1

cnx.commit()
cursor.close()
cnx.close()

print(f"\n {count} productos cargados correctamente desde el CSV.")
