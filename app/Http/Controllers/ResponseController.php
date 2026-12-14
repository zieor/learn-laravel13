<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    //
    public function index($id=null)
    {
        //return view('welcome');
        //return "213";
        //return new Response('Hey it is me im verity ', 418);
        //return response('hello world', 200);
        //return response('Если http статус код не указан он равен 200');
        //return response('page not found', 404);
        /*
        return response('Данный ответ отправялет http заголовок', 200)
            ->header('Content-Type', 'text/css')
            ->header('X-Header-One', 'Стасу двоечка в лицо!')
            ->header('X-Header-Two', 'Мамизеру также двоечка в лицо!');
        */

        /*
        return response('Данный ответ отправялет http заголовок', 200)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'X-Header-One' => 'Стасу двоечка в лицо!',
                'X-Header-Two' => 'Мамизеру также двоечка в лицо!',
            ]);
        */

        /*
                return response()->view('welcome', ['name'=>'Пользователь'])
                    ->header('Content-Type', 'application/json');
                */

        /*
                return response()->json([
                    'name' => 'Максим',
                    'grade' => 2,
                ]);
                */
        /*
            return response()->json([
                'name' => 'Кирилл',
                'grade' => 2,
            ], 401);
        */

        /*
            $products = Product::all();
            return response()->json($products, 200);
        */


        /*
            $products = Product::findOrFail(3);
            return response()->json($products);
        */


        $product=Product::find(3);
        if(!$product){
            abort(404);
        }
        return response()->json($id)->setStatusCode(400);


    }

    public function index2()
    {
        // Редирект на URI сайта
        // return redirect('/response');

        // Редирект на URI сайта по имени роута
        // return redirect()->route('response.index');

        // Редирект на URI сайта по имени роута с передачей параметров
        // return redirect()->route('response.index', ['id' => 1]);

        // Редирект на любой метод любого контроллера
        // return response()->action([ResponseController::class, 'index']);

        // Редирект на любой метод любого контроллера с передачей параметров
        /*
        return response()->action
        (
            [ResponseController::class, 'index'],
            ['id' => 1],
        );*/

        // Редирект на предыдущию страницу
        // return back();
        // return redirect()->back();

        // Редирект на предыдущую страницу с передачей назад данных из формы, которые можно получить через метод old('имя-поля')
        return back()->withInput();
    }
}
