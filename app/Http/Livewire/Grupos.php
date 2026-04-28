<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Models\Curso;
use App\Models\Estudiante as EstudianteDB;


class Grupos extends Component
{
    public $curso;
    public $estudiantes;
    public $numEstudiantes = 2;
    public $grupos = null;

    public function mount($id)
    {
        $this->curso = Curso::find($id);
        $this->estudiantes = EstudianteDB::where('curso_id', $id)->get();
    }

    public function render()
    {
        return view('livewire.grupos')
                ->extends('layouts.main')
                ->section('content');
    }

    public function generate()
    {
        $id = $this->curso->id;
        $estudiantesDB = DB::select("SELECT * FROM estudiantes WHERE curso_id = $id ORDER BY RAND()");
        $estudiantes = [];

        foreach($estudiantesDB as $item)
        {
            $estudiantes[] = $item->nombre;
        }
        $this->grupos = array_chunk($estudiantes, $this->numEstudiantes);
    }
}
