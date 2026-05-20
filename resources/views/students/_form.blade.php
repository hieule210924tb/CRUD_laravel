@php($student ??= null)
<div class="form-row">
    <div class="form-group col-md-4">
        <label>Mã học sinh *</label>
        <input name="student_code" class="form-control" value="{{ old('student_code', $student?->student_code) }}" required>
    </div>
    <div class="form-group col-md-4">
        <label>Họ tên *</label>
        <input name="name" class="form-control" value="{{ old('name', $student?->name) }}" required>
    </div>
    <div class="form-group col-md-4">
        <label>Lớp *</label>
        <select name="classroom_id" class="form-control" required>
            <option value="">-- Chọn lớp --</option>
            @foreach ($classrooms as $c)
                <option value="{{ $c->id }}" @selected(old('classroom_id', $student?->classroom_id ?? request('classroom_id')) == $c->id)>{{ $c->name }} ({{ $c->school_year }})</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-4">
        <label>Ngày sinh</label>
        <input type="date" name="dob" class="form-control" value="{{ old('dob', $student?->dob?->format('Y-m-d')) }}">
    </div>
    <div class="form-group col-md-4">
        <label>Giới tính</label>
        <select name="gender" class="form-control">
            <option value="">--</option>
            @foreach (\App\Constants\GenderConstant::all() as $g)
                <option value="{{ $g }}" @selected(old('gender', $student?->gender) === $g)>{{ \App\Constants\GenderConstant::label($g) }}</option>
            @endforeach
        </select>
    </div>
    @if ($student)
        <div class="form-group col-md-4">
            <label>Trạng thái</label>
            <select name="status" class="form-control">
                @foreach (\App\Constants\StudentStatusConstant::all() as $s)
                    <option value="{{ $s }}" @selected(old('status', $student->status) === $s)>{{ \App\Constants\StudentStatusConstant::label($s) }}</option>
                @endforeach
            </select>
        </div>
    @endif
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label>Tên phụ huynh</label>
        <input name="parent_name" class="form-control" value="{{ old('parent_name', $student?->parent_name) }}">
    </div>
    <div class="form-group col-md-6">
        <label>SĐT phụ huynh</label>
        <input name="parent_phone" class="form-control" value="{{ old('parent_phone', $student?->parent_phone) }}">
    </div>
</div>
<div class="form-group">
    <label>Địa chỉ</label>
    <input name="address" class="form-control" value="{{ old('address', $student?->address) }}">
</div>
<div class="form-group">
    <label>Ảnh đại diện (jpg/png ≤ 2MB)</label>
    <input type="file" name="avatar" class="form-control-file" accept="image/*">
    @if ($student?->avatar)
        <div class="mt-2"><img src="{{ asset('storage/'.$student->avatar) }}" width="80" class="img-thumbnail"></div>
    @endif
</div>
