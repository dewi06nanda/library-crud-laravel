@extends("layouts.vistaGeneral")
@Section("contenidoPrincipal")
<h1 class="text-center">PRESTAMOS</h1>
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
                <h1 class="modal-title fs-5" id="exampleModalLabel">CREAR PRESTAMO</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route("prestamos.crear")}}" method="post">
                @csrf
                    <fieldset>
                        <div class="mb-3">
                            <label for="disabledSelect" class="form-label">LIBRO</label>
                            <select name="txtlibro"required id="disabledSelect" class="form-select">
                                <option selected disabled value="">Selecciona un libro</option>
                                @foreach ($libros as $libro)
                                <option value="{{$libro->id}}">
                                {{$libro->nombre_libro}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="disabledSelect" class="form-label">ESTUDIANTE</label>
                            <select name="txtestudiante"required id="disabledSelect" class="form-select">
                                <option selected disabled value="">Selecciona un estudiante</option>
                                @foreach ($estudiantes as $estudiante)
                                <option value="{{$estudiante->id}}">
                                {{$estudiante->nombre}}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre_libro" class="form-label">FECHA</label>
                            <input required name="txtfecha"type="date" id="nombre_libro" class="form-control" placeholder="Ingresa nombre del autor">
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
    <button data-bs-toggle="modal" data-bs-target="#modalCrear"class="btn btn-success ">Crear Prestamo</button>
    <table class="table table-striped">
        <thead>
            <tr class="bg-primary text-white">
                <th scope="col">#</th>
                <th scope="col">FECHA</th>
                <th scope="col">LIBRO</th>
                <th scope="col">ESTUDIANTE</th>
                <th scope="col">FUNCIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($prestamos as $prestamo)
            <tr>
                <td>{{$prestamo->id}}</td>
                <td>{{$prestamo->fecha}}</td>
                <td>{{$prestamo->libro->nombre_libro}}</td>
                <td>{{$prestamo->estudiante->nombre}}</td>
                <td>
                    <a data-bs-toggle="modal" data-bs-target="#modalEditar{{$prestamo->id}}"class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a onclick="return res()"href="{{route("prestamos.eliminar",$prestamo->id)}}"class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></a>
                </td>
                    <!-- Modal -->
                    <div class="modal fade" id="modalEditar{{$prestamo->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">MODIFICAR PRESTAMO</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route("prestamos.actualizar")}}" method="post">
                            @csrf
                                <fieldset>
                                    <div class="mb-3">
                                        <label for="disabledSelect" class="form-label">LIBRO</label>
                                        <select required name="txtlibro" id="disabledSelect" class="form-select" disable>
                                            <option value="{{$prestamo->libro->id}}" selected>{{$prestamo->libro->nombre_libro}}</option>
                                            @foreach ($libros as $libro)
                                            <option value="{{$libro->id}}">
                                            {{$libro->nombre_libro}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="disabledSelect" class="form-label">ESTUDIANTE</label>
                                        <select required name="txtestudiante" id="disabledSelect" class="form-select" disable>
                                            <option value="{{$prestamo->estudiante->id}}" selected>{{$prestamo->estudiante->nombre}}</option>
                                            @foreach ($estudiantes as $estudiante)
                                            <option value="{{$estudiante->id}}">
                                            {{$estudiante->nombre}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                    <input name="txtid"value="{{$prestamo->id}}"type="hidden">
                                        <label for="disabledTextInput" class="form-label">FECHA</label>
                                        <input required name="txtfecha"value="{{$prestamo->fecha}}"type="date" id="disabledTextInput" class="form-control" placeholder="Ingrese nombre de libro">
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