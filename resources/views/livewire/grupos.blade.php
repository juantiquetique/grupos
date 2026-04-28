<div>
    <h1 class=" mt-5 mb-3 text-center">Grupos</h1>
    <form wire:submit.prevent='generate'>
        <input type="number" class="form-control mb-3" wire:model='numEstudiantes' placeholder="Número de estudiantes por grupo">
        <button class="btn btn-primary"> Guardar</button>
    </form>
    @if ($grupos != null)
        <hr>
        @foreach ($grupos as $grupo)
            <div class="d-flex justify-content-center">
                <ol class="w-25 mb-3 list-group list-group-numbered">
                    @foreach ($grupo as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach

                </ol>
            </div>
        @endforeach
    @endif
</div>
