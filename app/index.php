<?php
    session_start();
    if(!isset($_SESSION["nombre"])){
    header("Location: ../app/sesion.html");
  }
  
?>
<?php
        $uri = getenv("MONGODB_URI");
        if (!$uri) {
            echo("no hay URI");
            throw new RuntimeException("Falta MONGODB_URI");
        }
        
        $manager = new MongoDB\Driver\Manager($uri);
        $command = new MongoDB\Driver\Command(['ping'=> 1]);
        $manager->executeCommand('admin', $command);
        $postBody = json_decode(file_get_contents("php://input"), true);
        $bulk = new MongoDB\Driver\BulkWrite;
        $query = new MongoDB\Driver\Query([],['project'=> ['nombre'=> "fuente"]]);
        
?>
<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Gestor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel='stylesheet' href='/css/style.css'>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">MultiTablero</a>
                <!-- Button trigger modal -->
            <a  data-bs-toggle="modal" data-bs-target="#exampleModal">
                <img src="/img/add_circle_24dp_000000_FILL0_wght400_GRAD0_opsz24.svg">
            </a>

            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Crear una tarea nueva</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Título</label>
                                <input type="text" class="form-control nuevotit" id="recipient-name">
                            </div>
                            <div class="mb-3">
                                <label for="message-text" class="col-form-label">Descripción</label>
                                <textarea class="form-control nuevadesc" id="message-text "></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary creatarea" data-bs-dismiss="modal" >Añadir</button>
                    </div>
                    </div>
                </div>
            </div>
            
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active guardabtn" aria-current="page" href="#">
                        <img src="/img/saveicon.svg">
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active enviar_btn" aria-current="page" href="#"  data-bs-toggle="modal" data-bs-target="#modal_compartir">
                        <img src="/img/send_icon.svg">
                    </a>
                    <!-- Modal -->
                    <div class="modal fade" id="modal_compartir" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Compartir tarea</h1>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="mb-3">
                                        <label for="recipient-name" class="col-form-label">Correo del usuario</label>
                                        <input type="email" class="form-control email_compartir". id="recipient-name">
                                    </div>
                                    <div class="mb-3">
                                        <label for="message-text" class="col-form-label">Tarjetas</label>
                                        <div class="lista_tarjetas_menu">

                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary no_compartir" data-bs-dismiss="modal">Cancelar</button>
                                <button type="button" class="btn btn-primary comparte_tarjeta" data-bs-dismiss="modal" >Añadir</button>
                            </div>
                            </div>
                        </div>
                    </div>
                </li>
                </ul>
                <!-- perfil para salir -->
                <div class="dropstart">
                    <a class="dropdown-toggle" id="icono-user" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="../img/icon-gris.jpg" >
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <form action="/php/salida_sesion.php" method="POST">
                                <button class="dropdown-item" type="submit">Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </div>
                
            </div>
        </nav>
    </header>
    <template class="plantilla-lista">
                        <div style="display: flex; flex-direction: row;">
                            <input type="checkbox">
                            <input type="name" placeholder="tarea" style="width: 100%; margin-left: 0.25rem;">
                        </div>
                    </template>
    <main>
        <article>
            
            <!-- Sección 1 -->
            <section id="idea">
                <h3>IDEA</h3><hr>
                <!-- Simple List -->
                <div class="columna columna-idea" data-estado="idea">
                    
                </div>
            </section>
            <!-- Sección 2 -->
            <section id="toDo">
                <h3>TO DO</h3><hr>
                
                <div class="columna columna-toDo" data-estado="toDo">
                    </div>
                </div>
            </section>
            <!-- Sección 3 -->
            <section id="doing">
                <h3>DOING</h3><hr>
                <div class="columna columna-doing" data-estado="doing">
                </div>
            </section>
            <!-- Sección 4 -->
            <section id="done">
                <h3>DONE</h3><hr>
                <div class="columna columna-done" data-estado="done">
                </div>
            </section>
        </article>
        
        <aside>
            <h3>Tableros</h3><hr>
            <ul class="list-group list-group-flush">
                <?php
                    //selecciona los id de los tablones del user
                    foreach(($_SESSION["tablones"]) as $id_tablon ){
                        //selecciona los tablenes mediante si id
                    $rows = $manager->executeQuery('gestorDB.tablon', $query);

                        foreach($rows as $r){
                        if (json_decode(json_encode($r),true)["_id"]==$id_tablon) {
                            print (
                            '<a class="list-group-item " href="#" data-id="'.$id_tablon.'">'
                                .json_decode(json_encode($r),true)["nombre"].
                            '</a>');
                        }
                        }
                        
                    }
                ?>
            </ul>

            <!--Crear un tablero nuevo-->
            <a data-bs-toggle="modal" data-bs-target="#modalTablero">
                <img src="/img/add_circle_24dp_000000_FILL0_wght400_GRAD0_opsz24.svg">
            </a>

            <!-- Modal -->
            <div class="modal fade" id="modalTablero" tabindex="-1" aria-labelledby="modalTableroLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalTableroLabel">Crear un tablón nuevo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Nombre tablón nuevo</label>
                                <input type="text" class="form-control titulo-tablon" id="recipient-name">
                            </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary creatablon" data-bs-dismiss="modal" >Añadir</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </aside>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
    <script src="/js/script.js"></script>


</body>
</html>