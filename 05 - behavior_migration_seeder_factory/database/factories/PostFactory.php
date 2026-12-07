<?php

use LaraDev\Post;
use LaraDev\Category;
use Faker\Generator as Faker;

$factory->define(Post::class, function (Faker $faker) {
    $title = $faker->sentence(10);
    return [
        'title' => $title,
        'slug' => str_slug($title),
        'subtitle' => $faker->sentence(10),
        'description' => $faker->paragraph(5),
        'publish_at' => $faker->datetime(),
        'category' => function(){
            return factory(Category::class)->create()->id;
        },
    ];
});
