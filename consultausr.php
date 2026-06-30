<?php
  //Importa la conexion a la base de datos.
  include 'connection.php';

  //Consulta a SQL
  $sqlConsultaguitarra = $conexion -> query ("SELECT * FROM guitarras");
  $sqlConsultapedal = $conexion -> query ("SELECT * FROM pedales");
  //$sqlConsultatestdb = new mysqli($host, $user, $password, $database, 3307) -> query ("SELECT * FROM test");
  //$sqlConsultatestdb = new mysqli("localhost", "Stevie", "th3b3stbluesm4n", "guitarstar", 3307) -> query ("SELECT * FROM test");
  
  //Verifica errores
  if($sqlConsultaguitarra === false || $sqlConsultapedal === false)
  {
    die("Error de consulta SQL: ". $conexion->error);
  }


  if($sqlConsultaguitarra -> num_rows === 0)
    {
      echo "No se encontraron resultados en la tabla 'guitarras'";
    }

  if($sqlConsultapedal -> num_rows === 0)
    {
      echo "No se encontraron resultados en la tabla 'pedales'";
    }
  else
  {
    
        //echo"ID: ". $fila["id"] . " -Nombre: ". $fila["Nombre"] . " -Precio: " . $fila["Precio"] . "<br>";
        ?>

        <table border="2">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
          </tr>
          <?php while($fila = $sqlConsultaguitarra -> fetch_assoc()){ ?>
          <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["Nombre"]; ?></td>
            <td><?php echo $fila["Precio"]; ?></td>
          </tr>
          <?php } ?>
        </table>

        <table border="2">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
          </tr>
          <?php while($fila = $sqlConsultapedal -> fetch_assoc()){ ?>
          <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["Nombre"]; ?></td>
            <td><?php echo $fila["Precio"]; ?></td>
          </tr>
          <?php } ?>
        </table>

        <?php
}
  //Consulta a SQL

?>