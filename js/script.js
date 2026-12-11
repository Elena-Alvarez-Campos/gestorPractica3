let fases_cartas=[];

//drag and drop
document.querySelectorAll(".columna").forEach((columna)=>{
    new Sortable(columna, {
        group: "todo",
        // animation: 150,
        // draggable: "tarjeta",
        onEnd: () => {
            actualiza_lista_cartas()
            console.log("Post-orden:", fases_cartas);
        }
    });
});

let nueva = document.querySelector(".creatarea");
let btn_compartir=document.querySelector(".comparte_tarjeta");
let guardado_boton = document.querySelector(".guardabtn")
let nuevotablon = document.querySelector(".creatablon");

//FUNCIONES
function actualiza_lista_cartas(){
    fases_cartas=[];
            document.querySelectorAll(".columna").forEach((lista)=>{
                const estado = lista.dataset.estado;
                lista.querySelectorAll(".card").forEach((elemento, indice)=>{
                    fases_cartas.push({
                        id: elemento.dataset.id,
                        estado: estado,
                        posicion: indice
                    });
                });
            });
}
function crearcarta(){
    // document.querySelector(".columna-idea").innerHTML =
    //                 "<div class='card' draggable='true' data-id='2'>"+
    //                     "<h5 class='card-header'>Título 2</h5>"+
    //                     "<div class='card-body'>"+
    //                         "<p class='card-text'>Esta tarea está tareando como debería tarear</p>"+
    //                         "<a href='#' class='btn btn-danger borrar'>Borrar</a>"+
    //                     "</div>"+
    //                 "</div>"
    //coger otros elementos
    
    if((document.querySelector('article').dataset.id)==null){
        swal("NO SE HA SELECCIONADO NINGÚN TABLÓN","Crea y selecciona un tabón antes de nada",'error')
    }else{
        let titulo_content=document.querySelector(".nuevotit").value
        document.querySelector(".nuevotit").value="";
        let desc_content=document.querySelector(".nuevadesc").value
        document.querySelector(".nuevadesc").value="";
        
        //Creación elementos
        let carta=document.createElement('div');
        let titulo=document.createElement('input');
        let cuerpo=document.createElement('div');
        let contenido=document.createElement('textarea');
        let borrabtn=document.createElement('a');
        let bodytemplate=document.createElement('tbody');
        let btntarea=document.createElement('a');
        let icono_tarea=document.createElement('img')
        let conjuntobtn=document.createElement('div');
        
        //ajustes título
        titulo.placeholder="Título tarea"
        titulo.classList.add('card-header')
        titulo.value=titulo_content
        //ajustes cuerpo
        cuerpo.classList.add('card-body')
        //ajustes contenido
        contenido.placeholder="Descripción tarea"
        contenido.value=desc_content
        //ajustes botón
        borrabtn.href="#"
        borrabtn.classList.add('btn','btn-danger', 'borrar')
        borrabtn.textContent="Borrar"
        //ajustes card
        carta.classList.add('card')
        //ajustes btn de añadir tareas
        btntarea.classList.add('nuevatarea')
        //ajustes icono de la tarea
        icono_tarea.src="/img/listpoins.svg"
        //ajustes tbody
        bodytemplate.classList.add('lista_tareas')
        //incorporar elementos
        cuerpo.append(contenido)
        btntarea.append(icono_tarea)
        cuerpo.append(bodytemplate)

        conjuntobtn.append(btntarea)
        conjuntobtn.append(borrabtn)
        cuerpo.append(conjuntobtn)

        carta.append(titulo)
        carta.append(cuerpo)
        carta.dataset.id= generarIdUnico();

        document.querySelector(".columna-idea").append(carta)
        

        let tareas_borrar=document.querySelectorAll(".borrar")
        tareas_borrar.forEach((tarea)=>{
            tarea.addEventListener("click",borra_tarea)
        })



        let tareas_engadir=document.querySelectorAll(".nuevatarea")

        tareas_engadir.forEach((tarea)=>{
            tarea.addEventListener("click",detector_btntarea)
        })
        //sacar posicion
        let posicion=0;

        actualiza_lista_cartas()
        for(let cada_carta of fases_cartas){
            if(cada_carta.id==carta.dataset.id){
                posicion=cada_carta.posicion
            }
        }
        console.log("Post-orden:", fases_cartas);
        let cartajson={
            "_id":carta.dataset.id,
            "titulo":titulo.value,
            "descripcion": contenido.value,
            "estado": "idea",
            "posicion":posicion,
            "_id_tablon":document.querySelector('article').dataset.id,
            "tareas":[]

        }
        fetch('/php/crea_tarjeta.php',{
            method: 'POST',
            body: JSON.stringify(cartajson)
        })
    }
    
    

}
function actualizar_cartas(){
    swal("Cambios guardados",'','success');
    let cartas=document.querySelectorAll(".card");
    
    cartas.forEach((carta)=>{
            let posicion=0
            let estado=""
            let tareas_lista=[]
            for(let cada_carta of fases_cartas){
                if(cada_carta.id==carta.dataset.id){
                    posicion=cada_carta.posicion
                    estado=cada_carta.estado
                }
            }
            let cuerpo_tareas=carta.querySelectorAll("tbody");
            //console.log(cuerpo_tareas[0])
            let tarea=cuerpo_tareas[0].querySelectorAll("div")
            //cada conjunto []input
            tarea.forEach((subtarea)=>{
                let tareajson={
                    "marcado":false,
                    "contenido":""
                }
                let contador=0
                //cada input
                let inputs =subtarea.querySelectorAll("input")
                inputs.forEach((parte)=>{
                    if(contador==0){
                        parte.checked ? tareajson.marcado=true : tareajson.marcado=false
                    }else{
                        tareajson.contenido=parte.value
                    }
                    contador++
                })
                tareas_lista.push(tareajson);
            })
            //console.log(tareas_lista)
        let datos={
            "_id":carta.dataset.id,
            "titulo":carta.querySelector(".card-header").value,
            "descripcion": carta.querySelector("textarea").value,
            "estado": estado,
            "posicion":posicion,
            "tareas":tareas_lista,
        }
        console.log(datos)
        
        fetch('/php/actualiza_tarjeta.php',{
            method: 'POST',
            body: JSON.stringify(datos)
        })
    })
}

function detector_btntarea(e){
    e.target.closest('.card').querySelector('tbody').append(tarea_nueva())
    console.log(e.target.closest('.card').dataset.id)
    datos_tarea={
        "_id":e.target.closest('.card').dataset.id,
        "tarea":{
            "marcado":false,
            "contenido":""
            }
        
    }
    fetch('/php/crear_tareas.php',{
        method: 'POST',
        body: JSON.stringify(datos_tarea)
    })
}
function borra_tarea(e){
    console.log(e.target.closest('.card').dataset.id)
    id_tarjeta={
        "_id":e.target.closest('.card').dataset.id       
    }
    fetch('/php/borrar_tarjeta.php',{
        method: 'POST',
        body: JSON.stringify(id_tarjeta)
    })
    e.target.closest('.card').remove();

}
function crearblero(){
    if(document.querySelector(".titulo-tablon").value.trim()==""){
        swal("El nombre del tablero es inválido")
        
    }else{
        try {
            let tablon={
                "nombre": document.querySelector(".titulo-tablon").value.trim(),
                "_id": generarIdUnico()
            }
            //crear tablero en la base de datos
            fetch('/php/crea_tablero.php',{
                method: 'POST',
                body: JSON.stringify(tablon)
            })
            //crear indicador lateral
            let indicador_lateral=document.createElement('a');
            indicador_lateral.href="#";
            indicador_lateral.classList.add("list-group-item")
            console.log(tablon._id)
            indicador_lateral.dataset.id=tablon._id

            indicador_lateral.textContent=document.querySelector(".titulo-tablon").value.trim();
            console.log(indicador_lateral)
            document.querySelector(".list-group").append(indicador_lateral)
        } catch (error) {
            console.log(error)
        }
        //Selecionar un tablón u otro
        //let lista_tablones=document.querySelectorAll(".list-group-item");
        
        //lista_tablones.forEach((tablon)=>{
        let tablon=document.querySelector(".list-group")
        tablon.addEventListener("click",function(e){
                
                //console.log(e.target.dataset.id)
                document.querySelector('article').dataset.id =e.target.dataset.id
                document.querySelectorAll('.list-group-item').forEach((tarea_nombre)=>{
                    if(tarea_nombre.dataset.id==e.target.dataset.id){
                        e.target.classList.add('active')
                    }else{
                        tarea_nombre.classList.remove('active')
                    }
                })
                console.log(document.querySelector('article').dataset.id)
            })
        //})
            
        
    }
    
    
}

//Activar o no el tablón
let tablon=document.querySelector(".list-group")
tablon.addEventListener("click",function(e){
    document.querySelector(".columna-idea").innerHTML=''
    document.querySelector(".columna-toDo").innerHTML=''
    document.querySelector(".columna-doing").innerHTML=''
    document.querySelector(".columna-done").innerHTML=''
    //console.log(e.target.dataset.id)
    document.querySelector('article').dataset.id =e.target.dataset.id
    document.querySelectorAll('.list-group-item').forEach((tarea_nombre)=>{
        if(tarea_nombre.dataset.id==e.target.dataset.id){
            e.target.classList.add('active')
        }else{
            tarea_nombre.classList.remove('active')
        }
    })
    console.log(document.querySelector('article').dataset.id)
    $.ajax({
       type: 'POST', // Desde luego lo correcto seria GET
        url: '/php/carga_tarjeta.php?id_tablon='+document.querySelector('article').dataset.id,
        datatype: 'text'
    }).done(function (response){
        resultado = JSON.parse(response);
        console.log(resultado);
    
        for(let cada_carta of resultado){
            //Creación elementos
            let carta=document.createElement('div');
            let titulo=document.createElement('input');
            let cuerpo=document.createElement('div');
            let contenido=document.createElement('textarea');
            let borrabtn=document.createElement('a');
            let bodytemplate=document.createElement('tbody');
            let btntarea=document.createElement('a');
            let icono_tarea=document.createElement('img')
            let conjuntobtn=document.createElement('div');

            //ajustes título
            titulo.placeholder="Título tarea"
            titulo.classList.add('card-header')
            titulo.value=cada_carta.titulo;
            //ajustes cuerpo
            cuerpo.classList.add('card-body')
            //ajustes contenido
            contenido.placeholder="Descripción tarea"
            contenido.value=cada_carta.descripcion;
            //ajustes botón
            borrabtn.href="#"
            borrabtn.classList.add('btn','btn-danger', 'borrar')
            borrabtn.textContent="Borrar"
            //ajustes card
            carta.classList.add('card')
            //ajustes btn de añadir tareas
            btntarea.classList.add('nuevatarea')
            //ajustes icono de la tarea
            icono_tarea.src="/img/listpoins.svg"
            //ajustes tbody
            bodytemplate.classList.add('lista_tareas')

                //incorporar elementos
            cuerpo.append(contenido)
            btntarea.append(icono_tarea)

            for(let cada_tarea of cada_carta.tareas){
                let clon_tarea=tarea_nueva()
                if(cada_tarea.marcado==true){
                    clon_tarea.querySelector('input[type="checkbox').checked=true;
                }
                clon_tarea.querySelector('input[type="name').value=cada_tarea.contenido
                bodytemplate.append(clon_tarea)
            }

            cuerpo.append(bodytemplate)

            conjuntobtn.append(btntarea)
            conjuntobtn.append(borrabtn)
            cuerpo.append(conjuntobtn)

            carta.append(titulo)
            carta.append(cuerpo)
            carta.dataset.id= generarIdUnico();
            switch (cada_carta.estado) {
                case "idea":
                    document.querySelector(".columna-idea").append(carta)
                    break;
                case "toDo":
                    document.querySelector(".columna-toDo").append(carta)                        
                    break;
                case "doing":
                    document.querySelector(".columna-doing").append(carta)
                    break;
                case "done":
                    document.querySelector(".columna-done").append(carta)
                    break;
                default:
                    console.log("ERORR AL INTRODUCIR LA TARJETA AL TABLON")
                    break;
            }

            //capacidad de borrar
            let tareas_borrar=document.querySelectorAll(".borrar")
            tareas_borrar.forEach((tarea)=>{
            tarea.addEventListener("click",borra_tarea)
            })
        
        
        
            let tareas_engadir=document.querySelectorAll(".nuevatarea")
        
            tareas_engadir.forEach((tarea)=>{
                tarea.addEventListener("click",detector_btntarea)
            })
            actualiza_lista_cartas()
            for(let cada_carta of fases_cartas){
                if(cada_carta.id==carta.dataset.id){
                    posicion=cada_carta.posicion
                }
            }
            console.log("Post-orden:", fases_cartas);
        }
    });
})

function tarea_nueva(){
    let template=document.querySelector(".plantilla-lista")

    let clon=document.importNode(template.content,true)
    return (clon)

}


function generarIdUnico(){ 
    return Math.random().toString(30).substring(2);           
} 
let nav_tablones=document.querySelectorAll("aside")

nueva.addEventListener("click",crearcarta);
guardado_boton.addEventListener("click",actualizar_cartas);
nuevotablon.addEventListener("click",crearblero);
btn_compartir.addEventListener("click",compartir_tarjetas)
document.querySelector(".enviar_btn").addEventListener("click",mostrar_tarjetas)

async function compartir_tarjetas(){
    if((document.querySelector('article').dataset.id)==null){
        await swal("NO SE HA SELECCIONADO NINGÚN TABLÓN","Crea y selecciona un tabón antes de nada",'error')

    }else{
        let lista=document.querySelector(".lista_tarjetas_menu");
        let cartas=lista.querySelectorAll("div")
        let compartir=[]
        for(let cada_carta of cartas){
            if(cada_carta.querySelector('input[type="checkbox').checked==true){
                compartir.push(cada_carta.querySelector('input[type="name').dataset.id)
            }
        }
        let jsoncompartir={
            "email":document.querySelector('.email_compartir').value,
            "cartas":compartir,
            "tablon":document.querySelector('article').dataset.id
        }
        console.log(jsoncompartir)
        fetch('/php/compartir_tarjeta.php',{
            method: 'POST',
            body: JSON.stringify(jsoncompartir)
        })
        limpiar_modal()
    }
}
console.log(document.querySelector(".no_compartir"))
document.querySelector(".no_compartir").addEventListener("click",limpiar_modal)
function limpiar_modal(){
    document.querySelector(".lista_tarjetas_menu").innerHTML=""
}

function mostrar_tarjetas(){
    let lista_tarjetas=document.querySelectorAll(".card")
    for(let cada_carta of lista_tarjetas){
        let clon=tarea_nueva();
        clon.querySelector('input[type="name').value=cada_carta.querySelector(".card-header").value
        clon.querySelector('input[type="name').dataset.id=cada_carta.dataset.id
        clon.querySelector('input[type="name').disabled=true
        document.querySelector(".lista_tarjetas_menu").append(clon)
        
    }
}
//nav_tablones.addEventListener("click",tablon_selecionado)
