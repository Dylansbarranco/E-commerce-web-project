<!DOCTYPE html>
<html lang="es">
<head>
  <link rel="stylesheet" href="admin.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Celuflah - Admin</title>
</head>
<body>

<nav>
  <div>
    <!-- SVG igual -->
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 260" width="180" height="47" style="vertical-align:middle;">
      <defs>
        <linearGradient id="boltGrad" x1="0" x2="1" y1="0" y2="1">
          <stop offset="0" stop-color="#00d4ff"/>
          <stop offset="0.5" stop-color="#00a8ff"/>
          <stop offset="1" stop-color="#004cff"/>
        </linearGradient>
        <filter id="softShadow" x="-50%" y="-50%" width="200%" height="200%">
          <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#000" flood-opacity="0.28"/>
        </filter>
      </defs>
      <text x="40" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="#0f1724">CELU</text>
      <text x="540" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="url(#boltGrad)">F</text>
      <text x="620" y="160" font-family="Montserrat, Arial, sans-serif" font-weight="800" font-size="120" fill="#0f1724">LASH</text>
      <g filter="url(#softShadow)" transform="translate(360,18) scale(1.05)">
        <path d="M68 12 L28 117 L60 117 L12 240 L132 112 L92 112 L136 12 Z"
              fill="url(#boltGrad)" stroke="#05224a" stroke-width="3" stroke-linejoin="round"/>
        <path d="M68 12 L55 40 L85 40 L58 104 L85 104 L45 200"
              fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
      </g>
      <text x="40" y="210" font-family="Montserrat, Arial, sans-serif" font-weight="500" font-size="18" fill="#374151">
        Accesorios y comunidad — CELUFLASH
      </text>
    </svg>
  </div>
  <div style="flex-basis: auto;">
    <form class="search-form">
      <input  type="text" class="search-input" placeholder="Buscar...">
      <button type="submit" class="submit-btn">Buscar</button>
    </form>
  </div>
</nav>

<div class="mpage">
  <div class="lfttable" >
    <div class="tablrow">
        <div class="tablecol"> <img src="../images/dashboard.png" >      </div>
        <div class="tablecol"> <a href="adminDashboard.php"> Panel </a>   </div>
    </div>
  <div class="tablrow">
    <div class="tablecol"> <img src="../images/costumers.png" >      </div>
    <div class="tablecol"> <a href="adminDashboard.php">Clientes   </a>   </div>
  </div>
  <div class="tablrow">
    <div class="tablecol"> <img src="../images/orders.png" >      </div>
    <div class="tablecol"><a href="adminOrders.php"> Pedidos  </a>    </div>
  </div>
  <div class="tablrow">
    <div class="tablecol"> <img src="../images/products.png" >      </div>
    <div class="tablecol"> <a href="adminDashboard.php">Productos   </a>   </div>
  </div>
  </div>
  
  <div class ="rgtcontent">
    <div class="tbl1">
      <div class="col1"> 
        <div class="ll">
          <img src="../images/reseau.png">
        </div>
        <div class="rr">
          <p>Ganancias Totales</p>
          <h1>$350.400 COP</h1>
        </div>
      </div>
      <div class="col1"> 
        <div class="ll">
          <img src="../images/money.png">
        </div>
        <div class="rr">
          <p>Este mes</p>
          <h1>$642.390 COP</h1>
        </div>
      </div>
      <div class="col2">
        <p>Ventas</p>
        <h1>$574.340 COP</h1>
        <div class="perc">
          <h3 id="a">+23% </h3>
          <h3 id="b"> desde el mes pasado </h3>
        </div>
      </div>
      <div class="col2">
        <p>Clientes</p>
        <h1>250</h1>
        <div class="perc">
          <h3 id="a">+15% </h3>
          <h3 id="b"> desde el mes pasado </h3>
        </div>
      </div>
      <div class="col2">
        <p>Pedidos este mes</p>
        <h1>125</h1>
        <div class="perc">
          <h3 id="a">+15% </h3>
          <h3 id="b"> desde el mes pasado </h3>
        </div>
      </div>
    </div>
    <div class="tbl2">
      <img src="../images/Earnings Chart.png" width='100%'>
    </div>
    <table class="tbl3">
      <th colspan="2">Productos más vendidos</th>
      <tr>
        <td>ASUS ROG Strix B550-F Gaming Motherboard</td>
        <td>70 ventas</td>
      </tr>
    </table>
  </div>
</div>

</body>
</html>
