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

---

# YO:
Como deberia de plantear las relaciones entre tablas para que despues pueda consultar las academias de cada usuario, los cursos de cada academia y los alumnos matriculados en cada curso?

# CHATGPT:
Primero hay que identificar la cardinalidad de cada relación:

- Un usuario puede tener varias academias.
- Una academia puede ofrecer varios cursos.
- Un curso puede tener varios estudiantes y un estudiante puede estar matriculado en varios cursos.

En Laravel podemos representar estas relaciones mediante Eloquent. Lo recomendable es configurarlas en ambos modelos cuando corresponda, para poder consultar los datos desde cualquiera de los dos lados.

---

# YO:
Estoy configurando las relaciones de los modelos y no entiendo cuando usar belongsTo y cuando usar hasMany. Que relacion deberia tener Academy con Course?

# CHATGPT:
Hay que fijarse en qué representa cada modelo.
Una academia puede tener varios cursos, por lo que desde Academy utilizamos una relación hasMany.
Sin embargo, cada curso pertenece a una única academia, así que desde Course utilizamos belongsTo.
La clave está en que la relación debe coincidir con las claves foráneas que hemos definido en las migraciones.

---

# YO:
En la relacion entre Course y Student tenemos una tabla pivote con informacion adicional. Hay que hacer algo especial para que Laravel pueda trabajar con ella?

# CHATGPT:
Sí. En este caso utilizamos una relación muchos a muchos con belongsToMany.

Como la tabla intermedia no solo contiene las claves de los dos modelos, sino también el campo enrolled_at y los timestamps, debemos indicarle a Eloquent que esos campos también forman parte de la relación.

De esta manera podremos consultar la fecha de matriculación de cada estudiante en un curso.

---

# YO:
Al revisar las relaciones, como puedo saber si estoy usando bien el hasMany, belongsTo y belongsToMany?

# CHATGPT:
Una buena forma de comprobarlo es revisar cada relación junto con su clave foránea:

- user_id está en academies, por lo que Academy pertenece a User.
- academy_id está en courses, por lo que Course pertenece a Academy.
- course_id y student_id están en course_student, por lo que Course y Student tienen una relación muchos a muchos.

También es importante comprobar que los nombres de los métodos representen correctamente los datos que devuelven.

---

# YO:
Una vez creadas todas las tablas y configuradas las relaciones, como puedo comprobar que el trabajo de las migraciones esta terminado correctamente?

# CHATGPT:
Puedes revisar el estado de las migraciones para comprobar que todas se han ejecutado.

También conviene revisar que las claves foráneas coincidan con las relaciones de los modelos y que la tabla intermedia tenga su restricción única conjunta para evitar matrículas duplicadas.

Así puedes comprobar tanto la estructura de la base de datos como la configuración de Eloquent.

---
#


# YO:
Como tengo que crear la tabla intermedia course_student para una relacion muchos a muchos entre cursos y estudiantes? No me des el código.

# CHATGPT:
La podemos crear con una migración:

```bash
./vendor/bin/sail artisan make:migration create_course_student_table
```

En esa migración necesitaremos las dos claves foráneas (`course_id` y `student_id`), el campo `enrolled_at` y los timestamps.

Hay un detalle importante: no debemos poner `unique()` por separado en cada clave foránea, porque impediría que un curso tuviera varios estudiantes o que un estudiante estuviera en varios cursos.

Lo correcto es poner una restricción única conjunta:

```php
$table->unique(['course_id', 'student_id']);
```

Así evitamos que un mismo estudiante se matricule dos veces en el mismo curso.

---

# YO:
Como deberia de plantear las relaciones entre tablas para que despues pueda consultar las academias de cada usuario, los cursos de cada academia y los alumnos matriculados en cada curso?

# CHATGPT:
Las relaciones que necesitas son estas:

- User con Academy: uno a muchos.
- Academy con Course: uno a muchos.
- Course con Student: muchos a muchos.

En Laravel utilizaremos Eloquent para definirlas dentro de los modelos.

Por ejemplo, en User tendremos:

```php
public function academies()
{
    return $this->hasMany(Academy::class);
}
```

Esto permite obtener las academias de un usuario mediante `$user->academies`.

Vamos a configurar el resto de relaciones una por una.

---

# YO:
Estoy configurando las relaciones de los modelos y no entiendo cuando usar belongsTo y cuando usar hasMany. Que relacion deberia tener Academy con Course?

# CHATGPT:
En este caso necesitamos los dos métodos, dependiendo del modelo desde el que trabajemos.

En Academy utilizamos:

```php
public function courses()
{
    return $this->hasMany(Course::class);
}
```

Y en Course:

```php
public function academy()
{
    return $this->belongsTo(Academy::class);
}
```

La razón es que una academia puede tener muchos cursos, pero cada curso pertenece a una sola academia.

Fíjate también en que la clave `academy_id` está en la tabla `courses`, por eso utilizamos `belongsTo()` desde Course.

---

# YO:
En la relacion entre Course y Student tenemos una tabla pivote con informacion adicional. Hay que hacer algo especial para que Laravel pueda trabajar con ella?

# CHATGPT:
Sí. Para esta relación utilizamos `belongsToMany()`, ya que ambos modelos pueden tener varios registros relacionados.

En Course podemos definirla así:

```php
public function students()
{
    return $this->belongsToMany(Student::class)
                ->withPivot('enrolled_at')
                ->withTimestamps();
}
```

`withPivot('enrolled_at')` sirve para poder consultar la fecha de matriculación que guardamos en la tabla intermedia.

Por otro lado, `withTimestamps()` permite que Laravel gestione los campos `created_at` y `updated_at` de esa tabla.

También tendremos que configurar la relación inversa en Student, utilizando `belongsToMany(Course::class)`.

---

# YO:
Al revisar las relaciones, como puedo saber si estoy usando bien el hasMany, belongsTo y belongsToMany?

# CHATGPT:
Hay que comprobar dónde está guardada la clave foránea:

- `user_id` está en `academies`, así que Academy pertenece a User.
- `academy_id` está en `courses`, así que Course pertenece a Academy.
- `course_id` y `student_id` están en `course_student`, por lo que Course y Student tienen una relación muchos a muchos.

Por eso, en nuestro proyecto tenemos:

- User: `hasMany(Academy::class)`.
- Academy: `belongsTo(User::class)` y `hasMany(Course::class)`.
- Course: `belongsTo(Academy::class)` y `belongsToMany(Student::class)`.
- Student: `belongsToMany(Course::class)`.

---

# YO:
Ahora vamos a empezar con la autenticacion con Laravel Sanctum. Que tengo que modificar en el modelo User para poder generar tokens de acceso?

# CHATGPT:
Primero tenemos que preparar el modelo `User` para trabajar con Sanctum.

Para ello, debemos importar el trait `HasApiTokens`:

```php
use Laravel\Sanctum\HasApiTokens;
```

Y añadirlo a los traits de la clase:

```php
use HasApiTokens, HasFactory, Notifiable;
```

Esto permitirá utilizar el método `createToken()` para generar tokens de acceso cuando un usuario se registre o inicie sesión.

Además, mantendremos el resto de la configuración del modelo, incluida la protección de los campos `password` y `remember_token`.

---

# YO:
He añadido HasApiTokens al modelo User. Asi esta bien?
```php
<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function academies(): HasMany
    {
        return $this->hasMany(Academy::class);
    }
}
```

# CHATGPT:
Sí. El modelo está correctamente preparado para Sanctum.

Con esta modificación ya podemos generar tokens mediante:

```php
$token = $user->createToken('token_de_acceso')->plainTextToken;
```

El siguiente paso es crear un controlador para gestionar el registro, el inicio de sesión y el cierre de sesión de los usuarios.

---

# YO:
Como creo el controlador que va a gestionar la autenticacion?

# CHATGPT:
Podemos crearlo desde la terminal utilizando Artisan:

```bash
./vendor/bin/sail artisan make:controller AuthController
```

Este controlador contendrá tres métodos:

- `register()`: registrar un usuario y generar su token.
- `login()`: comprobar sus credenciales y generar un token.
- `logout()`: cerrar la sesión y eliminar el token utilizado.

---

# YO:
He ejecutado el comando y el controlador se ha creado correctamente.

alvlo@Alvaroloz05:~/proyectos/GestionAcademiasCursos$ ./vendor/bin/sail artisan make:controller AuthController

   INFO  Controller [app/Http/Controllers/AuthController.php] created successfully.  

alvlo@Alvaroloz05:~/proyectos/GestionAcademiasCursos$ 

Que codigo tengo que poner?

# CHATGPT:
Vamos a empezar por el método `register()`, que permitirá registrar nuevos usuarios.

En `app/Http/Controllers/AuthController.php` añadimos el siguiente código:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8',
        ]);

        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => $request->password,
        ]);

        $token = $user->createToken('token_de_acceso')->plainTextToken;

        return response()->json([
            'message'   => 'Usuario registrado correctamente',
            'user'      => $user,
            'token'     => $token,
        ], 201);
    }
}
```

Este método realiza varias operaciones:

1. Valida los datos recibidos mediante la petición.
2. Comprueba que el correo electrónico no esté registrado.
3. Crea el usuario en la base de datos.
4. Genera un token de acceso mediante Sanctum.
5. Devuelve una respuesta JSON con los datos del usuario y el token.

También aprovechamos la configuración que ya tenemos en el modelo `User`:

```php
'password' => 'hashed',
```

De esta forma, Laravel cifra automáticamente la contraseña al guardarla.

El código de estado `201` indica que el usuario se ha creado correctamente (*Created*).

---

---

# YO:
Ya tenemos añadido el metodo register. Como añadimos el inicio de sesión?

# CHATGPT:
Ahora vamos a implementar `login()`, que permitirá comprobar las credenciales de un usuario y generar un token de acceso.

Primero importamos la clase `Hash`:

```php
use Illuminate\Support\Facades\Hash;
```

Después añadimos el método a `AuthController`:

```php
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Credenciales incorrectas'
        ], 401);
    }

    $token = $user->createToken('token_de_acceso')->plainTextToken;

    return response()->json([
        'message' => 'Inicio de sesión correcto',
        'user' => $user,
        'token' => $token
    ], 200);
}
```

Este método realiza las siguientes operaciones:

1. Valida el correo electrónico y la contraseña.
2. Busca al usuario en la base de datos.
3. Comprueba que la contraseña introducida coincide con la contraseña almacenada mediante `Hash::check()`.
4. Si las credenciales son incorrectas, devuelve un error `401 Unauthorized`.
5. Si son correctas, genera un nuevo token de acceso con Sanctum y devuelve los datos del usuario.

---

# YO:
Como puedo comprobar que funcionan los metodos register y login?

# CHATGPT:
Podemos realizar las pruebas utilizando Postman.

Para comprobar el registro, creamos una petición:

- Método: `POST`.
- URL: `http://localhost/api/register`.
- Body → raw → JSON.

```json
{
    "name": "Alvaro",
    "email": "alvaro@example.com",
    "password": "12345678"
}
```

Al enviar la petición recibimos `201 Created`, confirmando que el usuario se ha registrado correctamente y que Sanctum ha generado un token.

Después probamos el inicio de sesión:

- Método: `POST`.
- URL: `http://localhost/api/login`.
- Body → raw → JSON.

```json
{
    "email": "alvaro@example.com",
    "password": "12345678"
}
```

La respuesta obtenida fue `200 OK`, con el mensaje de inicio de sesión correcto, los datos del usuario y un nuevo token.

De esta manera comprobamos que tanto el registro como el inicio de sesión funcionan correctamente.

---

# YO:
Funciona el registro y el inicio de sesión. Como añadimos el cierre de sesion?

# CHATGPT:
Para cerrar la sesión utilizaremos el método `logout()`.

Este método eliminará el token que está utilizando actualmente el usuario.

Añadimos el siguiente código a `AuthController`:

```php
public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Sesión cerrada correctamente'
    ], 200);
}
```

`currentAccessToken()` permite obtener el token utilizado en la petición actual y `delete()` lo elimina.

También debemos registrar la ruta en `routes/api.php`:

```php
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
```

Es importante utilizar el middleware `auth:sanctum`, ya que solamente los usuarios autenticados deben poder cerrar su sesión.

---

# YO:
Como compruebo que el cierre de sesion funciona correctamente?

# CHATGPT:
Podemos hacerlo mediante Postman.

Creamos una petición con estos datos:

- Método: `POST`.
- URL: `http://localhost/api/logout`.
- Authorization → Bearer Token.
- Introducimos el token obtenido al iniciar sesión.

Al enviar la petición recibimos:

```json
{
    "message": "Sesión cerrada correctamente"
}
```

El código de respuesta fue `200 OK`.

Esto confirma que el método `logout()` ha funcionado y que el token utilizado se ha eliminado.

---

# YO:
Hemos terminado el apartado de autenticación con Laravel Sanctum?

# CHATGPT:
Sí. Hemos implementado y probado las tres operaciones principales de autenticación:

- `register()`: registra un usuario y genera un token de acceso.
- `login()`: comprueba las credenciales y genera un nuevo token.
- `logout()`: elimina el token utilizado para cerrar la sesión.

También hemos configurado las rutas correspondientes en `routes/api.php` y utilizado el middleware `auth:sanctum` para proteger el cierre de sesión.

---

# YO:
Como era el comando para crear en controlador API para Academias?

# CHATGPT:
Para crear un controlador preparado para trabajar con una API REST utilizaremos Artisan con la opción --api:

```bash
./vendor/bin/sail artisan make:controller AcademyController --api
```

Esta opción genera los métodos necesarios para las operaciones CRUD, sin incluir `create()` ni `edit()`, ya que esos métodos están relacionados con formularios y vistas HTML.