@extends("layouts.vistaGeneral")

@Section("contenidoPrincipal")
<div class="container">
    <h2 class="text-center mx-auto">CRUD CON LARAVEL</h2>
    <div class="mx-auto" style="width: 300px;">
        <div class="mb-2"><a href="{{route("categorias")}}" class="btn btn-primary d-block">CATEGORIAS</a></div>
        <div class="mb-2"><a href="{{route("libros")}}" class="btn btn-primary d-block">LIBROS</a></div>
        <div class="mb-2"><a href="{{route("estudiantes")}}" class="btn btn-primary d-block">ESTUDIANTES</a></div>
        <div class="mb-2"><a href="{{route("prestamos")}}" class="btn btn-primary d-block">PRESTAMOS</a></div>
    </div>
</div>
@endsection