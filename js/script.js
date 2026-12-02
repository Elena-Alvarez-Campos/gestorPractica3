const Sortable = require("sortablejs")

document.querySelectorAll(".list-group").forEach((columna)=>{
    new Sortable(columna, {
        group: "todo",
        animation: 150,
        draggable: "list-group-item",
        onEnd: () => {
            const final=[];
            document.querySelectorAll(".list-group").forEach((lista)=>{
                let estado = lista.dataset.estado;
                lista.querySelectorAll(".list-group-item").forEach((elemento, indice)=>{
                    final.push({
                        id: elemento.dataset.id,
                        estado: estado,
                        posicion:indice
                    })
                })
            })
            console.log("Post-orden:", final)
        }
    })
})