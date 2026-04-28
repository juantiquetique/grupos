<div>
    <h1 class=" mt-5 mb-3 text-center">Cursos</h1>
    @if($error !="")
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>¡Atencion!</strong> {{ $error }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <form wire:submit.prevent='save'>
        <input type="text" class="form-control mb-3" wire:model='curso' placeholder="Nombre del curso">
        <button class="btn btn-primary"> Guardar</button>
    </form>

    @if(count($cursos) > 0)
        <hr>
        <table class="table table-hover mt-5 mb-3">
            <thead> 
                <tr>
                    <td>Nombre</td>
                    <td>Acciones</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($cursos as $item)
                    <tr>
                        <td>{{ $item->nombre }}</td>
                        <td>
                            <a href="{{ route('estudiantesCurso', $item->id) }}" class="btn btn-info rounded-circle me-1 tt" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Estudiantes">
                                <i class="fa-solid fa-users"></i>
                            </a>
                            <a href="{{ route('grupos', $item->id) }}" class="btn btn-success rounded-circle me-1 tt" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Cursos">
                                <i class="fa-solid fa-users"></i>
                            </a>

                            <button class="btn btn-danger rounded-circle tt"
                                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Eliminar"
                                    wire:click='eliminar({{ $item->id }})'>
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@section('scripts')
    <script>
        const tooltips = document.querySelectorAll('.tt');
        tooltips.forEach(t => {
            new bootstrap.Tooltip(t);
        });
    </script>
@endsection