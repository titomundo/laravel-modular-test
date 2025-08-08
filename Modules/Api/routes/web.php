<?php

use Illuminate\Support\Facades\Route;
use Modules\Api\Models\Job;

Route::get('/api', function () {
    return view('api::index');
});

Route::get('/contact', function () {
    $jobs = Job::with('employer')->simplePaginate(6);

    return view('api::contact', [
        'jobs' => $jobs
    ]);

});

Route::get('/contact/{id}', function ($id) {
    $job = Job::find($id);

    return view('api::job', ['job' => $job]);
});
