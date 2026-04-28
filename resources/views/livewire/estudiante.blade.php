<div>
    <h1 class="text-center">Estudiantes del curso {{ $curso->nombre }}</h1>
    @if($error !='')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>¡Atencion!</strong> {{ $error }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <form wire:submit.prevent='addStudent'>
        <textarea type="text" class="form-control mb-3" wire:model='estudiante' placeholder="Nuevo estudiante"></textarea>
        <button class="btn btn-primary"> Guardar</button>
    </form>

    @if(count($estudiantes) > 0)
        <table class="table table-hover my-5 mb-3">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($estudiantes as $item)
                    <tr>
                        <td>{{ $item->nombre }}</td>
                        <td>
                            <button class="btn btn-danger rounded-circle"
                                wire:click='eliminar({{ $item->id }})'>
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
