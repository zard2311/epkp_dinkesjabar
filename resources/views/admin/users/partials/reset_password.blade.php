<!-- Modal Reset Password -->
<div class="modal fade" id="admin{{$user->id}}" tabindex="10" role="dialog"
    aria-labelledby="adminModalLabel{{$user->id}}" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid rgba(0,0,0,.05);">
                <h4 class="modal-title font-weight-bold" id="adminModalLabel{{$user->id}}">
                    <i class="fas fa-key text-warning mr-2"></i>Reset Password Akun
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('admin.admin_reset', $user->id)}}" method="post">
                @csrf
                @method('patch')
                <div class="modal-body">
                    <div class="alert alert-secondary py-2 px-3 mb-3" style="font-size: 0.85rem;">
                        <div><strong>Nama:</strong> {{ $user->name }}</div>
                        <div><strong>Email:</strong> {{ $user->email }}</div>
                    </div>

                    <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }} mb-2">
                        <label class="form-control-label font-weight-bold" for="input-password-{{$user->id}}">
                            {{ __('Password Baru') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-alternative">
                            <input type="password" name="password" id="input-password-{{$user->id}}"
                                class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                placeholder="Masukkan password baru..." value="" required minlength="12"
                                pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{12,}"
                                title="Minimal 12 karakter, mengandung huruf kapital, huruf nonkapital, angka, dan karakter spesial"
                                autocomplete="new-password">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary px-3" type="button" onclick="togglePasswordVisibility('{{$user->id}}')" title="Lihat/Sembunyikan Password">
                                    <i class="fa fa-eye" id="toggle-icon-{{$user->id}}"></i>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted mt-2 d-block" style="font-size: 0.8rem;">
                            <i class="fas fa-shield-alt text-primary mr-1"></i>Minimal <strong>12 karakter</strong>, mengandung minimal <strong>1 huruf kapital</strong>, <strong>1 huruf nonkapital</strong>, <strong>1 angka</strong>, dan <strong>1 karakter spesial</strong>. Password akan otomatis tersinkronisasi ke seluruh database tahun.
                        </small>
                        @if ($errors->has('password'))
                        <span class="invalid-feedback d-block mt-1" role="alert">
                            <strong>{{ $errors->first('password') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm font-weight-bold">
                        <i class="fas fa-check mr-1"></i>Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
if (typeof togglePasswordVisibility === 'undefined') {
    function togglePasswordVisibility(id) {
        var input = document.getElementById('input-password-' + id);
        var icon = document.getElementById('toggle-icon-' + id);
        if (input) {
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        }
    }
}
</script>
