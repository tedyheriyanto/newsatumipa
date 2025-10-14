<!-- Modal -->
<div class="modal fade" id="detail_user{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="flex h-1 fw-semibold">
                    <i class="fa fa-circle"></i>
                    <span class="modal-title" id="exampleModalCenterTitle">Detail User
                    </span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <form method="post" action="{{ url('/administrator/data_pengguna/edit/' . $item->id) }}">
                <div class="modal-body">
                    @csrf
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="name" class="form-control" name="name"
                            value="{{ $item->name }}">
                    </div>
                    @if ($item->hasRole('dosen|mahasiswa'))
                        <div class="form-group mt-2">
                            <label for="name">
                                @if ($item->hasRole('dosen'))
                                    NIP
                                @endif
                                @if ($item->hasRole('mahasiswa'))
                                    NIM
                                @endif
                            </label>
                            <input type="text" class="form-control" name="nim_nip" readonly
                                value="{{ $item->nim_nip }}">
                        </div>
                    @endif
                    <div class="form-group mt-2">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email"
                            value="{{ $item->email }}">
                    </div>
                    <div class="form-group mt-2">
                        <label for="password{{ $item->id }}">Reset Password</label>
                        <span class="text-sm small">*Kosongkan jika tidak ingin merubah password</span>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button type="button" onclick="genPassword({{ $item->id }})"
                                    class="btn btn-lg input-group-text"
                                    style="border-radius: 0% !important; height: 100%; border: none; margin-right:1px"
                                    id="basic-addon1">Generate</button>
                            </div>
                            <input type="text" class="form-control" placeholder="Generate Password"
                                id="password{{ $item->id }}" aria-label="Username" name="password"
                                aria-describedby="basic-addon1" value="">
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <label for="role">Role</label>
                        <span class="text-info">
                            {{ $item->hasRole('admin') ? 'Admin' : '' }}
                            {{ $item->hasRole('dosen') ? 'Dosen' : '' }}
                            {{ $item->hasRole('mahasiswa') ? 'Mahasiswa' : '' }}

                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-light-success">Simpan</button>
            </form>
            <form method="post" action="{{ route('delete.admin-user', $item->id) }}">
                @method('delete')
                @csrf
                <button type="submit" class="btn btn-light-danger">Non Aktifkan</button>
            </form>
        </div>
    </div>
</div>
<script>
    var password = document.getElementById("password" + {{ $item->id }});

    function genPassword(id) {
        var chars = "0123456789abcdefghijklmnopqrstuvwxyz!@#$%^&*()ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        var passwordLength = 12;
        var password = "";
        for (var i = 0; i <= passwordLength; i++) {
            var randomNumber = Math.floor(Math.random() * chars.length);
            password += chars.substring(randomNumber, randomNumber + 1);
        }
        document.getElementById("password" + id).value = password;
    }
</script>
