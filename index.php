<?php
// Faiz Prasla, 501274088 - CPS530 Lab 09, Problem 6
// Landing portal built with the FlightPHP micro-framework.
require __DIR__ . '/vendor/autoload.php';

const WEBDEV_BASE = 'https://webdev.cs.torontomu.ca/~fprasla/';

Flight::set('flight.views.path', __DIR__ . '/views');

// Data for the five sub-task cards
Flight::map('tasks', function () {
    return [
        ['code' => 'lab09a', 'num' => 1, 'title' => 'Populating the Database',
         'text' => 'Creates the pictures table and inserts the travel photo records, with a form to add more.'],
        ['code' => 'lab09b', 'num' => 2, 'title' => 'Chronological Photo Directory',
         'text' => 'Every record in the database, sorted from the newest photo to the oldest.'],
        ['code' => 'lab09c', 'num' => 3, 'title' => 'Ontario Photos',
         'text' => 'A featured gallery showing only the pictures taken in Ontario.'],
        ['code' => 'lab09d', 'num' => 4, 'title' => 'Search &amp; Filter',
         'text' => 'Pick a location and year from options generated from the database.'],
        ['code' => 'lab09e', 'num' => 5, 'title' => 'Image Gallery &amp; Counter',
         'text' => 'A responsive gallery of every image plus a live count of the collection.'],
    ];
});

// Home route
Flight::route('GET /', function () {
    Flight::render('home', [
        'tasks' => Flight::tasks(),
        'base'  => WEBDEV_BASE,
    ]);
});

// Shortcut routes: /lab09a ... /lab09e redirect to the webdev pages
Flight::route('GET /@code:lab09[a-e]', function ($code) {
    Flight::redirect(WEBDEV_BASE . $code, 302);
});

Flight::map('notFound', function () {
    Flight::response()->status(404);
    Flight::render('home', ['tasks' => Flight::tasks(), 'base' => WEBDEV_BASE, 'missing' => true]);
});

Flight::start();
