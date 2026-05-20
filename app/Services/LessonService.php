<?php

namespace App\Services;

use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use App\Constants\FileConstant;
use Illuminate\Support\Facades\Storage;

class LessonService
{
    public function __construct(protected LessonRepositoryInterface $repository)
    {
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->repository->paginate($filters);
    }

    public function paginateForTeacher(int $teacherId, array $filters): LengthAwarePaginator
    {
        return $this->repository->paginateForTeacher($teacherId, $filters);
    }

    public function update(int $id, array $data): Lesson
    {
        return DB::transaction(function () use ($id, $data) {
            $lesson = $this->repository->findOrFail($id);

            $payload = collect($data)->only(['name', 'description'])->toArray();
            if (! empty($data['file_path']) && $data['file_path'] instanceof UploadedFile) {
                $this->deletefile_path($lesson->file_path);
                $payload['file_path'] = $this->storefile_path($data['file_path']);
            }   
            if (! empty($data['status'])) {
                $payload['status'] = $data['status']   ;
            }

            return $this->repository->update($id, $payload);
        });
    }
    protected function storefile_path(UploadedFile $file): string
    {
        return $file->store(FileConstant::PATH_LESSON_FILE, FileConstant::DISK);
    }

    protected function deletefile_path(?string $path): void
    {
        if ($path && Storage::disk(FileConstant::DISK)->exists($path)) {
            Storage::disk(FileConstant::DISK)->delete($path);
        }
    }
    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $lesson = $this->repository->findOrFail($id);

            $this->deletefile_path($lesson->file_path);

            $this->repository->delete($id);
        });
    }
    
}
