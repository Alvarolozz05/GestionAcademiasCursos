# YO:
Como tengo que crear la tabla intermedia course_student para una relacion muchos a muchos entre cursos y estudiantes? No me des el código.

# CHATGPT:
Podemos crearla mediante:

```bash
./vendor/bin/sail artisan make:migration create_course_student_table
```

La migración tendrá las claves foráneas `course_id` y `student_id`, además de `enrolled_at` y los timestamps.

Para evitar que un estudiante se matricule dos veces en el mismo curso, utilizaremos una restricción única conjunta:

```php
$table->unique(['course_id', 'student_id']);
```

No debemos utilizar `unique()` individualmente en cada clave foránea, porque impediría que un curso tuviera varios estudiantes o que un estudiante estuviera matriculado en varios cursos.

Esta tabla es la tabla pivote de la relación N:N.