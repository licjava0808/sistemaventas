<?php 

require_once "../modelos/categoria.php";

$categoria=new Categoria();


$idcategoria=isset($_POST["idcategoria"])? limpiarCadena($_POST["$idcategoria"]):"";

$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["$nombre"]):"";

$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["$descripcion"]):"";

//localhost.com?op=guardareditar

switch($_GET["op"]){
    case 'guardareditar':
        if(empty($idcategoria)){

            $respuesta=$categoria->insertar($nombre,$descripcion);
            echo $respuesta? 'Categoria registrada con exito!' : 'Categoria no se pudo registra!';
            
        }else{

            $respuesta = $categoria->editar($idcategoria,$nombre, $descripcion);
            echo $respuesta ? 'Categoria actualizada con exito!' : 'Categoria no se pudo actualizar!';
        }

    break;


    case 'desactivar':
        $respuesta = $categoria->desactivar($idcategoria);
        echo $respuesta ? 'Categoria desactivada con exito!' : 'Categoria no se pudo desactivar!';

    break;


    case 'activar':
        $respuesta = $categoria->activar($idcategoria);
        echo $respuesta ? 'Categoria activada con exito!' : 'Categoria no se pudo activar!';

    break;


    case 'mostrar':
        $respuesta=$categoria->mostrar($idcategoria);

        echo json_encode($respuesta);
        break;

    break;

    case 'listar':
        $respuesta=$categoria->listar();

        $data=Array();

        while($resp=$respuesta->fetch_object()){

            $data[]=array(
                "0"=>$resp->idcategoria,
                "1"=>$resp->nombre,
                "2"=>$resp->descripcion,
                "3"=>$resp->condicion,
            );
        }

        $result=array(

        "echo"=>1,
        "totalrecords"=>count($data),
        "iTotalDisplayRecords"=>count($data),
        "aaData"=>$data);

        echo json_encode($result);

    break;


}


?>