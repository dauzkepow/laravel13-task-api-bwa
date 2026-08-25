BWA - Docker Laravel Rest API Sail
sumber = https://buildwithangga.com/tips/tutorial-install-laravel-13-dengan-docker-dan-bikin-projek-crud-api-pertama

- Analogi :
    - Docker Mesin virtual mini (apartement di gedung yang berbagi infrastruktur air, listrik dan terisolasi)
    - Docker = container pengiriman di pelabuhan
    - Dulu, barang dikirim dengan cara berbeda-beda, sering rusak atau hilang karena handling yang tidak konsisten.
    - Sekarang dengan container standar, barang apapun bisa dikirim ke mana saja dengan aman'
    - Container di-load di China, dibongkar di Rotterdam, isinya tetap utuh.
    - Docker melakukan hal yang sama untuk aplikasi — environment development kamu bisa "dikirim" ke laptop teman atau server production tanpa perubahan sedikitpun.

Laravel Sail Good Practice : - gunakan WSL 2 - Gunakan Docker untuk setiap project laravel baru - selalu specify PHP version di docker-compose.yml - Commit docker-compose.yml ke repository. - Buat README.md yang menjelaskan cara setup project. - settings docker WSL 2 ke RAM 4GB

- membuat project bernama "task-manager-api".
- download Laravel installer script dan menjalankannya
- Script akan membuat folder baru bernama task-manager-api
- dan menginstall docker serta Laravel beserta Sail di dalamnya.
  curl -s "https://laravel.build/task-manager-api" | bash

cd task-manager-api

- start sail pertama kali di background
  ./vendor/bin/sail up -d

- buka browser
  http://localhost

[pastikan sudah running]

- atau cara-2 lebih banyak control atas proses instalasi
  composer create-project laravel/laravel task-manager-api
  cd task-manager-api
  composer require laravel/sail --dev
  php artisan sail:install

- melihat status container
  ./vendor/bin/sail ps

- melihat logs
  ./vendor/bin/sail logs

- hentikan sail semua containers tapi data di database tetap tersimpan berkat Docker volumes.
  ./vendor/bin/sail down

- setup alias untuk sail command
  ubah ./vendor/bin/sail menjadi sail agar lebih ringkas

untuk MAC / Linux
buka file ~/.bashrc lalu tambahkan
alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'

simpan dan jalankan source ~/.bashrc

Windows dengan PowerShell, buka PowerShell profile dengan notepad $PROFILE dan tambahkan:
function sail { if (Test-Path sail) { sh sail @args } else { sh vendor/bin/sail @args } }

Sekarang kamu bisa menggunakan sail up, sail down, sail artisan, dan sebagainya.

- struktur folder :
  task-manager-api/
  ├── app/ # Core application code
  │ ├── Http/
  │ │ ├── Controllers/ # Controllers
  │ │ └── Middleware/ # HTTP Middleware
  │ ├── Models/ # Eloquent Models
  │ └── Providers/ # Service Providers
  ├── bootstrap/ # Framework bootstrap files
  ├── config/ # Configuration files
  ├── database/
  │ ├── factories/ # Model Factories
  │ ├── migrations/ # Database Migrations
  │ └── seeders/ # Database Seeders
  ├── public/ # Public assets (entry point)
  ├── resources/
  │ ├── css/ # CSS files
  │ ├── js/ # JavaScript files
  │ └── views/ # Blade templates
  ├── routes/
  │ ├── api.php # API routes
  │ ├── console.php # Console commands
  │ └── web.php # Web routes
  ├── storage/ # Generated files, logs, cache
  ├── tests/ # Test files
  ├── vendor/ # Composer dependencies
  ├── .env # Environment variables
  ├── artisan # Artisan CLI
  ├── composer.json # PHP dependencies
  ├── docker-compose.yml # Docker configuration (Sail)
  └── package.json # NPM dependencies

- command sail

# Start containers

sail up -d

# Stop containers

sail down

# View running containers

sail ps

# View logs

sail logs
sail logs -f # Follow logs in real-time

# Run Artisan commands

sail artisan migrate
sail artisan make:model Task
sail artisan make:controller TaskController

# Run Composer commands

sail composer install
sail composer require laravel/sanctum

# Run NPM commands

sail npm install
sail npm run dev

# Access MySQL CLI

sail mysql

# Access Redis CLI

sail redis

# Run PHP commands

sail php --version
sail php artisan tinker

# Run tests

sail test
sail test --filter TaskTest

# Access shell inside container

sail shell
sail root-shell # As root user

- File .env dan konfigurasi database
  APP_NAME=Laravel
  APP_ENV=local
  APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxx
  APP_DEBUG=true
  APP_URL=http://localhost

APP_NAME = bisa diganti pastikan pakai tanda petik " "
APP_ENV adalah local untuk development dan akan menjadi production saat deploy.
APP_DEBUG harus true saat development agar error messages ditampilkan lengkap, tapi wajib false di production untuk security.

- konfigurasi untuk MySQL :
  DB_CONNECTION=mysql
  DB_HOST=mysql
  DB_PORT=3306
  DB_DATABASE=laravel
  DB_USERNAME=sail
  DB_PASSWORD=password

DB_HOST = konek ke service container mysql

- konfigurasi untuk Redis :
  REDIS_HOST=redis
  REDIS_PASSWORD=null
  REDIS_PORT=6379

REDIS_HOST = konek ke service container redis

- ubah driver session dan cache ke redis :
  SESSION_DRIVER=redis
  CACHE_STORE=redis
  QUEUE_CONNECTION=redis

Dengan konfigurasi ini, sessions, cache, dan queues semuanya menggunakan Redis yang lebih performant dibanding file-based storage.

- Connect Database dengan TablePlus
  download + install

buat koneksi baru
klik + atau create a new connection
pilih Mysql sebagai database type

isi connection details :
Name: Task Manager API (Local)
Host: 127.0.0.1 [ 127.0.0.1 karena akses dari luar docker = dari PC windows ]
Port: 3306
User: sail
Password: password
Database: laravel

klik test = pastikan berhasil
klik konek = bisa browse database, melihat tables, dan menjalankan queries langsung

- Jalankan migration pertama
  sail artisan migrate
  [ pastikan DONE ]

buka tableplus lalu refresh pastikan sudah ada tables baru
cache, cache_locks, failed_jobs, job_batches, jobs, migrations, password_reset_tokens, sessions, dan users

- Memahami Default Tables
  table = user
  id -- Primary key
  name -- User's name
  email -- Unique email
  email_verified_at -- Timestamp verification
  password -- Hashed password
  remember_token -- For "remember me" feature
  created_at -- Timestamp creation
  updated_at -- Timestamp last update

table cache dan cache_locks :
jika pilih database sebagai cache driver
karena sudah set CACHE_STORE = redis, tables ini tidak digunakan tapi tetap untuk fallback

table jobs,job_batches,failed_jobs :
untuk queue system saat kamu dispatch background jobs mereka disimpan disini jika menggunakan database queue driver
dengan QUEUE_CONNECTION = redis, jobs akan disimpan di redis, tapi table ini tetap berguna untuk failed jobs tracking

table sessions :
untuk session storage jika menggunakan database session driver
dengan SESSION_DRIVER = redis, session disimpan di redis
table password_reset_tokens :
untuk fitur forgot password - simpan token sementara untuk reset password

- Environment-Specific Configuration
  Laravel membaca configuration. File .env adalah level teratas
  tapi Laravel juga punya configuration files di folder config/
  Buka config/database.php dan lihat bagaimana MySQL dikonfigurasi:

'mysql' => [
....
function env() membaca nilai dari file .env
parameter kedua = default value jika environment variable tidak di-set
Ini memberikan flexibilitas — development dan production bisa menggunakan config file yang sama dengan .env yang berbeda.
Untuk production, kamu jangan pernah commit file .env.

- Testing Database Connection via Tinker
  Laravel Thinker (REPL = Read Eval Print Loop) untuk interaksi dengan aplikasi secara interaktif
  sangat berguna untuk testing dan debuging

    sail artisan tinker
    - di dalam tinker jalankan query sederhana ini :
        > > > DB::connection()->getPDO();
        > > > => PDO {#5252
                       inTransaction: false,
                       attributes: {
                         ERRMODE: "EXCEPTION",
                         // ...
                       },
        }

    [ Jika output seperti di atas, koneksi database berhasil ]
    - coba query table users :
      \App\Models\User::count();
      => 0

    [ hasilnya 0 karena belum ada user ]
    - create user langsung dari tinker :
      \App\Models\User::create([
      'name' => 'Test User',
      'email' => 'test@example.com',
      'password' => bcrypt('password'),
      ]);

    - keluar dari tinker
      exit

    Good Practice :
    jangan commit file .env ke repository
    gunakan strong password untuk DB_PASSWORD biasakan security-first mindset
    set CACHE_STORE dan SESSION_DRIVER ke redis untuk performance lebih baik

- Konsep Model dan Migration di Laravel
  Model = representasi dari data dalam bentuk OOP class
  setiap model = satu table di database
  Migration = version control database schema

    migration bisa di run forward (migrate) dan backward (rollback)
    jika ada kesalahan cukup rollback, perbaiki, lalu jalankan lagi tanpa mengubah langsung ke database

- Membuat Model Task dengan Migration
  sail artisan make:model Task -m
  [ -m artinya buatkan migration file sekalian ]
    - Menulis migration table task
      public function up(): void
      {
      Schema::create('tasks', function (Blueprint $table) {
      $table->id(); // kolom id sebagai primary key dengan auto-increment
      $table->string('title'), // varchar(255), tanpa nullable() kolom ini wajib diisi
      $table->text('description')->nullable(); // text lebih panjang, nullable() boleh kosong
      $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending'); // enum
      $table->date('due_date')->nullable(); // untuk deadline task
      $table->unsignedTinyInteger('priority')->default(1); // Tiny = nilai kecil, unsigned tidak perlu nilai negatif
      $table->timestamps(); // buat kolom created_at dan updated_at

                      	// index untuk kolom yang sering digunakan dalam query WHERE atau ORDER BY
                      	// meningkatkan performa query secara signifikan
                      	$table->index('status');
                      	$table->index('due_date');
                      	$table->index('priority');
                      });

        }

- Menggunakan PHP Attributes Baru di Laravel 13, kombinasi attributes dan method
  buka app/Models/Task.php
  // cara baru Laravel 13
  // kombinasi attributes dan method
  #[Fillable(['title', 'description', 'status', 'due_date', 'priority'])]
  class Task extends Model
  {
  use HasFactory; // trait untuk testing dan seeding

                  	// valid status constants for type safety
                  	public const STATUS_PENDING = 'pending';
                  	public const STATUS_IN_PROGRESS = 'in_progress';
                  	public const STATUS_COMPLETE = 'completed';

                  	// definisi type casting
                  	// due_date akan otomatis di-convert ke Carbon instance datetime library Laravel
                  	// priority selalu integer
                  	protected function casts(): array
                  	{
                  		return [
                  			'due_date' => 'date',
                  			'priority' => 'integer',
                  		];
                  	}

                  	// Scopes (scopePending, scopeCompleted, dll) reusable query constraints
                  	// Daripada menulis Task::where('status', 'pending')->get() berulang-ulang,
                  	// kamu cukup tulis Task::pending()->get()


                  	// scope for pending tasks
                  	public function scopePending($query)
                  	{
                  		return $query->where('status', self::STATUS_PENDING);
                  	}

                  	// scope for completed tasks
                  	public function scopeCompleted($query)
                  	{
                  		return $query->where('status', self::STATUS_COMPLETED);
                  	}

                  	// scope for tasks due today
                  	public function scopeDueToday($query)
                  	{
                  		return $query->whereDate('due_date', today());
                  	}

                  	// scope for overdue tasks
                  	public function scopeOverdue($query)
                  	{
                  		return $query->where('status', '!=', self::STATUS_COMPLETED)
                  					->whereDate('due_date', '<', today());
                  	}
                  }

                  /*
                  	- deklarasi di atas class, clean
                  	- #[Table('table_name')] untuk specify table name
                  	- #[Fillable([...])] untuk mass assignment
                  	- #[Guarded([...])] kebalikan dari fillable
                  	- #[Hidden([...])] untuk hide attributes saat serialization
                  	- #[Visible([...])] kebalikan dari hidden
                  */

    - Running Migration
      sail artisan migrate
      [ pastikan DONE ]

    buka tableplus lalu refresh akan ada tables baru tasks dengan kolom yang sudah didefinisikan
    - coba buat task dengan tinker
      sail artisan tinker

        > > > use App\Models\Task;
        > > > Task::create([
        > > >
        > > > > > > ... 'title' => 'Learn Laravel 13',
        > > > > > > ... 'description' => 'Complete the CRUD API tutorial',
        > > > > > > ... 'status' => 'pending',
        > > > > > > ... 'priority' => 3,
        > > > > > > ... ]);

        Task::pending()->count();
        Task::completed()->count();

- Good Practice
  gunakan PHP attributes untuk model baru , clean
  selalu migration setiap perubahan schema, jangan pernah ALTER TABLE langsung di database
  gunakan meaningful column names dengan snake_case, untuk automapping
  tambahkan indexes untuk kolom yang sering di-query. untuk performa query meningkat
  definisikan constants untuk enum values, type safety dan autocomplete

- API Controller dengan Resource Route
  fokus pada data exchange dalam format JSON
  index (list semua),
  create (form untuk membuat),
  store (proses simpan),
  show (detail satu item),
  edit (form untuk edit),
  update (proses update),
  dan destroy (hapus)

    WEB = 7 method --resource ( index, create , store, show, edit , update, destroy )
    API = 5 method --api ( index, store, show, update, destroy ), create dan edit dihandle frontend

- Membuat API Controller
  sail artisan make:controller TaskController --api

    Request $request untuk methods yang menerima data (store, update)
	$id untuk methods yang perlu identifier (show, update, destroy)

- Memahami 5 method di API Resource Controller
  index() — GET /api/tasks
  -> mengembalikan list semua tasks, biasanya dengan pagination untuk menghindari loading ribuan record
  response berupa array of task objects

    store(Request $request) - POST /api/tasks
    -> menerima data dari request body, validate, lalu simpan task baru ke database
    response berupa task object yang baru dibuat dengan HTTP status 201 created

    show($id) - GET /api/tasks/{id}
    -> mengambil satu task berdasarkan ID, jika tidak ditemukan response 404 not found
    jika ditemukan response berupa task object

    udate(Request $request, $id) - PUT /api/tasks/{id}
    -> menerima data update dari request body, validate, lalu update task yang sudah ada
    PUT untuk full update semua fields
    PATCH untuk partial update beberapa fields
    response berupa task object yang sudah diupdate

    destroy($id) - DELETE /api/tasks/{id}
    -> menghapus task berdasarkan ID, response bisa berupa 204 no content tanpa body
    atau 200 dengan message konfirmasi

- Register Route dengan Route::apiResource()
  mendaftarkan route agar controller bisa diakses via HTTP
  sail artisan install:api
  routes/api.php
      <?php
      
                  use Illuminate\Http\Request;
                  use Illuminate\Support\Facades\Route;
                  use App\Http\Controllers\TaskController;
      
                  Route::get('/user', function (Request $request) {
                  	return $request->user();
                  })->middleware('auth:sanctum');
      
                  // Task API Routes, secara otomatis mendaftarkan 5 route sesuai dengan 5 method di controller
                  Route::apiResource('tasks', TaskController::class);
      
              - melihat routes yang terdaftar :
                sail artisan route:list
              - Analogi = API Resource = resepsionis hotel
                lihat daftar kamar avaiable (index)
                check-in (store)
                minta info kamar (show)
                extend stay atau pindah kamar (update)
                check-out (destroy)


- Route Model Binding
  parameter route list ditulis sebagai {task} bukan {id} ini adalah hint untuk fitur powerful laravel
  otomatis mengambil model dari database berdasarkan ID di URL
- Update TaskController.php untuk menggunakan Route Model Binding :
  ganti semua string $id menjadi Task $task di methods show, update, dan destroy
	otomatis Task::findOrFail($id) dan pass hasilnya ke method
  jika tidak ditemukan otomatis return response 404

- Membuat API Resource untuk Response Formatting
  menentukan API Respon, generate API Resource untuk Task :
  sail artisan make:resource TaskResource

    [ File dibuat di app/Http/Resources/TaskResource.php ]

    public function toArray(Request $request): array
    {
    return [
    'id' => $this->id,
    'title' => $this->title,
    'description' => $this->description,
    'status' => $this->status,
    'priority' => $this->priority,
    'due_date' => $this->due_date?->format('Y-m-d'),
    'is_overdue' => $this->due_date && $this->due_date->isPast() && $this->status !== 'completed',
    'created_at' => $this->created_at->toISOString(),
    'updated_at' => $this->updated_at->toISOString(),
    ];
    }

- Testing Route dengan curl
  pastikan sail running ( sail up -d )

    dengan curl terminal :
    curl http://localhost/api/tasks
    [response kosong karena method index belum diimplementasi]
    [pastikan tidak ada error]

- Testing dengan Postman
  buat collection baru dengan nama "Task Manager API"
  GET http://localhost/api/tasks - Get All Tasks
  POST http://localhost/api/tasks - Create Task
  GET http://localhost/api/tasks/1 - Get Task by ID
  PUT http://localhost/api/tasks/1 - Update Task
  DELETE http://localhost/api/tasks/1 - Delete Task

    Set header Accept: application/json untuk semua requests agar Laravel tahu kita expect JSON response.

- Good Practice
    - Gunakan --api flag untuk controller yang hanya handle API, Menghindari methods yang tidak perlu (create, edit).
    - Pakai Route::apiResource() untuk RESTful routes. Satu baris menggantikan 5 route definitions.
    - Gunakan Route Model Binding untuk cleaner code. Laravel handle query dan 404 automatically.
    - Buat API Resource untuk setiap model. Konsistensi response format dan kontrol atas exposed data.
    - Set Accept header ke application/json. Laravel akan return JSON error responses bukan HTML.
- Implementasi Logic CRUD - Create dan Read (Form Request untuk validasi yang reusable)
  index = mendapatkan semua task
  store = buat task baru
  show = dapatkan detail satu task
  update = perbarui data satu task
  destroy = hapus task
- Implement index() - Get All Task dengan Pagination
  dengan pagination jangan semua record bisa berat
  Buka app/Http/Controllers/TaskController.php dan update method index:
  public function index(Request $request)
  {
  // memulai query builder tanpa langsung execute
  $query = Task::query();

                  	// Filter by status if provided
                  	if ($request->has('status')) {
                  		$query->where('status', $request->status);
                  	}

                  	// Filter by priority if provided
                  	if ($request->has('priority')) {
                  		$query->where('priority', $request->priority);
                  	}

                  	// Client bisa request GET /api/tasks?status=pending untuk hanya mendapatkan pending tasks.

                  	// search menggunakan LIKE query tasks by title, % di kedua sisi berarti match anywhere in string
                  	if ($request->has('search')) {
                  		$query->where('title', 'like', '%' . $request->search . '%');
                  	}

                  	// Sort by parameters sort dan direction (default: created_at desc)
                  	$sortField = $request->get('sort', 'created_at');
                  	$sortDirection = $request->get('direction', 'desc');
                  	$query->orderBy($sortField, $sortDirection);

                  	// paginate result (default: 15 per page)
                  	$perPage = $request->get('per_page', 15);
                  	$tasks = $query->paginate($perPage);

                  	// wrap hasil pagination dengan API Resource, respon terformat sesuai di TaskResource
                  	return TaskResource::collection($tasks);
                  }

- tes dengan postman
  http://localhost/api/tasks/

- Membuat Form Request untuk Validation
  untuk method store() pastikan data valid dan reusable

    sail artisan make:request StoreTaskRequest

    app/Http/Requests/StoreTaskRequest.php:
      <?php
    
                  namespace App\Http\Requests;
    
                  use Illuminate\Contracts\Validation\ValidationRule;
                  use Illuminate\Foundation\Http\FormRequest;
                  use Override;
                  use App\Models\Task;
    
                  class StoreTaskRequest extends FormRequest
                  {
                  	/**
                  	 * Determine if the user is authorized to make this request.
                  	 */
                  	public function authorize(): bool
                  	{
                  		return true; // pilih false jika sudah implementasi authentication
                  	}
    
                  	/**
                  	 * Get the validation rules that apply to the request.
                  	 *
                  	 * @return array<string, ValidationRule|array<mixed>|string>
                  	 */
                  	public function rules(): array
                  	{
                  		return [
                  			'title' => ['required', 'string', 'max:255'], // wajib diisi (required), harus string, maksimal 255 karakter.
                  			'description' => ['nullable', 'string', 'max:5000'], // boleh kosong, maksimal 5000 karakter
                  			'status' => ['sometimes', 'string', 'in:pending,in_progress,completed'], // salah satu nilai yang valid
                  			'due_date' => ['nullable', 'date', 'after_or_equal:today'], // boleh kosong, jika diisi harus format date dan tidak boleh di masa lalu.
                  			'priority' => ['sometimes', 'integer', 'min:1', 'max:5'], // optional, integer antara 1-5.
                  		];
                  	}
    
                  	// custom message for validation rules yang lebih user-friendly
                  	public function messages(): array
                  	{
                  		return [
                  			'title.required' => 'Task title is required',
                  			'title.max' => 'Task title cannot exceed 255 characters',
                  			'status.in' => 'Status must be one of: pending, in_progress, completed',
                  			'due_date.after_or_equal' => 'Due date cannot be in the past',
                  			'priority.min' => 'Priority must be between 1 and 5',
                  			'priority.max' => 'Priority must be between 1 and 5',
                  		];
                  	}
    
                  	// Prepare data for validation, dijalankan sebelum validasi, set default value status dan default priority
                  	protected function prepareForValidation(): void
                  	{
                  		$this->merge([
                  			'status' => $this->status ?? Task::STATUS_PENDING,
                  			'priority' => $this->priority ?? 1,
                  		]);
                  	}
                  }


- Implement store() - Create New Task dengan Form Request yang sudah dibuat
  public function store(StoreTaskRequest $request)
    {
        // return array hanya berisi fields yang sudah di-validate
        // lebih aman daripada $request->all()
        $task = Task::create($request->validated());
  return (new TaskResource($task))
  ->response()
  ->setStatusCode(201);
  }

- Implement show() - Get Single Task
  public function show(Task $task)
	{
		$task->load(['comments', 'attachments']); // include related data comments atau attachments
        return new TaskResource($task);
  }

- Analogi :
  Form Request Validation = secutity check di bandara
  sebelum penumpang (data) masuk ke pesawat (database) harus melewati pemeriksaan dulu
  aturan jelas :
  tidak boleh bawa cairan lebih 100ml = field tidak boleh lebih dari X karakter
  tidak boleh bawa benda tajam = field tidak boleh berisi nilai invalid
  jika melanggar langsung ditolak = validation error message
- Testing Postman
  [Test-1 Task Sukses]
  Method: POST
  URL: http://localhost/api/tasks
  Headers:
    - Accept: application/json
    - Content-Type: application/json
      Body (raw JSON):
      {
      "title": "Complete Laravel 13 Tutorial",
      "description": "Finish all 10 parts of the CRUD API tutorial",
      "priority": 4,
      "due_date": "2026-05-15"
      }

    [Expected Response 201 created]
    {
    "data": {
    "id": 2,
    "title": "Complete Laravel 13 Tutorial",
    "description": "Finish all 10 parts of the CRUD API tutorial",
    "status": "pending",
    "priority": 4,
    "due_date": "2026-05-15",
    "is_overdue": false,
    "created_at": "2026-05-07T12:30:00.000000Z",
    "updated_at": "2026-05-07T12:30:00.000000Z"
    }
    }

    Test 2: Create Task (Validation Error)
    Method: POST
    URL: http://localhost/api/tasks
    Headers:
    - Accept: application/json
    - Content-Type: application/json
      Body (raw JSON):
      {
      "description": "Task without title",
      "priority": 10
      }

    [Expected Response (422 Unprocessable Entity):]
    {
    "message": "The title field is required. (and 1 more error)",
    "errors": {
    "title": ["Task title is required."],
    "priority": ["Priority must be between 1 and 5."]
    }
    }

    Test 3: Get All Tasks
    Method: GET
    URL: http://localhost/api/tasks
    Headers:
    - Accept: application/json

    Test 4: Get All Tasks with Filters
    Method: GET
    URL: http://localhost/api/tasks?status=pending&sort=priority&direction=desc
    Headers:
    - Accept: application/json

    Test 5: Get Single Task (Success)
    Method: GET
    URL: http://localhost/api/tasks/1
    Headers:
    - Accept: application/json

    Test 6: Get Single Task (Not Found)
    Method: GET
    URL: http://localhost/api/tasks/999
    Headers:
    - Accept: application/json

- Good Practice
    - selalu validasi input sebelum save ke database
    - Form Request untuk validasi logic yang reusable, pisahkan dari controller agar clean
    - API Resource konsistensi JSON struktur semua respon
    - implementasi pagination untuk list endpoints
    - gunakan HTTP status (200 success, 201 created, 422 validation error, 404 not found)

- Implement Logic Update dan DELETE
  buat form request untuk Update
  sail artisan make:request UpdateTaskRequest
  Edit file app/Http/Requests/UpdateTaskRequest.php:
  class UpdateTaskRequest extends FormRequest
  {
  /\*\*
  _ Determine if the user is authorized to make this request.
  _/
  public function authorize(): bool
  {
  return true; // Will implement proper auth later
  }

                  	/**
                  	 * Get the validation rules that apply to the request.
                  	 *
                  	 * @return array<string, ValidationRule|array<mixed>|string>
                  	 */
                  	public function rules(): array
                  	{
                  		return [
                  			'title' => ['sometimes', 'required', 'string', 'max:255'],
                  			'description' => ['nullable', 'string', 'max:5000'],
                  			'status' => ['sometimes', 'string', 'in:pending,in_progress,completed'],
                  			'due_date' => ['nullable', 'date'],
                  			'priority' => ['sometimes', 'integer', 'min:1', 'max:5'],
                  		];
                  	}

                  	public function messages(): array
                  	{
                  		return [
                  			'title.required' => 'Task title is required',
                  			'title.max' => 'Task title cannot exceed 255 characters',
                  			'status.in' => 'Status must be one of: pending, in_progress, completed',
                  			'priority.min' => 'Priority must be between 1 and 5',
                  			'priority.max' => 'Priority must be between 1 and 5',
                  		];
                  	}
                  }

                  - Rule title 'sometimes' rule hanya di-apply jika field ada di request, memungkinkan partial update beberapa field saja
                  - Kombinasi sometimes dan required berarti jika title disertakan di request, wajib diisi
                  - Rule due_date tidak diperlukan karena untuk update mempertahankan due date yang sudah lewat untuk history purpose

- Implement Update() - update existing task
  Sekarang implement method update di controller:

    use App\Http\Requests\UpdateTaskRequest;

    /\*\*
    - Update the specified resource in storage.
      \*/
      public function update(UpdateTaskRequest $request, Task $task)
	{
		$task->update($request->validated());
      return new TaskResource($task);
      }

- Implement destroy() - hapus task
  Method destroy menghapus task dari database:

    /\*\*
    - Remove the specified resource from storage.
      \*/
      public function destroy(Task $task)
      {
      $task->delete();
      return response()->json([
      'message' => 'Task deleted successfully'
      ]);
      }

- Soft Delete vs Hard DELETE
  hard delete = data benar benar dihapus dari database (tidak ideal)
  bagaimana user tidak sengaja delete?
  bagaimana dengan audit trail?
  bagaimana dengan data yang di-reference oleh records lain?
  soft delete solusinya, Laravel menandai record dengan timestamp di kolom delete_at
  record masih ada di database tapi tidak muncul di query normal
- Implement Soft DELETE
  buat migration untuk menambah kolom :
  sail artisan make:migration add_soft_deletes_to_tasks_table

    Edit migration yang dibuat:
      <?php
    
              use Illuminate\Database\Migrations\Migration;
              use Illuminate\Database\Schema\Blueprint;
              use Illuminate\Support\Facades\Schema;
    
              return new class extends Migration
              {
              	public function up(): void
              	{
              		Schema::table('tasks', function (Blueprint $table) {
              			$table->softDeletes();
              		});
              	}
    
              	public function down(): void
              	{
              		Schema::table('tasks', function (Blueprint $table) {
              			$table->dropSoftDeletes();
              		});
              	}
              };
    
              Jalankan migration:
              sail artisan migrate
    
              Kemudian update model Task untuk menggunakan SoftDeletes trait:
              <?php
    
              namespace App\Models;
    
              use Illuminate\Database\Eloquent\Model;
              use Illuminate\Database\Eloquent\SoftDeletes;
              use Illuminate\Database\Eloquent\Attributes\Fillable;
              use Illuminate\Database\Eloquent\Factories\HasFactory;
    
              #[Fillable(['title', 'description', 'status', 'due_date', 'priority'])]
              class Task extends Model
              {
              	use HasFactory, SoftDeletes;
    
              	// ... rest of the model
              }
    
              - Sekarang saat memanggil $task-delete(), laravel akan set delete_at ke timestamp current bukan hapus row
              - Query normal seperti Task::all() atau Task::find($id) otomatis exclude soft-delete records
    
              Untuk include soft-deleted records:
              // Include soft-deleted
              Task::withTrashed()->get();
    
              // Only soft-deleted
              Task::onlyTrashed()->get();
    
              // Check if soft-deleted
              $task->trashed(); // returns boolean
    
              // Untuk restore soft-deleted record:
              $task->restore();
    
              // Untuk force delete (benar-benar hapus dari database):
              $task->forceDelete();


- Analogi :
  soft delete = pindahkan file ke recycle bin
  saat delete file tidak langsung hilang permanen, masih ada di recycle bin dan bisa di-restore
  hard delete = shift+delete hapus permanen tanpa masuk recycle bin
  untuk data penting perlu diaudit selalu pakai soft-delete dulu, bisa schedule job untuk permanent delete soft-delete records yang sudah lebih dari 30 hari

- Opsional: Endpoint untuk Restore delete tasks
  routes/api.php
  // withTrashed() memungkinkan Route Model Binding menemukan soft-deleted records.
  Route::post('tasks/{task}/restore', [TaskController::class, 'restore'])
  ->withTrashed();

    app/Http/Controllers/TaskController
    public function restore(Task $task)
	{
		$task->restore();
		
		return new TaskResource($task);
    }

- HTTP Status Code yang Tepat untuk API Profesional
    - GET (index, show) gunakan 200 OK jika sukses dan 404 Not Found jika tidak ditemukan
    - POST (store) gunakan 201 Created jika berhasil membuat resource, 422 jika validasi gagal, 400 Bad Request untuk error lain terkait request
    - PUT/PATCH (update) gunakan 200 OK jika berhasil update, 404 Not Found jika resource tidak ditemukan, 422 jika validasi gagal
    - DELETE (destroy) gunakan 200 OK dengan message jika berhasil, 404 Not Found jika resource tidak ditemukan

    General Error Code :
    401 Unauthorized jika tidak authenticated
    403 Forbidden jika authenticated tapi tidak punya permission
    500 Internal Server Error untuk unexpected server error

- Handling Not Found Error Gracefully
  untuk lebih konsisten, bisa customize error handling di bootstrap/app.php (Laravel 13)
  use Illuminate\Database\Eloquent\ModelNotFoundException;

    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->wantsJson()) {
    return response()->json([
    'message' => 'Resource not found'
    ], 404);
    }
    });
    })->create();

    Sekarang ModelNotFoundException akan return JSON response yang konsisten untuk API requests.

- Testing Update dan Delete dengan Postman
  Test Update (Success):

    Method: PUT (atau PATCH)
    URL: http://localhost/api/tasks/1
    Headers:
    - Accept: application/json
    - Content-Type: application/json
      Body (raw JSON):
      {
      "title": "Learn Laravel 13 - Updated",
      "status": "in_progress"
      }

    Test Update Partial (hanya ubah satu field):
    Method: PATCH
    URL: http://localhost/api/tasks/1
    Headers:
    - Accept: application/json
    - Content-Type: application/json
      Body (raw JSON):
      {
      "priority": 5
      }

    Test Delete:
    Method: DELETE
    URL: http://localhost/api/tasks/1
    Headers:
    - Accept: application/json

- Good Practice
  gunakan soft delete untuk data yang mungkin perlu di-restore (audit trail)
  return 200 dengan message untuk delete agar mudah di mengerti tim frontend
  handle 404 Not Found dengan response informatif
  validate update request sama ketatnya dengan create
  log delete operations untuk audit trail (logging siapa yang delete dan kapan)

- Testing API dengan Postman dan Automated Tests
  Buka Postman
  Buat Collection baru = Task Manager API
  Klik icon gear di pojok kanan atas, buat environment baru bernama "Local Development":
  Variable : base_url
  Initial Value : http://localhost
  Current Value : http://localhost

                  Variable		: api_prefix
                  Initial Value	: /api
                  Current Value	: /api

                  Sekarang di setiap request, kamu bisa pakai {{base_url}}{{api_prefix}}/tasks sebagai URL
                  Saat pindah ke staging atau production, cukup ganti environment tanpa edit semua requests.

- Testing Semua Endpoints CRUD
    1.  GET ALL Tasks
        Name: Get All Tasks
        Method: GET
        URL: {{base_url}}{{api_prefix}}/tasks
        Headers:
        - Accept: application/json

        Test Script (di tab Tests)
        pm.test("Status code is 200", function () {
        pm.response.to.have.status(200);
        });

            pm.test("Response has data array", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData).to.have.property('data');
            	pm.expect(jsonData.data).to.be.an('array');
            });

            pm.test("Response has pagination meta", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData).to.have.property('meta');
            	pm.expect(jsonData.meta).to.have.property('current_page');
            });

    2.  GET All Tasks with Filters
        Name: Get Tasks (Filtered)
        Method: GET
        URL: {{base_url}}{{api_prefix}}/tasks?status=pending&sort=priority&direction=desc
        Headers:
        - Accept: application/json

        Test Script :
        pm.test("Status code is 200", function () {
        pm.response.to.have.status(200);
        });

        pm.test("Response has data array", function () {
        var jsonData = pm.response.json();
        pm.expect(jsonData).to.have.property('data');
        pm.expect(jsonData.data).to.be.an('array');
        });

        pm.test("Response has pagination meta", function () {
        var jsonData = pm.response.json();
        pm.expect(jsonData).to.have.property('meta');
        pm.expect(jsonData.meta).to.have.property('current_page');
        });

    3.  POST Create Task
        Name: Create Task
        Method: POST
        URL: {{base_url}}{{api_prefix}}/tasks
        Headers:
        - Accept: application/json
        - Content-Type: application/json
          Body (raw JSON):
          {
          "title": "Test Task from Postman",
          "description": "This task was created via Postman",
          "priority": 3,
          "due_date": "2026-06-01"
          }

        Test Script :
        pm.test("Status code is 201", function () {
        pm.response.to.have.status(201);
        });

            pm.test("Task is created with correct data", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData.data.title).to.eql("Test Task from Postman");
            	pm.expect(jsonData.data.status).to.eql("pending");
            });

            // Save task ID for subsequent tests
            if (pm.response.code === 201) {
            	var jsonData = pm.response.json();
            	pm.environment.set("task_id", jsonData.data.id);
            };

    4.  GET Single Task
        Name: Get Task by ID
        Method: GET
        URL: {{base_url}}{{api_prefix}}/tasks/{{task_id}}
        Headers:
        - Accept: application/json

        Test Script :
        pm.test("Status code is 200", function () {
        pm.response.to.have.status(200);
        });

            pm.test("Response has task data", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData).to.have.property('data');
            	pm.expect(jsonData.data).to.have.property('id');
            	pm.expect(jsonData.data).to.have.property('title');
            });

    5.  PUT Update Task
        Name: Update Task
        Method: PUT
        URL: {{base_url}}{{api_prefix}}/tasks/{{task_id}}
        Headers:
        - Accept: application/json
        - Content-Type: application/json
          Body (raw JSON):
          {
          "title": "Updated Task Title",
          "status": "in_progress",
          "priority": 5
          }

        Test Script :
        pm.test("Status code is 200", function () {
        pm.response.to.have.status(200);
        });

            pm.test("Task is updated correctly", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData.data.title).to.eql("Updated Task Title");
            	pm.expect(jsonData.data.status).to.eql("in_progress");
            	pm.expect(jsonData.data.priority).to.eql(5);
            });

    6.  DELETE Task
        Name: Delete Task
        Method: DELETE
        URL: {{base_url}}{{api_prefix}}/tasks/{{task_id}}
        Headers:
        - Accept: application/json

        Test Script :
        pm.test("Status code is 200", function () {
        pm.response.to.have.status(200);
        });

            pm.test("Delete message is returned", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData.message).to.include("deleted");
            });

    7.  GET Non-existent Task (404 Test)
        Name: Get Task - Not Found
        Method: GET
        URL: {{base_url}}{{api_prefix}}/tasks/99999
        Headers:
        - Accept: application/json
          Test Script :
          pm.test("Status code is 404", function () {
          pm.response.to.have.status(404);
          });
    8.  POST Create Task - Validation Error
        Name: Create Task - Validation Error
        Method: POST
        URL: {{base_url}}{{api_prefix}}/tasks
        Headers:
        - Accept: application/json
        - Content-Type: application/json
          Body (raw JSON):
          {
          "priority": 10
          };

        Test Script :
        pm.test("Status code is 422", function () {
        pm.response.to.have.status(422);
        });

            pm.test("Validation errors are returned", function () {
            	var jsonData = pm.response.json();
            	pm.expect(jsonData).to.have.property('errors');
            	pm.expect(jsonData.errors).to.have.property('title');
            });

Untuk menjalankan semua test sekaligus, klik kanan collection "Task Manager API
lalu "pilih "Run collection"
Postman akan execute semua request secara berurutan dan menampilkan test result

- Menulis Feature Tests dengan PHPUnit
  Manual Testing Postman tidak scalable setiap code berubah harus manual run semua test
  Automated tests menyelesaikan masalah ini.

Buat PHPUnit Feature Test untuk TaskController.
sail artisan make:test TaskApiTest
tests/Feature/TaskApiTest.php

<?php

    	namespace Tests\Feature;

    	use App\Models\Task;
    	use Illuminate\Foundation\Testing\RefreshDatabase;
    	use Tests\TestCase;

    	class TaskApiTest extends TestCase
    	{
    		use RefreshDatabase;

    		/**
    		 * Test can get all tasks.
    		 */
    		public function test_can_get_all_tasks(): void
    		{
    			// Arrange: Create some tasks
    			Task::factory()->count(5)->create();

    			// Act: Make request
    			$response = $this->getJson('/api/tasks');

    			// Assert: Check response
    			$response->assertStatus(200)
    					 ->assertJsonStructure([
    						 'data' => [
    							 '*' => [
    								 'id',
    								 'title',
    								 'description',
    								 'status',
    								 'priority',
    								 'due_date',
    								 'created_at',
    								 'updated_at',
    							 ]
    						 ],
    						 'links',
    						 'meta',
    					 ]);
    		}

    		/**
    		 * Test can create a task.
    		 */
    		public function test_can_create_task(): void
    		{
    			$taskData = [
    				'title' => 'Test Task',
    				'description' => 'Test Description',
    				'status' => 'pending',
    				'priority' => 3,
    				'due_date' => '2026-06-01',
    			];

    			$response = $this->postJson('/api/tasks', $taskData);

    			$response->assertStatus(201)
    					 ->assertJsonFragment([
    						 'title' => 'Test Task',
    						 'status' => 'pending',
    						 'priority' => 3,
    					 ]);

    			$this->assertDatabaseHas('tasks', [
    				'title' => 'Test Task',
    			]);
    		}

    		/**
    		 * Test validation error when creating task without title.
    		 */
    		public function test_cannot_create_task_without_title(): void
    		{
    			$taskData = [
    				'description' => 'Task without title',
    				'priority' => 3,
    			];

    			$response = $this->postJson('/api/tasks', $taskData);

    			$response->assertStatus(422)
    					 ->assertJsonValidationErrors(['title']);
    		}

    		/**
    		 * Test validation error for invalid priority.
    		 */
    		public function test_cannot_create_task_with_invalid_priority(): void
    		{
    			$taskData = [
    				'title' => 'Test Task',
    				'priority' => 10, // Invalid: should be 1-5
    			];

    			$response = $this->postJson('/api/tasks', $taskData);

    			$response->assertStatus(422)
    					 ->assertJsonValidationErrors(['priority']);
    		}

    		/**
    		 * Test can get single task.
    		 */
    		public function test_can_get_single_task(): void
    		{
    			$task = Task::factory()->create([
    				'title' => 'Specific Task',
    			]);

    			$response = $this->getJson("/api/tasks/{$task->id}");

    			$response->assertStatus(200)
    					 ->assertJsonFragment([
    						 'id' => $task->id,
    						 'title' => 'Specific Task',
    					 ]);
    		}

    		/**
    		 * Test returns 404 for non-existent task.
    		 */
    		public function test_returns_404_for_nonexistent_task(): void
    		{
    			$response = $this->getJson('/api/tasks/99999');

    			$response->assertStatus(404);
    		}

    		/**
    		 * Test can update task.
    		 */
    		public function test_can_update_task(): void
    		{
    			$task = Task::factory()->create([
    				'title' => 'Original Title',
    				'status' => 'pending',
    			]);

    			$updateData = [
    				'title' => 'Updated Title',
    				'status' => 'in_progress',
    			];

    			$response = $this->putJson("/api/tasks/{$task->id}", $updateData);

    			$response->assertStatus(200)
    					 ->assertJsonFragment([
    						 'title' => 'Updated Title',
    						 'status' => 'in_progress',
    					 ]);

    			$this->assertDatabaseHas('tasks', [
    				'id' => $task->id,
    				'title' => 'Updated Title',
    				'status' => 'in_progress',
    			]);
    		}

    		/**
    		 * Test can partially update task.
    		 */
    		public function test_can_partially_update_task(): void
    		{
    			$task = Task::factory()->create([
    				'title' => 'Original Title',
    				'priority' => 1,
    			]);

    			$response = $this->patchJson("/api/tasks/{$task->id}", [
    				'priority' => 5,
    			]);

    			$response->assertStatus(200)
    					 ->assertJsonFragment([
    						 'title' => 'Original Title', // Unchanged
    						 'priority' => 5, // Changed
    					 ]);
    		}

    		/**
    		 * Test can delete task.
    		 */
    		public function test_can_delete_task(): void
    		{
    			$task = Task::factory()->create();

    			$response = $this->deleteJson("/api/tasks/{$task->id}");

    			$response->assertStatus(200)
    					 ->assertJsonFragment([
    						 'message' => 'Task deleted successfully',
    					 ]);

    			// With soft deletes
    			$this->assertSoftDeleted('tasks', ['id' => $task->id]);

    			// Without soft deletes, use this instead:
    			// $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    		}

    		/**
    		 * Test can filter tasks by status.
    		 */
    		public function test_can_filter_tasks_by_status(): void
    		{
    			Task::factory()->create(['status' => 'pending']);
    			Task::factory()->create(['status' => 'completed']);
    			Task::factory()->create(['status' => 'pending']);

    			$response = $this->getJson('/api/tasks?status=pending');

    			$response->assertStatus(200);

    			$data = $response->json('data');
    			$this->assertCount(2, $data);

    			foreach ($data as $task) {
    				$this->assertEquals('pending', $task['status']);
    			}
    		}
    	}

    - sebelum jalankan test, buat Factory untuk Task
    	Laravel sudah menyediakan stub saat kita generate model, tapi kita perlu mengisinya.
    	sail artisan make:factory TaskFactory
    	Edit database/factories/TaskFactory.php:
    		<?php

    		namespace Database\Factories;

    		use App\Models\Task;
    		use Illuminate\Database\Eloquent\Factories\Factory;

    		/**
    		 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
    		 */
    		class TaskFactory extends Factory
    		{
    			/**
    			 * Define the model's default state.
    			 *
    			 * @return array<string, mixed>
    			 */
    			public function definition(): array
    			{
    				return [
    					'title' => fake()->sentence(4),
    					'description' => fake()->paragraph(),
    					'status' => fake()->randomElement([
    						Task::STATUS_PENDING,
    						Task::STATUS_IN_PROGRESS,
    						Task::STATUS_COMPLETED,
    					]),
    					'priority' => fake()->numberBetween(1, 5),
    					'due_date' => fake()->optional(0.7)->dateTimeBetween('now', '+30 days'),
    				];
    			}

    			/**
    			 * Indicate that the task is pending.
    			 */
    			public function pending(): static
    			{
    				return $this->state(fn (array $attributes) => [
    					'status' => Task::STATUS_PENDING,
    				]);
    			}

    			/**
    			 * Indicate that the task is completed.
    			 */
    			public function completed(): static
    			{
    				return $this->state(fn (array $attributes) => [
    					'status' => Task::STATUS_COMPLETED,
    				]);
    			}

    			/**
    			 * Indicate that the task is overdue.
    			 */
    			public function overdue(): static
    			{
    				return $this->state(fn (array $attributes) => [
    					'status' => Task::STATUS_PENDING,
    					'due_date' => fake()->dateTimeBetween('-30 days', '-1 day'),
    				]);
    			}
    		}

    - Running Test :
    	sail artisan test
    	atau jalankan test file spesific = sail artisan test --filter TaskApiTest

    - Output akan menampilkan hasil setiap test:

    	PASS  Tests\Feature\TaskApiTest
    	✓ can get all tasks                               0.15s
    	✓ can create task                                 0.08s
    	✓ cannot create task without title                0.05s
    	✓ cannot create task with invalid priority        0.05s
    	✓ can get single task                             0.06s
    	✓ returns 404 for nonexistent task                0.04s
    	✓ can update task                                 0.07s
    	✓ can partially update task                       0.06s
    	✓ can delete task                                 0.05s
    	✓ can filter tasks by status                      0.08s

    	Tests:    10 passed (25 assertions)
    	Duration: 0.85s

    - Analogi :
    	- Testing = quality control di pabri
    	- Sebelum produk dikirim ke customer harus ditest dulu :
    		apakah berfungsi dengan benar?
    		apakah ada cacat?
    		manual testing QC inspector yang memeriksa produk satu per satu dengan mata
    		Automated test = robot QC yang bisa cek ribuan skenario dalam hitungan detik setiap ada perubahan
    	pabrik modern menggunakan keduannya - inspector untuk judgment call complex, robot untuk repetitive checks yang harus konsisten


- Tips Testing Environment
  Trait RefreshDatabase yang digunakan di test class akan reset database setelah setiap test.
  Ini memastikan setiap test berjalan dengan state yang clean tanpa terpengaruh test lain
  Laravel menggunakan database terpisah untuk testing. Di .env.testing atau dengan prefix testing di database name, Laravel akan create database khusus tests yang tidak mengganggu development data.
  Untuk parallel testing (menjalankan tests secara bersamaan untuk speed), Laravel 13 sudah support out of the box:
  sail artisan test --parallel

- Good Practice
    - Tulis test untuk setiap endpoint CRUD. Minimal test happy path dan error cases.
    - Test both happy path dan edge cases. Validation errors, not found, unauthorized, dll.
    - Run tests sebelum setiap commit/push. Integrate dengan Git hooks atau CI/CD.
    - Gunakan Factory untuk generate test data. Lebih maintainable dibanding hardcode data.
    - Keep tests independent. Setiap test harus bisa berjalan sendiri tanpa depend on test lain.
- Best Practice dan Langkah selanjutnya
  dari setup environment hingga automated testing
  pondasi solid untuk backend lebih komplex

- Recap: Apa yang sudah dipelajari
    1.  install docker di WSL, buat project Laravel 13 dengan Sail, memahami konfig compose.yml dan file .env
    2.  tulis migration untuk buat table, menggunakan PHP 8 Attributes Baru Laravel-13 untuk model yang clean, dan membuat scopes untuk reusable query constraints.
    3.  Di bagian API development, belajar membuat API Resource Controller dengan Route Model Binding, implement Form Request untuk validation yang reusable, menggunakan API Resources untuk consistent response formatting, dan handle semua operasi CRUD dengan proper HTTP status code
    4.  Bagian Testing, belajar setup Postman Collection untuk manual testing, menulis Feature Tests dengan PHPUnit, dan menggunakan Factories untuk generate test data

    Semua skill ini fondasi yang dibutuhkan untuk membangun API production-ready

- Best Practice untuk Laravel API Development
    1.  Konsistensi adalah Kunci
        API yang baik adalah API yang predictable.
        Response structure harus konsisten di semua endpoints.
        Error messages harus dalam format yang sama.
        HTTP status codes harus digunakan dengan benar.
        Ketika developer frontend atau third-party sudah familiar dengan satu endpoint, mereka harus bisa memprediksi behavior endpoint lain.
    2.  Validation di Setiap Layer
        Jangan pernah trust data dari luar.
        Validate di Form Request untuk format dan type.
        Validate di Model dengan mutators untuk business rules.
        Validate di Database dengan constraints untuk data integrity.
        Defense in depth — jika satu layer terlewat, layer lain masih catch.
    3.  Versioning dari Awal
        Ubah routes dari /api/tasks menjadi /api/v1/tasks.
        Saat perlu breaking changes, buat /api/v2/tasks tanpa mengganggu client yang masih pakai v1.
        // routes/api.php
        Route::prefix('v1')->group(function () {
        Route::apiResource('tasks', TaskController::class);
        });
    4.  Documentation adalah First-Class Citizen
        API tanpa documentation adalah nightmare.
        Gunakan tools seperti Laravel Scribe atau Swagger/OpenAPI untuk generate documentation otomatis dari code.
        Documentation harus selalu up-to-date dengan implementation.
        sail composer require knuckleswtf/scribe --dev
        sail artisan vendor:publish --tag=scribe-config
        sail artisan scribe:generate
    5.  Security Considerations
        API yang kita buat belum memiliki authentication. Untuk production, ini wajib ditambahkan.
    6.  Laravel Sanctum untuk API Authentication
        Sanctum adalah solusi authentication ringan dari Laravel untuk SPAs dan mobile apps.
        sail composer require laravel/sanctum
        sail artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
        sail artisan migrate

        Protect routes dengan middleware:
        Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
        Route::apiResource('tasks', TaskController::class);
        });

    7.  Rate Limiting
        Tanpa rate limiting, API rentan terhadap abuse dan DDoS. Laravel menyediakan rate limiting out of the box.
        // Di RouteServiceProvider atau bootstrap/app.php
        RateLimiter::for('api', function (Request $request) {
				return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    8.  Input Sanitization
        Meskipun Eloquent sudah protect dari SQL injection, tetap sanitize input untuk mencegah XSS dan other attacks.
        use Illuminate\Support\Str;

            // Di Form Request prepareForValidation
            protected function prepareForValidation(): void
            {
            	$this->merge([
            		'title' => strip_tags($this->title),
            		'description' => strip_tags($this->description),
            	]);
            }

    9.  HTTPS Only
        Di production, selalu gunakan HTTPS. Set APP_URL dengan https dan force HTTPS di middleware atau web server level.

- Performance Tips
    1.  Eager Loading untuk Relationships
        Jika Task nantinya punya relations (comments, attachments, user), selalu eager load untuk menghindari N+1 query problem.
        public function index()
        {
        $tasks = Task::with(['user', 'comments'])->paginate(15);
				return TaskResource::collection($tasks);
        }
    2.  Caching untuk Data yang Jarang Berubah
        Gunakan Redis cache untuk response yang expensive tapi jarang berubah.

        use Illuminate\Support\Facades\Cache;

        public function statistics()
        {
        return Cache::remember('task-statistics', 3600, function () {
        return [
        'total' => Task::count(),
        'pending' => Task::pending()->count(),
        'completed' => Task::completed()->count(),
        ];
        });
        }

    3.  Database Indexing
        Pastikan kolom yang sering di-query sudah di-index. Kita sudah menambahkan index di migration, tapi review secara berkala seiring aplikasi berkembang.
    4.  Queue untuk Heavy Operations
        Operasi yang memakan waktu seperti sending emails atau processing files harus di-queue, bukan dijalankan synchronously dalam request.

        // Instead of
        Mail::send($notification);

        // Use
        Mail::queue($notification);
		// atau
		SendNotification::dispatch($task);

- Langkah Selanjutnya
  API ini adalah fondasi. Berikut fitur-fitur yang bisa kamu tambahkan untuk mengembangkan skill lebih lanjut.
    1.  Authentication dan Authorization
        Implement user registration, login, dan logout. Tambahkan middleware untuk protect routes. Implement authorization policies agar user hanya bisa akses tasks miliknya.
    2.  File Uploads
        Tambahkan fitur untuk attach files ke tasks. Pelajari cara handle file uploads di API, storage drivers, dan serving files secara secure.
    3.  Real-time Features
        Gunakan Laravel Reverb atau Pusher untuk real-time notifications. Saat task di-update, broadcast event ke connected clients.
    4.  Background Jobs
        Implement queue jobs untuk operasi heavy. Setup Horizon untuk monitoring queues.
    5.  Testing Lanjutan
        Pelajari unit testing untuk isolated logic, integration testing untuk database operations, dan end-to-end testing untuk full user flows.
    6.  Deployment
        Deploy ke production menggunakan Laravel Forge, Vapor, atau Docker di cloud providers seperti AWS, DigitalOcean, atau Railway.

- Analogi :
    - punya fondasi rumah yang solid
    - CRUD API adalah fondasi dari hampir semua aplikasi - dari e-commerce,social media,project management,content management system
    - Fondasi ini terdiri dari batu bata yang kokoh: models untuk struktur data, controllers untuk logic, routes untuk akses, dan tests untuk kualitas.
    - Langkah selanjutnya adalah membangun "ruangan-ruangan" di atas fondasi ini:
      authentication untuk keamanan,
      real-time untuk interactivity,
      file uploads untuk media, dan sebagainya.

    Fondasi yang kuat akan membuat bangunan kokoh tidak peduli berapa lantai yang kamu tambahkan.

- Good Practice :
    - Implement authentication sebelum production.
    - Gunakan API versioning dari awal.
    - Document API dengan tools seperti Scribe.
    - Monitor performance dengan tools seperti Laravel Telescope atau Datadog.
    - Setup CI/CD pipeline. Automate testing dan deployment untuk mengurangi human error.

Kamu Sekarang Siap Membangun API Production-Ready

- Tingkatkan Skill Backend Development Kamu Belajar lebih Dalam
    1.  Laravel Mastery — Dari basic hingga advanced patterns seperti Repository Pattern, Service Layer, dan Domain-Driven Design
    2.  API Development — Authentication dengan Sanctum/Passport, API versioning, dokumentasi dengan Scribe
    3.  DevOps untuk Developer — Docker, CI/CD, deployment ke berbagai cloud platforms
    4.  Real Project-Based Learning — Bangun aplikasi real seperti e-commerce, booking system, dan social platform

- Apa yang Akan Kamu Bangun Selanjutnya?
  Beberapa ide project untuk portfolio:

    Personal Task Manager — Extend tutorial ini dengan user authentication
    Expense Tracker API — Track pengeluaran dengan categories dan reports
    Blog API — Posts, comments, tags, dengan full-text search
    E-commerce Backend — Products, cart, orders, payments
    Booking System — Schedules, reservations, notifications

    Pick one dan mulai build. Learning by doing adalah cara terbaik untuk menguasai programming.

Urutan : 
- Buat Model + Migration 
- artisan migrate 
- test dengan tinker 
- Buat Controller + gunakan Route Model Biding ganti string $id menjadi Task $task di methods show, update, dan destroy. 
- CRUD 
- Buat API Resource untuk Response Format JSON 
- Buat Form Request untuk Validation store() dan update() 
- Implementasi Soft DELETE (buat migration table softDeletes, artisan migrate, tambahkan softDeletes ke Model) 
- opsional endpoint untuk restore delete task 
- customize handling errors di = bootstrap/app.php 
- Buat Route 
- Testing Semua Endpoints CRUD dengan Postman Collection 
- Menulis Feature Tests dengan PHPUnit

- Backup mysql
sail exec mysql mysqldump --no-tablespaces -u sail -ppassword laravel > laravel.sql


Penjelasan Perintah:
./vendor/bin/sail exec mysql: Menjalankan perintah secara langsung di dalam container servis mysql.
mysqldump: Utility bawaan MySQL untuk mengekspor database menjadi file .sql.
-u sail -ppassword: Kredensial pengguna bawaan Laravel Sail.
db_task: Nama database yang ingin di-backup.
> db_task.sql: Mengarahkan (redirect) hasil output ekspor menjadi file db_task.sql di direktori proyek Anda.


- Restore 
kosongkan database
./vendor/bin/sail artisan migrate:fresh

jalankan perintah restore
./vendor/bin/sail exec -T mysql mysql -u sail -ppassword laravel < db_task.sql
