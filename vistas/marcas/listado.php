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
           <h1>listado de Marcas</h1>
           <table class="table table-hover table-striped align-middle">
               <thead class="table-dark">
                   <tr>
                       <th>ID</th>
                       <th>Nombre</th>
                       <th>Descripcion</th>
                       <th></th>
                   </tr>
               </thead>
               <tbody>
                   <?php foreach (($marcas ?? []) as $marca): ?>
                       <tr>
                           <td><?php echo $marca->id; ?></td>
                           <td><?php echo $marca->nombre; ?></td>
                           <td><?php echo $marca->descripcion; ?></td>
                           <td>
                               <a href="=<?= $marca->id ?>" class="btn btn-primary">Editar</a>
                           </td>
                           <td>
                               <a class="btn btn-danger" href="<?= $marca->id ?>">Eliminar</a>
                           </td>
                       </tr>
                   <?php endforeach; ?>
               </tbody>
           </table>
       </div>
       <div>
           <a class="btn btn-success" href="?c=marca&a=Formulario">Agregar Producto</a>
       </div>