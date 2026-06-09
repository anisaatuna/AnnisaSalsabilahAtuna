<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Profil Akun</h4>

        <div class="card mb-4">
            <h5 class="card-header">Detail Pengguna</h5>
            <div class="card-body">
                <div class="d-flex align-items-start align-items-sm-center gap-4">
                    <img src="<?= $_SESSION['path_photo'] ?? 'assets/img/avatars/1.png' ?>" alt="Foto Profil"
                        class="d-block rounded" height="100" width="100" id="uploadedAvatar" />

                    <div class="button-wrapper">
                        <form action="?q=up_profile" method="POST" enctype="multipart/form-data">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload Foto Baru</span>
                                <i class="bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" name="foto" class="account-file-input" hidden
                                    accept="image/*" />
                            </label>
                            <button type="submit" class="btn btn-success mb-4">Simpan</button>
                        </form>
                        <!-- Note Upload -->
                        <div class="alert alert-info p-2" role="alert" style="max-width: 300px;">
                            <strong>Note:</strong><br>
                            Format gambar yang diizinkan: <strong>JPG, JPEG, PNG</strong>.<br>
                            Ukuran maksimum: <strong>800 KB</strong>.
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-0" />
            <form action="?q=edit_profile" method="POST">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input class="form-control" type="text" name="name" value="<?= $_SESSION['name'] ?>"
                                required />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Username</label>
                            <input class="form-control" type="text" name="username" value="<?= $_SESSION['username'] ?>"
                                required />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" name="email" value="<?= $_SESSION['email'] ?>"
                                required />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Role</label>
                            <input class="form-control" type="text" value="<?= ucfirst($_SESSION['role']) ?>"
                                readonly />
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>