@extends("layouts.vistaGeneral")
@Section("contenidoPrincipal")
<h1 class="text-center">LIBROS</h1>
@if (session("correcto"))
    <div class="alert alert-success">{{session("correcto")}}</div>
@endif
@if (session("error"))
    <div class="alert alert-danger">{{session("error")}}</div>
@endif
<script>
    var res=function() {
        var not=confirm("Estas seguro de eliminar?");
        return not;
    }
</script>
<div class="container p-2">
    <div class="modal fade" id="modalCrear" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">CREAR LIBRO</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route("libros.crear")}}" method="post">
                @csrf
                    <fieldset>
                        <div class="mb-3">
                            <label for="disabledSelect" class="form-label">CATEGORIA</label>
                            <select name="txtcategoria"required id="disabledSelect" class="form-select">
                                <option selected disabled value="">Selecciona una categoria</option>
                                @foreach ($categorias as $categoria)
                                <option value="{{$categoria->id}}">
                                {{$categoria->nombre_categoria}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre_libro" class="form-label">NOMBRE DEL LIBRO</label>
                            <input required name="txtnombre"type="text" id="nombre_libro" class="form-control" placeholder="Ingresa nombre de libro">
                        </div>
                        <div class="mb-3">
                            <label for="nombre_libro" class="form-label">AUTOR</label>
                            <input required name="txtautor"type="text" id="nombre_libro" class="form-control" placeholder="Ingresa nombre del autor">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Registrar</button>
                        </div>
                    </fieldset>
                </form>
            </div>
            
            </div>
        </div>
        </div>
    <button data-bs-toggle="modal" data-bs-target="#modalCrear"class="btn btn-success ">Crear Libro</button>
    <table class="table table-striped">
        <thead>
            <tr class="bg-primary text-white">
                <th scope="col">#</th>
                <th scope="col">CATEGORIA</th>
                <th scope="col">NOMBRE</th>
                <th scope="col">AUTOR</th>
                <th scope="col">FUNCIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($libros as $libro)
            <tr>
                <td>{{$libro->id}}</td>
                <td>{{$libro->categoria->nombre_categoria}}</td>
                <td>{{$libro->nombre_libro}}</td>
                <td>{{$libro->autor}}</td>
                <td>
                    <a data-bs-toggle="modal" data-bs-target="#modalEditar{{$libro->id}}"class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a onclick="return res()"href="{{route("libros.eliminar",$libro->id)}}"class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></a>
                </td>
                    <!-- Modal -->
                    <div class="modal fade" id="modalEditar{{$libro->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">MODIFICAR LIBRO</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route("libros.actualizar")}}" method="post">
                            @csrf
                                <fieldset>
                                    <div class="mb-3">
                                        <label for="disabledSelect" class="form-label">CATEGORIA</label>
                                        <select required name="txtcategoria" id="disabledSelect" class="form-select" disable>
                                            <option value="{{$libro->categoria->id}}" selected>{{$libro->categoria->nombre_categoria}}</option>
                                            @foreach ($categorias as $categoria)
                                            <option value="{{$categoria->id}}">
                                            {{$categoria->nombre_categoria}}
                                            </option>
                                            @endforeach
                                </select>
                            </div>
                                    <div class="mb-3">
                                    <input name="txtid"value="{{$libro->id}}"type="hidden">
                                        <label for="disabledTextInput" class="form-label">NOMBRE DEL LIBRO</label>
                                        <input required name="txtnombre"value="{{$libro->nombre_libro}}"type="text" id="disabledTextInput" class="form-control" placeholder="Ingrese nombre de libro">
                                    </div>
                                    <div class="mb-3">
                                        <label for="disabledTextInput" class="form-label">AUTOR</label>
                                        <input required name="txtautor"value="{{$libro->autor}}"type="text" id="disabledTextInput" class="form-control" placeholder="Ingrese nombre del autor">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        <button type="submit" class="btn btn-primary">Actualizar</button>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                        
                        </div>
                    </div>
                    </div>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection