<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Curso as CursoDB;

class Curso extends Component
{
    public $curso;
    public $cursos;
    public $error;

    public function mount()
    {
        $this->cursos =CursoDB::all();
    }

    public function render()
    {
        return view('livewire.curso');
    }

    public function save()
    {
        if($this->curso != null && $this->curso != '')
        {
            //Guardar el curso
            CursoDB::create([
                'nombre'=> $this->curso,
            ]);
            $this->error = "";
            $this->curso = "";

            //Cargar todos los cursos
            $this->cursos =CursoDB::all();

        } else{
            $this->error ="Debe ingresar el nombre del curso";
        }
    }

    public function eliminar($id)
    {
        //Eliminar el curso
        $cursoEliminar = CursoDB::find($id);
        $cursoEliminar->delete();
        //Cargar todos los cursos
        $this->cursos = CursoDB::all();
    }

}
