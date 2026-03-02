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

 public function agregar(Bici $bici):bool{
        $nombre=$bici->getNombre();
        $precio=$bici->getPrecio();
        $electrica=$bici->getElectrica();
        $querySQL = "INSERT INTO bici (nombre, precio, electrica) VALUES ('{$nombre}',{$precio}, {$electrica})";
        return $this->conexion->exec($querySQL);} 
// public function editar(){
    
// }
// public function buscar(){
    
// }
public function eliminar($id){
    $query = "DELETE FROM bici where id = {$id}";
    return $this->conexion->exec($query);
}
public function agregar(Bici $bici){
    try{
        $querySQL = "INSERT INTO bici (nombre, precio, electrica) VALUES (:nombre, :precio, :electrica)";
        $resultado = $this->conexion->prepare($querySQL);
        $resultado->bindValue(':nombre', $bici->getNombre);
        $resultado->bindValue(':precio', $bici->getPrecio);
        $resultado->bindValue(':electrica', $bici->getElectrica);
        return $resultado->execute();
    }
    catch(PDOException $e){
        return false;
    }
}
}