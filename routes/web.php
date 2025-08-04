<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home',[
        'blogs' => [
          [  'title' => 'My Secret Affair',
            'description' => 'This is my first Blog',

            ],
            [  'title' => 'He Cheated so I Spent his Pension',
                'description' => 'He will regret this for life',

            ],

            [  'title' => 'My Secret Admirer',
                'description' => 'This is my horror love story',

            ]
        ]
    ]);

});
Route::get('/about', function () {
    return view('about');

});
Route::get('/contact', function () {
    return view('Contact');

});




