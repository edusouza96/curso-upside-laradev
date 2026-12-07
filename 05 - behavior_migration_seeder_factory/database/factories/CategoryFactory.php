<?php

use LaraDev\Category;
use Faker\Generator as Faker;

$factory->define(Category::class, function (Faker $faker) {
    $title = $faker->sentence(3);

    return [
        'title' => $title,
        'slug' => str_slug($title)
    ];
});
