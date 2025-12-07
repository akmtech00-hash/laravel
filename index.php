# Laravel & PHP 8.x Developer Reference

This file gives developers a ready-to-use cookbook for fixing, developing, and maintaining Laravel apps using PHP 8.x.

---

## 1. Migrations

**Create a migration:**
```bash
php artisan make:migration create_posts_table
```
**Migration example:**
```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration {
    public function up() { Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('body');
        $table->timestamps();
    });}
    public function down() { Schema::dropIfExists('posts'); }
}
```
**Run migrations:**
```bash
php artisan migrate
```

---

## 2. Key Generation

Generate app key for encryption/auth:
```bash
php artisan key:generate
```

---

## 3. Cache

```php
Cache::put('key', 'value', $seconds=600);   // Store value in cache
Cache::get('key');                          // Retrieve from cache
Cache::forget('key');                       // Remove from cache
Cache::flush();                             // Remove all cache
```
**Clear cache via CLI:**
```bash
php artisan cache:clear
```

---

## 4. Queues & Jobs

**Generate queue table & run migration:**
```bash
php artisan queue:table
php artisan migrate
```
**Create a job:**
```bash
php artisan make:job ProcessPodcast
```
**Job Example:**
```php
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessPodcast implements ShouldQueue {
    use Dispatchable, Queueable;
    public function handle() {
        // logic...
    }
}
// Dispatch:
ProcessPodcast::dispatch($podcast);
```
**Start Queue Worker:**
```bash
php artisan queue:work
```

---

## 5. Notifications

**Create Notification:**
```bash
php artisan make:notification InvoicePaid
```
**Notification Example:**
```php
use Illuminate\Notifications\Notification;

class InvoicePaid extends Notification {
    public function via($notifiable) {return ['mail'];}
    public function toMail($notifiable) {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->line('Your invoice has been paid!')
            ->action('View Invoice', url('/invoices/'));
    }
}
```
**Send notification:**
```php
$user->notify(new InvoicePaid());
```

---

## 6. Models & Relationships

**Create model (with migration):**
```bash
php artisan make:model Post -m
```
**Model Example:**
```php
use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    protected $fillable = ['title', 'body'];

    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
```
**Built-in Eloquent functions:**
- all()
- find($id)
- create($attributes)
- update($attributes)
- delete()
- with('relations')
- where('field', 'value')
- save()
- firstOrCreate(), etc.

---

## 7. Controllers

**Create Resource Controller:**
```bash
php artisan make:controller PostController --resource
```
**Controller Example:**
```php
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller {
    public function index() {   // List resources
        return Post::all();
    }
    public function create() { /* form logic (web) */ }
    public function store(Request $request) {     // Store new resource
        $post = Post::create($request->all());
        return response()->json($post, 201);
    }
    public function show($id) {    // Show by ID
        return Post::findOrFail($id);
    }
    public function update(Request $request, $id) {    // Update
        $post = Post::findOrFail($id);
        $post->update($request->all());
        return response()->json($post, 200);
    }
    public function destroy($id) {  // Delete
        Post::destroy($id);
        return response()->json(null, 204);
    }
}
```

---

## 8. Resources (API Responses)

**Create Resource:**
```bash
php artisan make:resource PostResource
```
**Resource Example:**
```php
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource {
    public function toArray($request) {
        return [
            'id'    => $this->id,
            'title' => $this->title,
            'body'  => $this->body,
            'created_at' => $this->created_at,
        ];
    }
}
```
**Use in controller:**
```php
return PostResource::collection(Post::all());
```

---

## 9. Responses

```php
return response()->json(['message' => 'Success']);   // JSON response
return response('Raw string', 200);                  // Raw response
```
**Redirects:**
```php
return redirect('/dashboard');
```

---

## 10. APIs & Routing

**routes/api.php**
```php
Route::apiResource('posts', PostController::class); // REST APIs
```
**routes/web.php**
```php
Route::get('/', function () { return view('welcome'); });
```
**Route parameters, grouping, middleware:**
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
```
**Named routes:**
```php
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
```

---

## 11. Middleware

**Create Middleware:**
```bash
php artisan make:middleware EnsureUserIsAdmin
```
**Middleware Example:**
```php
class EnsureUserIsAdmin {
    public function handle($request, Closure $next) {
        if (!auth()->user() || !auth()->user()->is_admin) abort(403);
        return $next($request);
    }
}
```
**Assign in Kernel or routes:**
```php
// In app/Http/Kernel.php
'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
// Usage:
Route::middleware('admin')->get('/admin', [AdminController::class, 'index']);
```

---

## 12. Request Validation

```php
public function store(Request $request) {
    $validated = $request->validate([
        'title' => 'required|max:255',
        'body' => 'required'
    ]);
}
```

---

## 13. Auth & Security

**Login, Register, Password:**
```bash
composer require laravel/ui
php artisan ui vue --auth
```

**Hashing:**
```php
$password = Hash::make('secret');
Hash::check('secret', $hashed);
```

---

## 14. Events & Listeners

**Create Event/Listener:**
```bash
php artisan make:event UserRegistered
php artisan make:listener SendWelcomeEmail
```
**Dispatching Event:**
```php
event(new UserRegistered($user));
```

---

## 15. Service Providers

**Create Provider:**
```bash
php artisan make:provider CustomServiceProvider
```

---

## 16. Commands & Scheduling

**Create Command:**
```bash
php artisan make:command SendEmails
```
**Schedule Example (app/Console/Kernel.php):**
```php
protected function schedule(Schedule $schedule) {
    $schedule->command('emails:send')->daily();
}
```

---

## 17. Helper Functions (Laravel)

- `route('name', $params = [])`
- `asset('path')`
- `url('path')`
- `view('name', $data = [])`
- `redirect('url')`
- `abort(404)`
- `app()`
- `config('key')`
- `env('KEY')`
- ... (see https://laravel.com/docs/8.x/helpers)

---

## 18. PHP 8.x Features & Functions

- Constructor Property Promotion (PHP 8.0+):
    ```php
    class Point { function __construct(public int $x, public int $y) {} }
    ```
- Union Types:
    ```php
    function foo(int|float $number) {}
    ```
- Match Expression:
    ```php
    $result = match($type) {
        'apple' => 'fruit',
        'carrot' => 'vegetable',
        default => 'unknown',
    };
    ```
- Named Arguments:
    ```php
    array_fill(start_index: 0, num: 5, value: 'foo');
    ```
- Attributes (for metadata):
    ```php
    #[ExampleAttribute]
    class MyClass {}
    ```
- str_contains(), str_starts_with(), str_ends_with():
    ```php
    str_contains($string, 'abc');
    ```
- Safe null:
    ```php
    $user?->profile?->age;
    ```
- Enumerations (PHP 8.1+):
    ```php
    enum Status: string { case Draft = 'draft'; case Published = 'published'; }
    ```
- readonly properties (PHP 8.1+):
    ```php
    class Foo { public readonly string $bar; }
    ```
- array_is_list()
- new random_* functions
- And all legacy PHP functions

**PHP Useful Built-ins for Laravel:**
- array_merge(), array_diff(), array_map(), array_reduce(), array_filter()
- strlen(), strpos(), substr(), strtoupper(), strtolower()
- date(), strtotime()
- json_encode(), json_decode()
- file_get_contents(), file_put_contents()
- explode(), implode()
- isset(), empty()
- in_array(), is_array()
- var_dump(), print_r(), echo
- etc.

---

## 19. Fixes for Common Issues:

- **Clear cache/config/routes:**  
  `php artisan cache:clear`  
  `php artisan config:clear`  
  `php artisan route:clear`
- **Re-optimize autoload:**  
  `composer dump-autoload`
- **Permissions:**  
  `chmod -R 775 storage bootstrap/cache`
- **.env editing:**  
  Ensure correct DB, APP_ENV, EMAIL settings, etc.

---

## Further Reading

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel API Reference](https://laravel.com/api)
- [PHP Manual](https://www.php.net/manual/en/index.php)

---

*This reference is aimed at practical Laravel and PHP daily work. For complete lists of functions, use the official docs!*
