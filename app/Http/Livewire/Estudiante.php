<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Curso;
use App\Models\Estudiante as EstudianteDB;


class Estudiante extends Component
{
    public $curso;
    public $error = '';
    public $estudiante = '';
    public $estudiantes;

    public function mount($id)
    {
        $this->curso = Curso::find($id);
        $this->estudiantes = EstudianteDB::where('curso_id', $id)->get();
    }

    public function render()
    {
        return view('livewire.estudiante')
                ->extends('layouts.main')
                ->section('content');
    }
    public function addStudent()
    {
        if(str_contains($this->estudiante, "\t\n"))
        {
            $arregloEstudiantes = explode("\t\n", $this->estudiante);
        }else {
            $arregloEstudiantes = explode("\n", $this->estudiante);
        }

        foreach($arregloEstudiantes as $item)
        {
            EstudianteDB::create([
                'nombre'  => $item,
                'curso_id' => $this->curso->id
            ]);
        }
        $this->estudiantes = EstudianteDB::all();
        $this->estudiante = '';
    }
    public function eliminar($id)
    {
        //Eliminar el estudiante
        $estudianteEliminar = EstudianteDB::find($id);
        $estudianteEliminar->delete();
        //Cargar todos los estudiantes
        $this->estudiantes = EstudianteDB::all();
    }
}
