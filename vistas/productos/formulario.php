      <!--begin::App Main-->
      <main class="app-main">
          <!--begin::App Content Header-->
          <div class="app-content-header">
              <!--begin::Container-->
              <div class="container-fluid">
                  <!--begin::Row-->
                  <div class="row">
                      <div class="col-sm-6">
                          <h1 class="mb-0 fs-3">Dashboard</h1>
                      </div>
                      <div class="col-sm-6">
                          <nav aria-label="breadcrumb">
                              <ol class="breadcrumb float-sm-end">
                                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                              </ol>
                          </nav>
                      </div>
                  </div>
                  <!--end::Row-->
              </div>
              <!--end::Container-->
          </div>
          <!--end::App Content Header-->

          <form action="?c=producto&a=Guardar" method="post" enctype="multipart/form-data">
              <h3>Crear Producto</h3>

              <input type="hidden" name="id" value="<?= $producto?->id ?? '' ?>">

              <label for="nombre">Nombre:</label>
              <input type="text" name="nombre" value="<?= $producto?->nombre ?? '' ?>">

              <label for="marca">marca:</label>
              <select name="marca" id="marca">
                  <option value="">Seleccione una marca</option>
                  <?php foreach ($marca as $m): ?>
                      <option value="<?= $m->id ?>" <?= $m->id == $producto?->marca ? "selected" : "" ?>>
                          <?= $m->nombre ?></option>
                  <?php endforeach; ?>
              </select>

              <label for="precio">Precio:</label>
              <input type="text" name="precio" value="<?= $producto?->precio ?? '' ?>">

              <label for="costo">Costo:</label>
              <input type="text" name="costo" value="<?= $producto?->nombre ?? '' ?>">

              <label for="cantidad">Cantidad:</label>
              <input type="text" name="cantidad" value="<?= $producto?->cantidad ?? '' ?>">
              <div id="cajaImagen">
                  <label for="imagen">Imagen:</label>
                  <?php if ($producto?->imagen != ""): ?>
                      <img src="<?= $producto->imagen ?>" alt="" class="w-25" id="img-imagen">
                      <button id="btn-cambiar" type="button">Cambiar Imagen</button>
                  <?php else: ?>
                      <input type="file" name="imagen" id="input-imagen">
                  <?php endif; ?>
              </div>

              <button type="submit">Guardar</button>
          </form>

          <script>
              let btnCambiar = document.getElementById("btn-cambiar")
              let divImagen = document.getElementById("cajaImagen")
              let imgImagen = document.getElementById("img-imagen")

              btnCambiar.addEventListener("click", function() {
                  imgImagen.style.display = "none"
                  btnCambiar.style.display = "none"
                  const inputImagen = document.createElement("input")
                  inputImagen.className = "from-control"
                  inputImagen.type = "file"
                  inputImagen.name = "imagen"
                  imgImagen.id = "input-imagen"

                  divImagen.appendChild(inputImagen)
              })
          </script>