<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Alumno;

class AlumnoControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Prueba que la página de listado de alumnos se muestra correctamente
     * y que se listan los alumnos creados.
     */
    public function test_se_listan_alumnos(): void
    {
        // 1. Preparación (Arrange): Creamos dos alumnos para la prueba.
        $alumno1 = Alumno::factory()->create();
        $alumno2 = Alumno::factory()->create();

        // 2. Acción (Act): Hacemos una petición GET a la URL de la lista.
        $response = $this->get('/alumnos');

        // 3. Verificación (Assert): Verificamos que todo salió como se esperaba.
        $response->assertStatus(200); // La página respondió con "OK".
        $response->assertSee($alumno1->nombre); // El nombre del alumno 1 es visible.
        $response->assertSee($alumno2->nombre); // El nombre del alumno 2 es visible.
    }

    /**
     * Prueba que el formulario de creación de alumnos se muestra.
     */
    public function test_se_muestra_formulario_de_creacion_de_alumno(): void
    {
        $response = $this->get('/alumnos/create');
        $response->assertStatus(200);
        $response->assertSee('Agregar Nuevo Alumno');
    }

    /**
     * Prueba que el formulario de edición de un alumno se muestra.
     */
    public function test_se_muestra_formulario_de_edicion_de_alumno(): void
    {
        $alumno = Alumno::factory()->create();
        $response = $this->get("/alumnos/{$alumno->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Editar Alumno');
        $response->assertSee($alumno->nombre); // Verifica que el nombre del alumno esté en el formulario.
    }

    /**
     * Prueba que la página de detalle de un alumno se muestra.
     */
    public function test_se_muestra_detalle_de_alumno(): void
    {
        $alumno = Alumno::factory()->create();
        $response = $this->get("/alumnos/{$alumno->id}");
        $response->assertStatus(200);
        $response->assertSee('Detalle del Alumno');
        $response->assertSee($alumno->codigo);
    }

    /**
     * Prueba que se puede crear un nuevo alumno.
     */
    public function test_se_puede_crear_un_alumno(): void
    {
        // Usamos make() para crear los datos en memoria, sin guardarlos aún en la BD.
        $datosAlumno = Alumno::factory()->make()->toArray();
        
        // Hacemos una petición POST con los datos para crear el alumno.
        $response = $this->post('/alumnos', $datosAlumno);

        // Verificamos que fuimos redirigidos a la lista.
        $response->assertRedirect('/alumnos');
        // Verificamos que el alumno ahora SÍ existe en la base de datos.
        $this->assertDatabaseHas('alumnos', ['correo' => $datosAlumno['correo']]);
    }

    /**
     * Prueba que se puede editar un alumno existente.
     */
    public function test_se_puede_editar_un_alumno(): void
    {
        $alumno = Alumno::factory()->create();
        $nuevosDatos = [
            'nombre' => 'Nombre Editado',
            'codigo' => $alumno->codigo, // Mantenemos algunos datos
            'correo' => $alumno->correo,
            'fecha_nacimiento' => $alumno->fecha_nacimiento,
            'sexo' => $alumno->sexo,
            'carrera' => 'Carrera Editada',
        ];

        // Hacemos una petición PUT para actualizar el alumno.
        $response = $this->put("/alumnos/{$alumno->id}", $nuevosDatos);
        
        $response->assertRedirect('/alumnos');
        // Verificamos que la base de datos ahora tiene el nombre editado.
        $this->assertDatabaseHas('alumnos', ['nombre' => 'Nombre Editado']);
    }

    /**
     * Prueba que se puede eliminar un alumno.
     */
    public function test_se_puede_eliminar_un_alumno(): void
    {
        $alumno = Alumno::factory()->create();

        // Verificamos que el alumno existe antes de borrarlo.
        $this->assertDatabaseHas('alumnos', ['id' => $alumno->id]);

        // Hacemos una petición DELETE para eliminarlo.
        $response = $this->delete("/alumnos/{$alumno->id}");

        $response->assertRedirect('/alumnos');
        // Verificamos que el alumno ya NO está en la base de datos.
        $this->assertDatabaseMissing('alumnos', ['id' => $alumno->id]);
    }
}