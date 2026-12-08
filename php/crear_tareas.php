<?php
    session_start();
    $uri = getenv("MONGODB_URI");
    if (!$uri) {
        echo("no hay URI");
        throw new RuntimeException("Falta MONGODB_URI");
    }
    $manager = new MongoDB\Driver\Manager($uri);
        $command = new MongoDB\Driver\Command(['ping'=> 1]);

        $manager->executeCommand('admin', $command);
        $query = new MongoDB\Driver\Query([],['project'=> ['nombre'=> "fuente"]]);
    //Buscar en la BD
    $rows = $manager->executeQuery('gestorDB.tarjeta', $query);
    $postBody = json_decode(file_get_contents("php://input"), true);

    foreach($rows as $r){
        //Encontrar usuario
        if(json_decode(json_encode($r),true)["_id"]==$postBody["_id"]){
            
                $bulk = new MongoDB\Driver\BulkWrite();
                //datos que añadir a la base del tablón
                $tareas_actualizada=(json_decode(json_encode($r),true)["tareas"]);
                array_push($tareas_actualizada,$postBody["tarea"]);
                print_r($tareas_actualizada);
                $bulk->update(["_id"=>$postBody["_id"]],['$set'=>['tareas'=>$tareas_actualizada]]);
                $resultado = $manager->executeBulkWrite(
                    "gestorDB.tarjeta",
                    $bulk
                );
                
                if($resultado->getInsertedCount() !== 1){
			        throw new RuntimeException("Error al insertar datos");
		        }

        }
    }

?>
