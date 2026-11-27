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

          <form action="?c=marca&a=Guardar" method="post" enctype="multipart/form-data">
              <h3>Crear Marca</h3>

              <input type="hidden" name="id" value="<?= $marca?->id ?? '' ?>">

              <label for="nombre">Nombre:</label>
              <input type="text" name="nombre" value="<?= $marca?->nombre ?? '' ?>">

              <label for="descripcion">Descripcion:</label>
              <input type="text" name="descripcion" value="">

              <button type="submit">Guardar</button>
          </form>