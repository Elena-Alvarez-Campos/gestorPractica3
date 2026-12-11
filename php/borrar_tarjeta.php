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
                $bulk = new MongoDB\Driver\BulkWrite();
                $bulk->delete(['_id'=>$postBody['_id']],['limit'=>0]);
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
