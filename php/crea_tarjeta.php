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
                    "descripcion"=> $postBody['descripcion'],
                    "estado"=> $postBody['estado'],
                    "usuarios"=>[$_SESSION["_id"]],
                    "posicion"=>$postBody["posicion"],
                    "tareas"=> $postBody['tareas'],
                    "_id_tablon"=>$postBody['_id_tablon']
                    
                ];
                $bulk->insert($data);
                $resultado = $manager->executeBulkWrite(
                    "gestorDB.tarjeta",
                    $bulk
                );
                if($resultado->getInsertedCount() !== 1){
			        throw new RuntimeException("Error al insertar datos");
		        }
                $bulk_tablon = new MongoDB\Driver\BulkWrite();
                //añadir tarea al tablon
                $tablonesDB = $manager->executeQuery('gestorDB.tablon', $query);
                foreach($tablonesDB as $tablon){
                        //encontrar tablón en lista
                        if(json_decode(json_encode($tablon),true)["_id"]==$postBody["_id_tablon"]){
                            $tablon_encontrado=(json_decode(json_encode($tablon),true)["tarjetas"]);
                            //incorporar id carta
                    
                            array_push($tablon_encontrado,$postBody["_id"]);
                            //actualizar
                            $bulk_tablon->update(["_id"=>$postBody["_id_tablon"]],['$set'=>['tarjetas'=>$tablon_encontrado]]);
                            //subir
                            $resultado = $manager->executeBulkWrite(
                                "gestorDB.tablon",
                                $bulk_tablon
                            );
                        }
                }

            /*} catch (Throwable $e) {
                http_response_code(500);
                error_log('Error MongoDB: '. $e->getMessage());
                echo "ERROR DE CONEXIÓN";
            }*/
        }
    }

?>
