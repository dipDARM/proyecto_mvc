      <!--begin::App Main-->
      <main class="app-main">
          <!--begin::App Content Header-->
          <div class="app-content-header">
              <!--begin::Container-->
              <div class="container-fluid">
                  <!--begin::Row-->
                  <div class="row">
                      <div class="col-sm-6">
                          <h1 class="mb-0 fs-3">Venta</h1>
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
          <!--begin::App Content-->
          <div class="app-content">
              <!--begin::Container-->
              <div class="container-fluid">

                  <h1>
                      Elija productos a vender
                  </h1>

                  <input type="text" id="buscar" class="form-control" placeholder="digite el nombre o marca del producto">
                  <table class="table table-hover table-striped " id="productos">

                  </table>

              </div>
          </div>
          <script>
              let productos = <?= json_encode($productos ?? []) ?>;
              console.log(productos)

              let productosFiltrados = productos
              let buscar = document.getElementById("buscar")
              let divProductos = document.getElementById("productos")
              pintarProductos(productos)

              buscar.addEventListener("keyup", function() {
                  console.log(this.value)
                  let busqueda = this.value.trim()
                  if (busqueda.length > 1) {
                      productosFiltrados = productos.filter((producto) => {
                          return producto.nombre.toLowerCase().includes(busqueda) ||
                              producto.marca.toLowerCase().includes(busqueda)
                      })
                      console.log(productosFiltrados)
                      pintarProductos(productosFiltrados)
                  } else {
                      pintarProductos(productos)
                  }
              })

              function pintarProductos(losProductos) {
                  divProductos.innerHTML = `<tbody>
                                                <thead>
                                                    <tr>
                                                        <td>ID</td>
                                                        <td>Nombre</td>
                                                        <td>Marca</td>
                                                        <td>Precio</td>
                                                        <td>Cantidad</td>
                                                        <td></td>
                                                    </tr>
                                                </thead>
                                            </tbody>`
                  losProductos.map(producto => {
                      divProductos.innerHTML += `
                <tbody>
                    <tr>
                        <td>${producto.id}</td>
                        <td>${producto.nombre}</td>
                        <td>${producto.marca}</td>
                        <td>${producto.precio}</td>
                        <td>${producto.cantidad}</td>
                        <td> <button class="btn btn-success" id="agregar${producto.id}"> + </button> </td>
                    </tr>
                </tbody>`
                      let botonAgregar = document.getElementById("agregar" + producto.id)
                      botonAgregar.addEventListener("click", function() {
                          alert("producto " + producto.nombre)
                      })
                  })
              }
          </script>