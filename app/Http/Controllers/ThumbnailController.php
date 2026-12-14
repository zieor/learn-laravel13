<?php

namespace App\Http\Controllers;

use App\Models\Thumbnail;

class ThumbnailController extends Controller
{
    public function show()
    {
        $thumbnail = Thumbnail::find(1);

        dump($thumbnail);
        dump($thumbnail->post);
        dump($thumbnail->post->title);
    }
}
