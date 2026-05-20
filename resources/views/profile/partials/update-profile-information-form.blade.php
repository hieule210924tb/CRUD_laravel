@if (session('status') === 'profile-updated')
    @push('js')<script>toastr.success('Cập nhật hồ sơ thành công.');</script>@endpush
@endif

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="form-group">
        <label for="profile_name">Họ tên</label>
        <input id="profile_name" name="name" type="text" class="form-control @error('name', 'updateProfileInformation') is-invalid @enderror"
               value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
        @error('name', 'updateProfileInformation')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="profile_email">Email</label>
        <input id="profile_email" name="email" type="email" class="form-control @error('email', 'updateProfileInformation') is-invalid @enderror"
               value="{{ old('email', $user->email) }}" required autocomplete="username">
        @error('email', 'updateProfileInformation')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <small class="text-warning d-block mt-1">
                Email chưa được xác minh.
                <a href="#" onclick="document.getElementById('send-verification').submit(); return false;">Gửi lại email xác minh</a>
            </small>
            <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-none">@csrf</form>
            @if (session('status') === 'verification-link-sent')
                <small class="text-success d-block">Đã gửi link xác minh mới.</small>
            @endif
        @endif
    </div>

    <button class="btn btn-primary"><i class="fas fa-save"></i> Lưu</button>
</form>
