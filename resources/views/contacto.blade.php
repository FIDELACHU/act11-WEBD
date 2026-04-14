@extends("layouts.app")

@section("title", "Contacto RH")

@section("sidebar")
        <aside>
            <h2>Contacto</h2>
        </aside>
@endsection

@section("content")
    <p>Si deseas comunicarte, llena el siguiente formulario:</p>
    <form>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre">

        <label for="mensaje">Mensaje:</label><br>
        <textarea id="mensaje" name="mensaje"></textarea><br><br>
        <button type="submit">Enviar</button>
    </form>


@endsection