<?php

namespace App\Models;


class Job
{
    public static function all()
    {
        return [
            ['title' => 'Software Engineer', 'salary' => '$100,000'],
            ['title' => 'Data Scientist', 'salary' => '$120,000'],
            ['title' => 'Graphic Deisgner', 'salary' => '$80,000'],
            ['title' => 'Product Manager', 'salary' => '$110,000'],

        ];
    }
}
