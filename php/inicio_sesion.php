<?php
    // session_start();

    $nombre_inicio =$_POST['nombreinicio'];
    $password_inicio =$_POST['passwordinicio'];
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

    $data = [
        "nombre" => $nombre_inicio,
        "password" => $password_inicio
    ];
    $encontrado = false;
    $rows = $manager->executeQuery('gestorDB.user', $query);
            foreach($rows as $r){
                if (json_decode(json_encode($r),true)["nombre"]==$data['nombre'] &&  json_decode(json_encode($r),true)["password"]==$data['password']) {
                    $encontrado=true;
                    session_start();
                    $_SESSION["_id"]=json_decode(json_encode($r),true)["_id"];
                    $_SESSION["nombre"]=json_decode(json_encode($r),true)["nombre"];
                    $_SESSION["email"]=json_decode(json_encode($r),true)["email"];
                    $_SESSION["password"]=json_decode(json_encode($r),true)["password"];
                    $_SESSION["tablones"]=json_decode(json_encode($r),true)["tablones"];
                    header("Location: ../app/index.php");
                }
            }
    if($encontrado==false){echo 'Se han introducido datos incorrectos';
        echo "<script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>";
        echo "<script>async function a(){await swal('has introducido mal los datos');window.location.href='/app/sesion.html';}a();</script>";
    }
    exit();
?>