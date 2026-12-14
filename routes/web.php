<?php


use App\Http\Controllers\ProdController;
use App\Http\Controllers\ResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\TestController;
use \App\Http\Controllers\HelloController;
use \App\Http\Controllers\Test4Controller;
use App\Http\Controllers\Test5Controller;
use App\Http\Controllers\Test6Controller;
use App\Http\Controllers\Test7Controller;
use App\Http\Controllers\PostController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\PaginateController;

Route::get('/test5', [Test5Controller::class, 'show'])->name('test5');

Route::get('/test6', [Test6Controller::class, 'show'])->name('test6');

Route::get('/', function () {
    return view('welcome', ['name' =>'user']);
})->name('testing');
/*
// Маршрут /testing обрабатывается только при GET методе
// **Именнованный маршрут**
Route::get('/testing',function(){
    return "Привет, группа гандурасов!";
});

// Маршрут /testing/test1 обрабатывается только при методах GET и POST
Route::match(['get','post'],'/testing/test1',function(){
    return "Данное сообщение пошлет тебя на... ну и отобразится при методах GET и POST";
});

Route::get('/testing/test2',function(){
    return "Данное сообщение отобразится при методе GET";
});

// Маршрут /testing/test2 обрабатывается только при любых методах
Route::any('/testing/test2',function(){
    return "Данное сообщение отобразится при любом методе";
});

Route::get('/testing/test3',function(Request $request){
    return dump($request);
});

Route::get('/testing/test4',function(){
    return '
    <form action="/testing/test4" method="post">
    <input type="text" name="login" placeholder="Введите логие" required>
    <input type="password" name="pass1" placeholder="Введите логие" required>
    <button type="submit">Отправить</button>


    ';
});
// Получение данных HTTP-запроса в переменную Request $request
Route::post('/testing/test4',function(Request $request){
    return $request->all();
});
// Маршруты перенаправления
Route::redirect('/testing/test5','/testing'); // Возврат 302
Route::redirect('/testing/test6','/testing', 301); // Возврат 301
Route::permanentRedirect('/testing/test7', '/testing'); // Возврат 301

// Маршруты представлений
Route::view('/testing/test8','welcome');
Route::view('/testing/test9','welcome', ['name'=>'Вон из бульона']);

// Параметры маршрута {}
Route::get('/testing/test10/{id}',function(string $id){
    return 'Вы указали ID: ' . $id;
});
Route::get('/testing/test10/{id}/{name}',function(Request $request, string $id, string $name){
    return 'Вы указали ID: ' . $id . ', Имя: ' . $name;
});

Route::get('/testing/test11/{id?}',function(?string $id=null){
    return 'Вы указали ID:' . $id;
});
// Ограничение регулярого выражения
Route::get('/testing/test12/{id}',function(string $id){
    return 'Вы указали ID:' . $id;
})->where('id', '[0-9]+');

Route::get('/testing/test13/{name}',function(string $name){
    return 'Вы указали Name:' . $name;
})->where('name', '[A-Za-zА-Яа-яЁё]+');

Route::get('/testing/test14/{id}/{name}',function(string $id, string $name){
    return 'Вы указали ID:' . $id . ', Имя: ' . $name;
})->where(['id' => '[0-9]+', 'name' => '[A-Za-zА-Яа-яЁё]+']);
// **Использование именнованного маршрута с помощью Route('Имя_маршрута')**
Route::get('/testing/test15',function(){
    return redirect()->route('testing');
});

// Создание URL-адресов для именованных маршрутов
Route::get('/testing/test16/{id}',function(string $id){
    return $url = route('test16', ['id' => $id]);
})->name('test16');

/*
Route::get('/testing/test17',function(){
    return 17;
});
Route::get('/testing/test18',function(){
    return 18;
});
Route::get('/testing/test19',function(){
    return 19;
});


Route::prefix('/testing')->group(function(){
   Route::get('/test17',function(){
       return 17;
   });
    Route::get('/test18',function(){
        return 18;
    });
    Route::get('/test19',function(){
        return 19;
    });
});


// задания с код коровы

Route::get('/test',function(){
    return 'Вы ничего не казали и тут ничего нельзя делать';
});

Route::get('/dir/test',function(){
    return 'Так же что и ссылка /test';
});

Route::get('/about',function(){
    return 'Выводим крутой текст...';
});

Route::get('/about',function(){
    return 'Выводим не крутой текст...';
});

Route::get('/user/{id}', function($id){
   return 'Не ну нужно же что то написать, а еще вот твой id который ты написал: '. $id;
});

Route::get('/user/{name}',function($name){
    return 'Такуж и быть вот твое имя бомжара: ' . $name;
});

Route::get('/city/{name}',function($name){
    return 'Такуж и быть вот твое имя бомжара в городе: ' . $name;
});

Route::get('/user/{surname}/{name}',function(string $surname, string $name){
    return 'Ваша фамилия: ' . $surname . 'и ваше имя: ' . $name;
});

Route::get('/city/{county}/{name}',function(string $county, string $name){
    return 'Да уж мне очень жалко ' . $county . ' а тем более ' . $name. ' потому что ты живешь здесь';
});

Route::get('/post/{id}/comment/{num}',function(string $id, string $num){
    return 'Посмотреть ваш пост под номером ' . $id . ' и комментарий под номеров ' . $num;
});

Route::get('/city/{city}',function(string $city='Tomsk'){
    return 'Самый крутой город это: ' . $city;
});
Route::get('/posts/page/{page?}', function ($page = 1) {
    return 'page number ' . $page;
});

Route::get('/users/{id}', function (string $id) {
    return 'Ваш id: ' . $id;
})->where('id', '[0-9]+');

Route::get('/product/{code}', function (string $code = '1487') {
    return 'Ваш код: ' . $code;
})->where('code', '[0-9]+');

Route::get('/post/{slug}', function ($slug) {
    return '!!!' . $slug;
})->where('slug', '[a-zA-Z0-9_-]+');


Route::get('/user/{id}', function ($id) {
    return $id;
});
Route::get('/user/all', function ($all) {
    return $all;
});


Route::prefix('/shop')->group(function(){
    Route::get('/product/all', function () {
        return 'all';
    });
    Route::get('/product/{id}', function ($id) {
        return $id;
    });
    Route::get('/category/{id}', function ($id) {
        return $id;
    });
});

Route::get('/user/profile', function () {
    return 'profile';
})->name('profile');
Route::get('/user/{id}', function ($id) {
    return $id;
})->name('not');
*/

/*
Route::prefix('/test')->group(function(){
    Route::get('/test', [TestController::class, 'index'])->name('test.index');
    Route::get('/test/create', [TestController::class, 'create'])->name('test.create');
    Route::post('/test', [TestController::class, 'store'])->name('test.store');
    Route::get('/test/{id}', [TestController::class, 'show'])->name('test.show');
    Route::get('/test/{id}/edit', [TestController::class, 'edit'])->name('test.edit');
    Route::put('/test/{id}', [TestController::class, 'update'])->name('test.update');
    Route::delete('/test/{id}/delete', [TestController::class, 'destroy'])->name('test.destroy');
});
*/


/*

use App\Http\Controllers\UserController;

Route::get('/user', [UserController::class, 'show'])->name('test.show');
Route::get('/user/all', [UserController::class, 'all'])->name('test.all');

use App\Http\Controllers\PageController;
Route::get('/about', [PageController::class, 'about'])->name('test.about');
Route::get('/contacts', [PageController::class, 'contacts'])->name('test.contacts');

Route::get('/page1', [PageController::class, 'page1']);
Route::get('/page2', [PageController::class, 'page2']);
Route::get('/page3', [PageController::class, 'page3']);

// Генерацию нехочу делать

use App\Http\Controllers\PostController;
Route::get('/post/{id}', [PostController::class, 'show']);

Route::get('/user/{name}', [UserController::class, 'show']);

Route::get('/user/{surname}/{name}', [UserController::class, 'all']);

Route::get('/post/{id}', [PostController::class, 'show'])->where('id', '[0-9]+');

Route::get('/user/{name}', [UserController::class, 'show2']);

Route::get('/user/index/{id}', [UserController::class, 'showByIndex']);

Route::get('/city/{code}', [UserController::class, 'city']);

Route::get('/matrix/{row}/{col}', [UserController::class, 'coordinates']);
*/


Route::resource('test/test', TestController::class);


/*

use \App\Http\Controllers\Test1Controller;

Route::get('/test1', Test1Controller::class);

*/

Route::get('/hello', [HelloController::class, 'hello']);

Route::get('/hi', [HelloController::class, 'hi']);


Route::match(['get', 'post'],'/test4/{name?}', [Test4Controller::class, 'index'])->name('test4');

Route::get('/test7', [Test7Controller::class, 'index'])->name('test7.index');


//Route::match(['get', 'post'], '/form', [PostController::class, 'form']);
//Route::post('/result', [PostController::class, 'result']);

Route::get('/employees', [EmployeeController::class, 'index']);
Route::get('/employees/create', [EmployeeController::class, 'create']);
Route::post('/employees', [EmployeeController::class, 'store']);
Route::get('/employees/{id}/delete', [EmployeeController::class, 'destroy']);
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit']);
Route::put('/employees/{id}', [EmployeeController::class, 'update']);



Route::match(['get', 'post'], '/post', [PostController::class, 'index']);

Route::match(['get', 'post'], '/setpost', [PostController::class, 'set']);
Route::match(['get', 'post'], '/getpost', [PostController::class, 'get']);
Route::match(['get', 'post'], '/showpost', [PostController::class, 'show']);


Route::resource('/prods', ProdController::class);

Route::get('/dashboard', [Test7Controller::class, 'dashboard']);

Route::get('/shop', [ShopController::class, 'shop']);

Route::get('/print', [PrintController::class, 'index']);
Route::get('/print/{product}', [PrintController::class, 'show']);

Route::get('/response/{id?}', [ResponseController::class, 'index'])->name('response.index');
Route::get('/response2', [ResponseController::class, 'index2'])->name('response.index2');

Route::get('/paginate', [PaginateController::class, 'index'])->name('paginate.index');
Route::get('/paginate2', [PaginateController::class, 'index2'])->name('paginate.index2');

