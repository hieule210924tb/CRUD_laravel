@php
    $classroom ??= null;
    $currentUser = auth()->user();
    $isTeacherCreating = ! $currentUser->isPrincipal() && $classroom === null;

    $defaultTeachers = $classroom?->teachers->pluck('id')->toArray() ?? [];
    if ($isTeacherCreating) {
        $defaultTeachers[] = $currentUser->id;
    }
    $selectedTeachers = old('teachers', $defaultTeachers);

    $defaultHomeroom = optional($classroom?->teachers->firstWhere('pivot.is_homeroom', true))->id;
    if ($isTeacherCreating) {
        $defaultHomeroom = $currentUser->id;
    }
    $homeroomId = old('homeroom_id', $defaultHomeroom);
@endphp
<div class="form-row">
    <div class="form-group col-md-4">
        <label>Tên lớp *</label>
        <input name="name" class="form-control" value="{{ old('name', $classroom?->name) }}" required>
    </div>
    <div class="form-group col-md-4">
        <label>Khối *</label>
        <input type="number" name="grade" min="1" max="12" class="form-control" value="{{ old('grade', $classroom?->grade) }}" required>
    </div>
    <div class="form-group col-md-4">
        <label>Năm học *</label>
        <input name="school_year" class="form-control" placeholder="2025-2026" value="{{ old('school_year', $classroom?->school_year) }}" required>
    </div>
</div>
<div class="form-group">
    <label>Mô tả</label>
    <textarea name="description" class="form-control" rows="2">{{ old('description', $classroom?->description) }}</textarea>
</div>
<div class="form-row">
    <div class="form-group col-md-8">
        <label>Giáo viên phụ trách</label>
        <select name="teachers[]" class="form-control" multiple size="6">
            @foreach ($teachers as $t)
                <option value="{{ $t->id }}" @selected(in_array($t->id, $selectedTeachers))>
                    {{ $t->name }} ({{ $t->email }}){{ $t->id === $currentUser->id ? ' — bạn' : '' }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Giữ Ctrl/Cmd để chọn nhiều</small>
    </div>
    <div class="form-group col-md-4">
        <label>Giáo viên chủ nhiệm</label>
        @if ($isTeacherCreating)
            <input type="hidden" name="homeroom_id" value="{{ $currentUser->id }}">
            <input type="text" class="form-control" value="{{ $currentUser->name }} (bạn)" readonly>
            <small class="text-muted">Bạn tự động là GVCN khi tạo lớp</small>
        @else
            <select name="homeroom_id" class="form-control">
                <option value="">-- Chọn GVCN --</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}" @selected($homeroomId == $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
        @endif
    </div>
</div>
