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
          <div class="m-5">
              <h1>listado de productos</h1>
              <table class="table table-hover table-striped align-middle">
                  <thead class="table-dark">
                      <tr>
                          <th>ID</th>
                          <th>Nombre</th>
                          <th>Marca</th>
                          <th>Precio</th>
                          <th>Costo</th>
                          <th>Cantidad</th>
                          <th>Imagen</th>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php $productos = $productos ?? []; ?>
                      <?php foreach ($productos as $producto): ?>
                          <tr>
                              <td><?php echo $producto->id; ?></td>
                              <td><?php echo $producto->nombre; ?></td>
                              <td><?php echo htmlspecialchars($producto->marca_nombre ?? $producto->marca ?? ''); ?></td>
                              <td><?php echo $producto->precio; ?></td>
                              <td><?php echo $producto->costo; ?></td>
                              <td><?php echo $producto->cantidad; ?></td>
                              <td><img src="<?= $producto->imagen ?>" alt="" class="img w-25"></td>
                              <td>
                                  <a href="?c=producto&a=Formulario&id=<?= $producto->id ?>" class="btn btn-primary">Editar</a>
                              </td>
                              <td>
                                  <a class="btn btn-danger" href="?c=producto&a=borrar&id=<?= $producto->id ?>">Eliminar</a>
                              </td>
                          </tr>
                      <?php endforeach; ?>
                  </tbody>
              </table>
          </div>
          <div>
              <a class="btn btn-success" href="?c=producto&a=Formulario">Agregar Producto</a>
          </div>