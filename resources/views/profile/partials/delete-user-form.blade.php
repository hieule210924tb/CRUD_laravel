<p class="text-muted">
    Sau khi xóa, toàn bộ dữ liệu tài khoản sẽ bị xóa vĩnh viễn. Hành động này không thể hoàn tác.
</p>

<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#confirmDeleteAccount">
    <i class="fas fa-trash"></i> Xóa tài khoản
</button>

<div class="modal fade" id="confirmDeleteAccount" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf @method('delete')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác nhận xóa tài khoản</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Nhập mật khẩu để xác nhận xóa tài khoản:</p>
                    <input name="password" type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Mật khẩu" required>
                    @error('password', 'userDeletion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                    <button class="btn btn-danger">Xóa vĩnh viễn</button>
                </div>
            </div>
        </form>
    </div>
</div>

@if ($errors->userDeletion->isNotEmpty())
    @push('js')<script>$(function(){ $('#confirmDeleteAccount').modal('show'); });</script>@endpush
@endif
