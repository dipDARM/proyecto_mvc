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
            <h1>Elija productos a vender</h1>

            <input type="text" id="buscar" class="form-control mb-3" placeholder="digite el nombre o marca del producto">
            <table class="table table-hover table-striped" id="productos"></table>

            <div class="mt-4">
                <h4>Carrito de venta</h4>
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cuerpo-carrito"></tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <button class="btn btn-outline-success btn-sm" id="registrarVenta">Registrar Venta</button>
                    <button type="button" id="btn-vaciar-carrito" class="btn btn-outline-danger btn-sm">
                        Vaciar carrito
                    </button>
                    <h5 class="mb-0">Total: $<span id="total-carrito">0.00</span></h5>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->

    <script>
        let productos = <?= json_encode($productos ?? []) ?>;
        console.log(productos);

        let productosFiltrados = productos;
        let buscar = document.getElementById("buscar");
        let divProductos = document.getElementById("productos");
        pintarProductos(productos);

        buscar.addEventListener("keyup", function() {
            let busqueda = this.value.trim().toLowerCase();
            if (busqueda.length > 0) {
                productosFiltrados = productos.filter((producto) => {
                    return producto.nombre.toLowerCase().includes(busqueda) ||
                        producto.marca.toLowerCase().includes(busqueda);
                });
                pintarProductos(productosFiltrados);
            } else {
                pintarProductos(productos);
            }
        });

        function pintarProductos(losProductos) {
            divProductos.innerHTML = `
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    ${losProductos.map(producto => `
                        <tr>
                            <td>${producto.id}</td>
                            <td>${producto.nombre}</td>
                            <td>${producto.marca}</td>
                            <td>${producto.precio}</td>
                            <td>${producto.cantidad}</td>
                            <td><button type="button" class="btn btn-success" id="agregar${producto.id}"> + </button></td>
                        </tr>
                    `).join("")}
                </tbody>
            `;

            losProductos.forEach(producto => {
                let botonAgregar = document.getElementById("agregar" + producto.id);
                botonAgregar.addEventListener("click", function() {
                    agregarProducto(producto);
                });
            });
        }

        let carrito = JSON.parse(localStorage.getItem("carritoVenta")) ?? [];

        const cuerpoCarrito = document.getElementById("cuerpo-carrito");
        const totalCarritoEl = document.getElementById("total-carrito");
        const btnVaciarCarrito = document.getElementById("btn-vaciar-carrito");

        function agregarProducto(producto) {
            let existe = carrito.findIndex(item => item.id == producto.id);
            if (existe >= 0) {
                carrito[existe].cantidad++;
            } else {
                carrito.push({
                    ...producto,
                    cantidad: 1
                });
            }
            guardarYRenderizar();
            console.log("carrito", carrito);
        }

        function pintarCarrito() {
            cuerpoCarrito.innerHTML = "";

            if (carrito.length === 0) {
                cuerpoCarrito.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-muted">El carrito está vacío</td>
                    </tr>
                `;
                totalCarritoEl.textContent = "0.00";
                return;
            }

            let total = 0;

            carrito.forEach((item, index) => {
                const precio = parseFloat(item.precio) || 0;
                const subtotal = precio * item.cantidad;
                total += subtotal;

                const fila = document.createElement("tr");
                fila.innerHTML = `
                    <td>${item.id}</td>
                    <td>${item.nombre}</td>
                    <td>${item.marca ?? ""}</td>
                    <td>${precio.toFixed(2)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="cambiarCantidad(${index}, -1)">-</button>
                        <span class="mx-2">${item.cantidad}</span>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="cambiarCantidad(${index}, 1)">+</button>
                    </td>
                    <td>${subtotal.toFixed(2)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarItem(${index})">X</button>
                    </td>
                `;
                cuerpoCarrito.appendChild(fila);
            });

            totalCarritoEl.textContent = total.toFixed(2);
        }

        function guardarYRenderizar() {
            localStorage.setItem("carritoVenta", JSON.stringify(carrito));
            pintarCarrito();
        }

        function cambiarCantidad(index, delta) {
            if (!carrito[index]) return;
            carrito[index].cantidad += delta;

            if (carrito[index].cantidad <= 0) {
                carrito.splice(index, 1);
            }
            guardarYRenderizar();
        }

        function eliminarItem(index) {
            carrito.splice(index, 1);
            guardarYRenderizar();
        }

        btnVaciarCarrito?.addEventListener("click", () => {
            carrito = [];
            guardarYRenderizar();
        });

        // Pintar carrito al cargar la vista
        pintarCarrito();

        let btnRegistrarVenta = document.getElementById("registrarVenta");
        btnRegistrarVenta.addEventListener("click", function() {
            if (carrito.length === 0) {
                return alert("carrito vacio")
            }

            registrar()
        })

        async function registrar() {
            try {
                const result = await fetch('?c=venta&a=registrarVenta', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        productos: carrito.map(p => ({
                            id: p.id,
                            cantidad: p.cantidad
                        }))
                    })
                })
                const data = await result.json();
                if (!data.ok) throw new Error("data.mensaje");

                carrito.length = 0;
                alert("venta registrada con ID: " + data.idVenta)

            } catch (error) {
                alert(error.message)
            }
        }
    </script>