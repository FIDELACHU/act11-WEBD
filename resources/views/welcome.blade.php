@extends("layouts.app")

@section("title", "Hola chaval es el main")

@section("sidebar")
    @parent 
        <aside>
            <h2>Bienvenido a la pagina principal<br>este es un hijo del layout</h2>
        </aside>
@endsection

@section("content")
<div class="contenedor">
    <img src="https://picsum.photos/300/200?random" alt="imagen Random"></img>
    <p>Informacion genera, en este sitio vas a poder ver <br>una galeria de imagenes random gracias al poderosisimo picsum<br>
        asi como tambien un form para contacto y ver los servicios que ofrezco<br>
        <br>Espero que te guste el sitio
    </p></div>
</div>

@endsection
