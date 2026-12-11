<?php
    $datos=array();

    session_start();
    $uri = getenv("MONGODB_URI");
    if (!$uri) {
        echo("no hay URI");
        throw new RuntimeException("Falta MONGODB_URI");
    }
    $manager = new MongoDB\Driver\Manager($uri);
        $command = new MongoDB\Driver\Command(['ping'=> 1]);

        $manager->executeCommand('admin', $command);
        $query = new MongoDB\Driver\Query([],['project'=> []]);
    $rows = $manager->executeQuery('gestorDB.tarjeta', $query);
    //Buscar en la BD las tarjetas que pertenezcan a ese tablon
    $_id_tablon=$_GET['id_tablon'];
    foreach($rows as $r){
        if($_id_tablon==json_decode(json_encode($r),true)["_id_tablon"]){
            //al encontrar la tarjeta, comprueba que el usuario tiene acceso a ella
            $encontrado=false;
            foreach(json_decode(json_encode($r),true)["usuarios"] as $user){
                if($user==$_SESSION["_id"]){
                    $encontrado=true;
                }
            }
            if($encontrado==true){
            $datos_tarjeta=array(
                "_id"=>json_decode(json_encode($r),true)["_id"],
                "titulo"=>json_decode(json_encode($r),true)["titulo"],
                "descripcion"=>json_decode(json_encode($r),true)["descripcion"],
                "estado"=>json_decode(json_encode($r),true)["estado"],
                "posicion"=>json_decode(json_encode($r),true)["posicion"],
                "tareas"=>json_decode(json_encode($r),true)["tareas"],
            );
            array_push($datos,$datos_tarjeta);
            }else{
                continue;
            }
        }
    }
    echo(json_encode($datos));

?>