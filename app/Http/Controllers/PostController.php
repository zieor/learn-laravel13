<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Cookie;



class PostController extends Controller
{
    /* public function show(Request $request)
     {

 //        $post = new Post;
 //        $post->title = 'крутой титульник';
 //        $post->text = 'Максимально крутой и уникальный текст';
 //        $post->slug = 'krutoy-titulnik';
 //        $post->likes = 0;
 //        $post->save();
 //
 //        $post = Post::find(11);
 //        $post->title = 'Новейший титульник';
 //
 //        $post->save();

        // Post::where('id', '>', 3)->delete();
         //Post::destroy(1, 2, 3);

 //        $post = Post::find(1);
 //        $post->dele();





        /* $posts = Post::withTrashed()->get();

         foreach ($posts as $post) {
             dump($post->title);
             dump($post->text);
             dump($post->created_at);
             dump($post->updated_at);


          }
         $post = Post::find(1);
         $post->forceDelete();

     }*/


   /* public function result(Request $request)
    {
        $data = $request->all();

        return view('post.result', ['data' => $data]);

    }

    public function form(Request $request)
    {
        if ($request->has('title') && $request->has('slug')) {
            dump($request->input('title'));
            dump($request->input('slug'));
        }

        return view('post.form');
    }*/

    public function test(Request $request, $id)
    {

    }

//    public function store(Request $request)
//    {
//        $post = new Post;
//        $post->title = $request->input('title');
//        $post->slug  = $request->input('slug');
//        $post->text  = $request->input('text');
//        $post->save();
//
//        return 'post saved';
//    }


//    public function store(Request $request)
//    {
//        Post::create($request->only(['title', 'slug', 'text']));
//
//        return 'post saved';
//    }

//    public function form(Request $request)
//    {
//        if ($request->isMethod('post')) {
//            dump($request->input('title'));
//            dump($request->input('email'));
//        }
//
//        return view('post.form');
//    }


/*
    public function form(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'title' => 'required|string|min:5|max:100',
                'name' => 'required|string|min:2|max:100|alpha',
                'login' => 'required|string|min:2|max:100|alpha_num',
                'password'=> 'required|string|min:8',
                'email' => 'bail|required|email|unique:users.',
                'age' => 'required|integer|between:18,100',
                'price' => 'required|numeric|between:1,9999',
                'code'=> 'required|string|size:4',
                'pin'=> 'required|integer|size:6',

                //regex:/^\+?[0-9]{10,15}$/ для номера телефона


            ]);

            dump($validated);
        }
        return view('post.form');
    }
*/

    public function index(Request $request) // inject Request
    {
        //dump($request->session());
//        $request->session()->put('UEFI-aorus', 'Антонов дворф');
//        $value = $request->session()->get('UEFI-aorus');
//        dump($value);

//        $value = $request->session()->get('key', function() {
//            return 'default';
//        });

//        $value = $request->session()->get('counter', 1);
//        echo $value;

        // Increment the counter by 1:
        //$request->session()->put('counter', $value + 1);


        //$request->session()->forget('key');

        $value = $request->session()->pull('key');

        $value = $request->session()->pull('key', 'default');

        // удалит все сессии
        //$request->session()->flush();

//        $data = $request->session()->all();
//        dump($data);

//        if ($request->session()->exists('key')) {
//            return 'Сессия time существует';
//        }
//        else{
//            return 'Сессия time не существует';
//        }


//        $request->session()->put('arr', ['a', 'b', 'c']);
//        dump($request->session()->all());
//        $request->session()->push('arr', 'd');
//        dump($request->session()->all());

        session(['key' => 'value']);
        $value = session('key');
        //dd($value);
        $value = session('key', 'default');


        session()->put('elite', 'aorus');
        $value = session()->get('elite');
        session()->forget('elite');
        dd($value);

    }

    public function set()
    {
//        return response('text')->cookie(
//            'name', 'value', 10
//        );

//        $cookie = cookie('asus', 'herni', 10);
//
//        return response('Куки сохранены')->withCookie($cookie);

//        Cookie::queue('name', 'value', 10);
//
//        return response('test');

        Cookie::queue(Cookie::forget('name'));

        return response('deleted');

    }

    public function get(Request $request)
    {
        $value = $request->cookie('name');
        dump($value);

        $theme = $request->cookie('theme', 'light');
        dump($theme);

        return response('deleted')->withoutCookie('name');
    }

    public function show()
    {
//        return response()
//            ->view('post.result')
//            ->cookie('name', 'value', 10);

        return response()
            ->view('post.result')
            ->cookie('name', 'value', 10)
            ->header('Content-Type', 'text/html');
    }
    public function store()
    {
        // post saved...

        return redirect('/posts')->with([
            'status' => 'Post created',
            'type' => 'success',
        ]);

    }
}
