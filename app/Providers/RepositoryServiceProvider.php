<?php

namespace App\Providers;

use App\Repositories\Contracts\ClassroomRepositoryInterface;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\ClassroomRepository;
use App\Repositories\Eloquent\LessonRepository;
use App\Repositories\Eloquent\StudentRepository;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        UserRepositoryInterface::class => UserRepository::class,
        ClassroomRepositoryInterface::class => ClassroomRepository::class,
        StudentRepositoryInterface::class => StudentRepository::class,
        LessonRepositoryInterface::class => LessonRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
