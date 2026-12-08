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
    $postBody = json_decode(file_get_contents("php://input"), true);
    //Buscar en la BD
    $rows = $manager->executeQuery('gestorDB.user', $query);
    foreach($rows as $r){
        //Encontrar usuario
        if(json_decode(json_encode($r),true)["_id"]==$_SESSION["_id"]){
            try {
                $bulk = new MongoDB\Driver\BulkWrite();
                $bulk_user = new MongoDB\Driver\BulkWrite();
                //datos que añadir a la base del tablón
                $data=[
                    "_id"=> $postBody["_id"],
                    "nombre"=> $postBody["nombre"],
                    "creador"=> $_SESSION["_id"],
                    "usuarios"=> [$_SESSION["_id"]],
                    "tarjetas"=>[]
                ];
                $bulk->insert($data);
                $resultado = $manager->executeBulkWrite(
                    "gestorDB.tablon",
                    $bulk
                );
                array_push($_SESSION['tablones'],$postBody["_id"]);
                $bulk_user->update(['_id'=>$_SESSION['_id']],['$set'=>['tablones'=> $_SESSION['tablones']]]);
                $resultado2 = $manager->executeBulkWrite(
                    "gestorDB.user",
                    $bulk_user
                );

            } catch (Throwable $e) {
                http_response_code(500);
                error_log('Error MongoDB: '. $e->getMessage());
                echo "ERROR DE CONEXIÓN";
            }
        }
    }

?>
