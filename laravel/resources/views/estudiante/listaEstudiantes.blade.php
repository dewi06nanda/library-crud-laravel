@extends("layouts.vistaGeneral")
@Section("contenidoPrincipal")
<h1 class="text-center">ESTUDIANTES</h1>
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
                <h1 class="modal-title fs-5" id="exampleModalLabel">CREAR ESTUDIANTE</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route("estudiantes.crear")}}" method="post">
                @csrf
                    <fieldset>
                        <div class="mb-3">
                            <label for="nombre_libro" class="form-label">NOMBRE</label>
                            <input required name="txtnombre"type="text" id="nombre_libro" class="form-control" placeholder="Ingresa nombre de estudiante">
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
    <button data-bs-toggle="modal" data-bs-target="#modalCrear"class="btn btn-success ">Crear Estudiante</button>
    <table class="table table-striped">
        <thead>
            <tr class="bg-primary text-white">
                <th scope="col">#</th>
                <th scope="col">NOMBRE</th>
                <th scope="col">FUNCIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($estudiantes as $estudiante)
            <tr>
                <td>{{$estudiante->id}}</td>
                <td>{{$estudiante->nombre}}</td>
                <td>
                    <a data-bs-toggle="modal" data-bs-target="#modalEditar{{$estudiante->id}}"class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a onclick="return res()"href="{{route("estudiantes.eliminar",$estudiante->id)}}"class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></a>
                </td>
                    <!-- Modal -->
                    <div class="modal fade" id="modalEditar{{$estudiante->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">MODIFICAR ESTUDIANTE</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route("estudiantes.actualizar")}}" method="post">
                            @csrf
                                <fieldset>
                                    <div class="mb-3">
                                    <input name="txtid"value="{{$estudiante->id}}"type="hidden">
                                        <label for="disabledTextInput" class="form-label">NOMBRE</label>
                                        <input required name="txtnombre"value="{{$estudiante->nombre}}"type="text" id="disabledTextInput" class="form-control" placeholder="Ingrese nombre de estudiante">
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