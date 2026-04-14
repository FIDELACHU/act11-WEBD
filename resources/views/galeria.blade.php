@extends("layouts.app")

@section("title", "Galeria random")

@section("sidebar")
        <aside>
            <h2>Galeria</h2>
        </aside>
@endsection

@section("content")
<section class="contenedor">
<div class='card'>
    <img id='img1' src="https://picsum.photos/300/250?random=1" alt="imagen Random"></img>
    <h2>Imagen random</h2>
</div>
<div class='card'>
    <img id='img1' src="https://picsum.photos/300/250?random=2" alt="imagen Random"></img>
    <h2>Imagen random</h2>
</div>
<div class='card'>
    <img id='img1' src="https://picsum.photos/300/250?random=3" alt="imagen Random"></img>
    <h2>Imagen random</h2>
</div>
<div class='card'>
    <img id='img1' src="https://picsum.photos/300/250?random=4" alt="imagen Random"></img>
    <h2>Imagen random</h2>
</div>

</section>
@endsection