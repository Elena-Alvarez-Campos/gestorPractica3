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
    $rows = $manager->executeQuery('gestorDB.user', $query);
    $postBody = json_decode(file_get_contents("php://input"), true);

    foreach($rows as $r){
        //Encontrar usuario
        if(json_decode(json_encode($r),true)["_id"]==$_SESSION["_id"]){
            //try {
                $bulk = new MongoDB\Driver\BulkWrite();
                //datos que añadir a la base del tablón
                $data=[
                    "_id"=> $postBody['_id'],
                    "titulo"=>$postBody['titulo'],
                    'descripcion'=> $postBody['descripcion'],
                    'estado'=> $postBody['estado'],
                    'posicion'=>$postBody['posicion'],
                    'tareas'=> $postBody['tareas'],
                    '_id_tablon'=>'1a'
                    
                ];
                $bulk->update(['_id'=>$postBody['_id']],['$set'=>['titulo'=>$postBody['titulo']]]);
                $bulk->update(['_id'=>$postBody['_id']],['$set'=>['descripcion'=> $postBody['descripcion']]]);
                $bulk->update(['_id'=>$postBody['_id']],['$set'=>['estado'=> $postBody['estado']]]);
                $bulk->update(['_id'=>$postBody['_id']],['$set'=>['posicion'=>$postBody['posicion']]]);
                $bulk->update(['_id'=>$postBody['_id']],['$set'=>['tareas'=> $postBody['tareas']]]);
                $resultado = $manager->executeBulkWrite(
                    "gestorDB.tarjeta",
                    $bulk
                ); 
		        echo "Documentos modificados: " . $resultado->getModifiedCount();

            // } catch (Throwable $e) {
            //     http_response_code(500);
            //     error_log('Error MongoDB: '. $e->getMessage());
            //     echo "ERROR DE CONEXIÓN";
            // }
        }
    }

?>
