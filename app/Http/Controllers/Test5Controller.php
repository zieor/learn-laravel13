<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Test5Controller extends Controller
{
    //
    public function show(){
        // Включение лог запросов
        DB::enableQueryLog();
        /* Методы работы с Бд
            get() - Получение данных
            max(имя поля) - получение максимального значения по полю (min, avg, count)
            first() - получение первой строки данных
            value('имя поля') - получение значения поля
            pluck('имя поля') - получение коллекции значений по полю

            select('Имя поля 1', 'Имя поля 2', ....) - выборка определенных полей таблицы
            where('имя поля', 'оператор', 'значение') - фильтрация данных (исользуем конъюнкцию)
            whereBetween('имя поля', [начально значение, конечное значение]) - фильтрация данных по указанному диапазону (в диапазоне)
            whereNotBetween('имя поля', [начально значение, конечное значение]) - фильтрация данных по указанномому диапазону (вне диапазона)
            orWhere('имя поля', 'оператор', 'значение') - фильтрация данных (исользуем дизъюнкция)
            whereIn('имя поля', [список значений]) - фильтрация данных по указанному диапазону (содержится в указанном списке)
            whereNotIn('имя поля', [список значений]) - фильтрация данных по указанному диапазону (не содержится в указанном списке)
            whereNull('имя поля') - проверка, что значения столбца равны NULL
            whereNotNull('имя поля') - проверка, что значения столбца не равны NULL
            orderBy('имя поля', 'направление сортировки') - сортировка данных (asc, desc)
            latest() - сортировка по дате по убыванию, по столбцу create_at - если не задано значение
            oldest() - сортировка по дате по возрастанию, по столбцу create_at - если не задано значение
            inRandomOrder() - случайная сортировка
            take('кол-во записей') - задает кол-во получаемых записей
            skip('кол-во записей') - задает сдвиг при выборке


        */

        /*
         //Вставка данных
        DB::table('persons')->insert([
            'name' => 'Иван',
            'age' => 18,
            'salary' => 1000,
            'email' => 'ecdvxdvsd@fdvfcd.dvd'

        ]);*/

        /*
      //Вставка данных и получение ID вставленной записи
      DB::table('persons')->insert([
          'name' => 'Иван',
          'age' => 18,
          'salary' => 1000,
          'email' => 'ecdvxdvsd@fdvfcd.dvd'
      ]);
      dump($sql14);
      */

        /*
//Массовая вставка данных
        $sql14 = DB::table('persons')->insert([
          [
            'name' => 'Иван',
            'age' => 18,
            'salary' => 1000,
            'email' => 'ecdvxdvcvd@fddcvdvfcd.dvd'
        ],
            [
                'name' => 'Иван',
                'age' => 18,
                'salary' => 1000,
                'email' => 'ecd2vxdvvccvd@fdvfcd.dvd'
            ],

        ]);
        */

        /*
         обновление данных
                $sql14 = DB::table('persons')->where('id', 6)->update([
                    'salary' => 2542,
                    'name' => 'Фернандо'
                ]);
                */

        /*Удаление данных*/
        DB::table('persons')->where('id', 6)->delete();
        DB::table('persons')->where('id', 2)->increment('age');
        DB::table('persons')->where('id', 2)->decrement('salary');

        $sql13 = DB::table('persons')->take(2)->get();

        $posts = DB::table('posts')->get();
        $persons= DB::table('persons')->select('name', 'age', 'salary')->
        where('salary', '<', '2200')->
        where('salary', '>', '200')->
        orWhere('name', 'Майка Е.' )->
        orWhere('id', '2')->get();

        $sql1 = DB::table('persons')->select('name', 'age', 'salary')->
            where(function ($query) {
           $query->where('salary', '<', '2200');
           $query->where('salary', '>', '200');
            $query->orWhere('name', '=', 'Майка Е.');
            $query->orWhere('id', '=', '2');
        })->get();

        $sql2= DB::table('persons')->select('name', 'age', 'salary')
            ->orderBy('salary', 'desc')->first();

        $sql3= DB::table('persons')->where('id', 2 )->value('name');

        $sql4= DB::table('persons')->max('salary');

        $sql5= DB::table('persons')->pluck('salary');

        $sql6= DB::table('persons')->whereBetween('salary', [200, 2200])->get();
        $sql7= DB::table('persons')->whereNotBetween('salary', [200, 2200])->get();

        $sql8= DB::table('persons')->whereIn('salary', [180, 190, 2000, 2200, 2500])->get();
        $sql8= DB::table('persons')->whereNotIn('salary', [180, 190, 2000, 2200, 2500])->get();

        // Динамические условия
        $post1 = DB::table('posts')->whereId(1)->get();
        $post2 = DB::table('posts')->whereTitle('Как правило слать Васю')->get();
        $post3 = DB::table('posts')->whereTitle('Как отобрать телифон у Сергея')->get();
        // ID = 2 и Имя = Майка Е.
        $post4 = DB::table('persons')->whereIdAndName(2,'Майка Е.')->get();
        // ID = 2 или Имя = Майка Е.
        $post5 = DB::table('persons')->whereIdOrName(2,'Майка Е.')->get();


        // Получение лога запросов dump(DB::getQueryLog());
        $logs =  DB::getQueryLog();

        return view('test5', ['posts' => $posts, 'persons' => $persons, 'logs' => $logs,
            'sql2' => $sql2, 'sql3' => $sql3, 'sql4' => $sql4, 'post5'=>$post5, 'sql13'=>$sql13, ]);

    }
}
