<?php
class GestorSQL extends Connection{

    function __construct(){
        parent::__construct();
    }
public function listar(){
    $listado = [];
    $query = 'SELECT * from bici';
    $stmt = $this->conexion->query($query);
    while ($value = $stmt->fetch(PDO::FETCH_ASSOC)){
        $bici = new Bici($value['nombre'], $value['precio'], $value['electrica'], $value['id']);
        $listado[] = $bici;
    }
    return $listado;
}
public function eliminar($id){
    $query = "DELETE FROM bici where id = {$id}";
    $resultado = $this->conexion->prepare($query);
    $resultado->bindValue("id", $id);
    return $this->conexion->exec($query);
}
public function agregar(Bici $bici){
    try{
        $querySQL = "INSERT INTO bici (nombre, precio, electrica) VALUES (:nombre, :precio, :electrica)";
        $resultado = $this->conexion->prepare($querySQL);
        $resultado->bindValue(':nombre', $bici->getNombre());
        $resultado->bindValue(':precio', $bici->getPrecio());
        $resultado->bindValue(':electrica', $bici->getElectrica());
        return $resultado->execute();
    }
    catch(PDOException $e){
        return false;
    }
}
public function buscar($id){
    try{
        $SQL = "SELECT * FROM bici where id = :id";
        $resultado = $this->conexion->prepare($SQL);
        $resultado->bindValue(":id", $id);
        $resultado->execute();
        while ($value = $resultado->fetch(PDO::FETCH_ASSOC)){
            $bici = new Bici($value['id'], $value['nombre'],$value['precio'], $value['electrica']);
        }
        return $bici;
    }catch(PDOException $e){
        echo "ID no encontrado " . $e->getMessage();
    }
}
public function actualizar($id, $nombre, $precio, $electrica){
    try{
    $SQL = "UPDATE bici SET nombre = :nombre, precio = :precio, electrica = :electrica where id = :id";
    $resultado = $this->conexion->prepare($SQL);
    $resultado->bindValue(":id", $id);
    $resultado->bindValue(":nombre", $nombre);
    $resultado->bindValue(":precio", $precio);
    $resultado->bindValue(":electrica", $electrica);
    $resultado->execute();
    }
    catch(PDOException $e){
        echo "Error al actualizar " . $e->getMessage();
        return false;
    }

}
}