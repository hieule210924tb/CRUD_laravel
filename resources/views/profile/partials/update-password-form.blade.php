@if (session('status') === 'password-updated')
    @push('js')<script>toastr.success('Đổi mật khẩu thành công.');</script>@endpush
@endif

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="form-group">
        <label for="current_password">Mật khẩu hiện tại</label>
        <input id="current_password" name="current_password" type="password"
               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
               autocomplete="current-password">
        @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="new_password">Mật khẩu mới</label>
        <input id="new_password" name="password" type="password"
               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
               autocomplete="new-password">
        @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Xác nhận mật khẩu mới</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
    </div>

    <button class="btn btn-warning"><i class="fas fa-key"></i> Đổi mật khẩu</button>
</form>
