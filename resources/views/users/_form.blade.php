@php($user ??= null)
<div class="form-row">
    <div class="form-group col-md-6">
        <label>Họ tên *</label>
        <input name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
    </div>
    <div class="form-group col-md-6">
        <label>Email *</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label>SĐT</label>
        <input name="phone" class="form-control" value="{{ old('phone', $user?->phone) }}">
    </div>
    <div class="form-group col-md-6">
        <label>Trạng thái *</label>
        <select name="status" class="form-control" required>
            @foreach (\App\Constants\UserStatusConstant::all() as $s)
                <option value="{{ $s }}" @selected(old('status', $user?->status ?? \App\Constants\UserStatusConstant::ACTIVE) === $s)>{{ \App\Constants\UserStatusConstant::label($s) }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label>Mật khẩu {{ $user ? '(để trống nếu không đổi)' : '*' }}</label>
        <input type="password" name="password" class="form-control" @if(!$user) required @endif>
    </div>
    <div class="form-group col-md-6">
        <label>Xác nhận mật khẩu</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
</div>
<div class="form-group">
    <label>Ảnh đại diện (jpg/png ≤ 2MB)</label>
    <input type="file" name="avatar" class="form-control-file" accept="image/*">
    @if ($user?->avatar)
        <div class="mt-2"><img src="{{ asset('storage/'.$user->avatar) }}" width="80" class="img-thumbnail"></div>
    @endif
</div>
