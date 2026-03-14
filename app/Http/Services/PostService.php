<?php

namespace App\Http\Services;

use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function store($data){

        $data['image'] = request()->file('image')->store('posts', 'public');

        $tags = $data['tags'];
        unset($data['tags']);

        $post = Post::firstOrCreate($data);
        $post->tags()->sync($tags);
    }

    public function update($post, $data){
        if(request()->file('image')){
            $data['image'] = request()->file('image')->store('posts', 'public');
        }

        $tags = $data['tags'];
        unset($data['tags']);

        $post->update($data);
        $post->tags()->sync($tags);
    }
}
