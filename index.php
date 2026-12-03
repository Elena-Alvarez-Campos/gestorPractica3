<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>SortableJS mínimo</title>
</head>
<body>
  <div style="display: flex; gap: 24px;">
    <div>
      <h3>Idea</h3>
      <div class="columna" data-estado="idea" style="border: 1px solid #ccc; padding: 10px; min-width: 150px; min-height: 100px;">
        <div class="tarjeta" data-id="1" style="border: 1px solid #333; padding: 6px; margin-bottom: 6px; cursor: grab;">
          Tarjeta 1
        </div>
        <div class="tarjeta" data-id="2" style="border: 1px solid #333; padding: 6px; margin-bottom: 6px; cursor: grab;">
          Tarjeta 2
        </div>
      </div>
    </div>

    <div>
      <h3>To Do</h3>
      <div class="columna" data-estado="todo" style="border: 1px solid #ccc; padding: 10px; min-width: 150px; min-height: 100px;"></div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
  <script>
    document.querySelectorAll(".columna").forEach((col) => {
      new Sortable(col, {
        group: "tablero",
        onEnd: () => {
          const resultado = [];
          document.querySelectorAll(".columna").forEach((c) => {
            const estado = c.dataset.estado;
            c.querySelectorAll(".tarjeta").forEach((t, indice) => {
              resultado.push({
                id: t.dataset.id,
                estado: estado,
                posicion: indice
              });
            });
          });
          console.log("Post-orden:", resultado);
        }
      });
    });
  </script>
</body>
</html>