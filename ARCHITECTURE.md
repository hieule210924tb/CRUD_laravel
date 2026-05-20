# Kiến trúc hệ thống — School Management

> Dự án quản lý trường học: Hiệu trưởng quản lý giáo viên / lớp / học sinh. Giáo viên quản lý lớp được phân và học sinh trong lớp đó.

---

## 1. Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12.x (PHP 8.4) |
| Database | MySQL 8 |
| Auth scaffolding | Laravel Breeze (Blade) |
| UI template | AdminLTE 3 (`jeroennoten/laravel-adminlte`) |
| Flash message | Toastr.js |
| Build tool | Vite |
| Storage | Local disk (`storage/app/public` + symlink) |

---

## 2. Layered Architecture

```
HTTP Request
    │
    ▼
┌───────────────────────────────────────────────────────────┐
│  Routes  (routes/web.php)                                 │
└───────────────────────────────────────────────────────────┘
    │  middleware: auth, role:principal/teacher
    ▼
┌───────────────────────────────────────────────────────────┐
│  FormRequest  (app/Http/Requests/**)                      │
│  - Validate input                                         │
│  - Authorize (gọi Policy)                                 │
└───────────────────────────────────────────────────────────┘
    │  $request->validated()
    ▼
┌───────────────────────────────────────────────────────────┐
│  Controller  (app/Http/Controllers/**)                    │
│  - CHỈ nhận Request, gọi Service, trả Response/Redirect   │
│  - KHÔNG chứa business logic                              │
│  - KHÔNG gọi Eloquent trực tiếp                           │
└───────────────────────────────────────────────────────────┘
    │  $this->service->method($dto)
    ▼
┌───────────────────────────────────────────────────────────┐
│  Service  (app/Services/**)                               │
│  - Business logic                                         │
│  - Xử lý file upload (lưu / xóa file cũ)                 │
│  - DB::transaction                                        │
│  - Gọi Repository                                         │
└───────────────────────────────────────────────────────────┘
    │  $this->repository->method($data)
    ▼
┌───────────────────────────────────────────────────────────┐
│  Repository  (app/Repositories/Eloquent/**)               │
│  - Implement Interface (Contracts)                        │
│  - CHỈ truy vấn DB qua Eloquent                          │
│  - find / paginate / create / update / delete / search    │
└───────────────────────────────────────────────────────────┘
    │
    ▼
  Database (MySQL)
```

### Quy ước nghiêm ngặt
- **Controller** không gọi `Model::query()`, không xử lý upload, không transaction
- **Service** không trả về `View`, không redirect — chỉ trả data hoặc throw exception
- **Repository** không chứa logic nghiệp vụ — chỉ truy vấn

---

## 3. Folder Structure

```
app/
├── Constants/                       ← Tách riêng tất cả constant theo domain
│   ├── RoleConstant.php             ← PRINCIPAL, TEACHER + labels
│   ├── UserStatusConstant.php       ← ACTIVE, INACTIVE
│   ├── StudentStatusConstant.php    ← ACTIVE, TRANSFERRED, GRADUATED
│   ├── GenderConstant.php           ← MALE, FEMALE, OTHER
│   └── FileConstant.php             ← Path, max size, mime types
│
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── UserController.php       ← principal manage giáo viên + duyệt
│   │   ├── ClassroomController.php
│   │   └── StudentController.php
│   ├── Requests/
│   │   ├── User/{Store,Update,Approve}UserRequest.php
│   │   ├── Classroom/{Store,Update}ClassroomRequest.php
│   │   └── Student/{Store,Update}StudentRequest.php
│   └── Middleware/
│       └── EnsureUserHasRole.php    ← role:principal|teacher
│
├── Services/
│   ├── UserService.php
│   ├── ClassroomService.php
│   └── StudentService.php
│
├── Repositories/
│   ├── Contracts/
│   │   ├── UserRepositoryInterface.php
│   │   ├── ClassroomRepositoryInterface.php
│   │   └── StudentRepositoryInterface.php
│   └── Eloquent/
│       ├── UserRepository.php
│       ├── ClassroomRepository.php
│       └── StudentRepository.php
│
├── Policies/
│   ├── ClassroomPolicy.php          ← teacher chỉ thao tác lớp mình phụ trách
│   └── StudentPolicy.php            ← teacher chỉ thao tác student trong lớp mình
│
├── Providers/
│   ├── AppServiceProvider.php
│   └── RepositoryServiceProvider.php ← bind interface → eloquent impl
│
└── Models/
    ├── User.php                     ← Login + hasOne(Role) + belongsToMany(Classroom)
    ├── Role.php
    ├── Classroom.php
    └── Student.php
```

---

## 4. Database Schema

```
┌──────────┐        ┌─────────────────────┐        ┌──────────────┐
│  roles   │        │       users         │        │  classrooms  │
├──────────┤        ├─────────────────────┤        ├──────────────┤
│ id       │◄───┐   │ id                  │   ┌───►│ id           │
│ name     │    │   │ role_id (FK)        │───┘    │ name         │
│ code     │    └───│ name, email, ...    │        │ grade        │
└──────────┘        │ phone, avatar       │        │ school_year  │
                    │ status              │        │ description  │
                    └──────────┬──────────┘        └──────┬───────┘
                               │                          │
                               │  ┌────────────────────┐  │
                               └─►│ classroom_teacher  │◄─┘
                                  ├────────────────────┤
                                  │ classroom_id (FK)  │
                                  │ user_id (FK)       │
                                  │ is_homeroom (bool) │
                                  └────────────────────┘

                    ┌─────────────────────┐
                    │      students       │
                    ├─────────────────────┤
                    │ id                  │
                    │ classroom_id (FK)   │──► classrooms
                    │ student_code        │
                    │ name, dob, gender   │
                    │ address             │
                    │ parent_name         │
                    │ parent_phone        │
                    │ avatar              │
                    │ status              │
                    └─────────────────────┘
```

### Relationships
- `Role` hasMany `User`
- `User` belongsTo `Role`
- `User` belongsToMany `Classroom` qua pivot `classroom_teacher` (withPivot `is_homeroom`)
- `Classroom` belongsToMany `User` (teachers)
- `Classroom` hasMany `Student`
- `Student` belongsTo `Classroom`

---

## 5. Permission Model

| Hành động | Hiệu trưởng | Giáo viên |
|---|:---:|:---:|
| CRUD giáo viên (users) | ✓ | ✗ |
| Duyệt giáo viên đăng ký mới | ✓ | ✗ |
| Xem tất cả lớp | ✓ | ✗ |
| Xem/sửa lớp được phân | ✓ | ✓ (lớp mình phụ trách) |
| CRUD lớp | ✓ | ✗ |
| CRUD học sinh tất cả lớp | ✓ | ✗ |
| CRUD học sinh trong lớp mình | ✓ | ✓ |

### Implement
- Middleware `role:principal` cho route admin-only
- `ClassroomPolicy::update($user, $classroom)`: `principal OR $classroom->teachers->contains($user->id)`
- `StudentPolicy::update($user, $student)`: `principal OR $student->classroom->teachers->contains($user->id)`
- Repository có `forCurrentTeacher()` lọc theo `auth()->id()` qua pivot

---

## 6. Registration & Approval Flow

```
[Đăng ký mới]
     │
     ▼
RegisteredUserController override:
  - Tạo User với role_id=teacher, status=INACTIVE
     │
     ▼
Login attempt:
  - Nếu status != ACTIVE → logout + flash error "Tài khoản chờ duyệt"
     │
     ▼
[Hiệu trưởng] vào /users?status=inactive
  - Click "Duyệt" → set status=ACTIVE → toastr success
     │
     ▼
Giáo viên login thành công → Dashboard
```

---

## 7. File Upload Convention

| File | Disk | Path | Max size | Mime |
|---|---|---|---|---|
| User avatar | `public` | `avatars/users/` | 2 MB | jpg, jpeg, png |
| Student avatar | `public` | `avatars/students/` | 2 MB | jpg, jpeg, png |

- Tất cả constant ở `FileConstant.php`
- Service xử lý: `Storage::disk('public')->putFile(...)` + xóa file cũ khi update/delete
- Hiển thị: `asset('storage/' . $path)`
- Symlink: chạy `php artisan storage:link` 1 lần khi setup

---

## 8. Flash Message via Toastr

```php
// Controller
return redirect()->route('users.index')
    ->with('success', 'Tạo giáo viên thành công');
```

→ Blade partial `resources/views/partials/toastr.blade.php` (included trong master layout) tự động đọc session(`success`/`error`/`warning`/`info`) và render JS:

```js
toastr.success('Tạo giáo viên thành công');
```

---

## 9. Conventions Tổng Quát

- **PSR-4** namespace: `App\Constants`, `App\Services`, `App\Repositories\Contracts`, `App\Repositories\Eloquent`
- **Naming:**
  - Interface: `XxxRepositoryInterface` (suffix Interface)
  - Implementation: `XxxRepository` (không suffix Eloquent ở class name, chỉ trong folder)
  - Service: `XxxService`
  - Request: `StoreXxxRequest`, `UpdateXxxRequest`
- **Constants:** UPPER_SNAKE_CASE, ưu tiên dùng `const` thay vì enum để Blade dễ truy cập
- **Routes:** RESTful resource, group theo middleware `auth` + `role:`
- **Migration:** dùng `foreignId()->constrained()->cascadeOnDelete()` cho FK
- **Soft delete:** áp dụng cho `users`, `classrooms`, `students` (không xóa cứng dữ liệu trường)

---

## 10. Test Golden Path

1. Truy cập `/register` → đăng ký giáo viên mới → status=inactive
2. Login với principal seeded → vào "Giáo viên chờ duyệt" → duyệt account vừa tạo
3. Logout, login bằng tài khoản giáo viên mới → vào dashboard
4. Principal: tạo classroom → assign teacher (chọn nhiều, 1 homeroom)
5. Teacher: vào "Lớp của tôi" → tạo student → upload avatar → edit/delete
6. Toastr success bắn sau mỗi action
