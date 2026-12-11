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
        //Encontrar usuario existe
        if(json_decode(json_encode($r),true)["email"]==$postBody["email"]){
            //try {
                $bulk_user = new MongoDB\Driver\BulkWrite();
                $tablones_user=json_decode(json_encode($r),true)["tablones"];
                array_push($tablones_user,$postBody["tablon"]);
                $bulk_user->update(['_id'=>json_decode(json_encode($r),true)["_id"]],['$set'=>['tablones'=>$tablones_user]]);
                $resultado = $manager->executeBulkWrite(
                    "gestorDB.user",
                    $bulk_user
                );
                $nuevos_usuarios= array();
                $bulk = new MongoDB\Driver\BulkWrite();
                //datos que añadir a la base del tablón     
                $rows_tablon= $manager->executeQuery('gestorDB.tablon', $query);
                foreach($rows_tablon as $r_tablon){
                    if(json_decode(json_encode($r_tablon),true)["_id"]==$postBody["tablon"]){
                    $nuevos_usuarios=json_decode(json_encode($r_tablon),true)["usuarios"];
                    //usuario se añade a la lista de personas que la pueden ver
                    array_push($nuevos_usuarios,json_decode(json_encode($r),true)["_id"]);
                    }
                }
                $bulk->update(['_id'=>$postBody['tablon']],['$set'=>['usuarios'=>$nuevos_usuarios]]);
                $resultado = $manager->executeBulkWrite(
                    "gestorDB.tablon",
                    $bulk
                ); 
                $nuevos_usuarios= array();
                //datos que añadir a la base del tablón     
                $rows_tarjeta= $manager->executeQuery('gestorDB.tarjeta', $query);
                foreach($rows_tarjeta as $r_tarjeta){
                    foreach($postBody["cartas"] as $cartas_body){
                        if($cartas_body==json_decode(json_encode($r_tarjeta),true)["_id"]){
                            $bulk2 = new MongoDB\Driver\BulkWrite();
                            $nuevos_usuarios=json_decode(json_encode($r),true)["usuarios"];
                                //usuario se añade a la lista de personas que la pueden ver
                            array_push($nuevos_usuarios,json_decode(json_encode($r),true)["_id"]);
                            $bulk2->update(['_id'=>json_decode(json_encode($r_tarjeta),true)["_id"]],['$set'=>['usuarios'=>$nuevos_usuarios]]);
                                $resultado = $manager->executeBulkWrite(
                                    "gestorDB.tarjeta",
                                    $bulk2
                                );
                        }
                    }
                    
                }
                 
            // } catch (Throwable $e) {
            //     http_response_code(500);
            //     error_log('Error MongoDB: '. $e->getMessage());
            //     echo "ERROR DE CONEXIÓN";
            // }
        }
    }

?>
