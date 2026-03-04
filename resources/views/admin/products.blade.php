<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;font-family:Segoe UI;">

<div class="container py-5">

    <h2 class="mb-4 fw-bold">📦 Kelola Produk</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- ================= TAMBAH PRODUK ================= -->
    <div class="card p-4 mb-4 shadow-sm">
        <h5 class="fw-bold mb-3">Tambah Produk</h5>

        <form action="/admin/products/store"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-3">
                    <input type="text" name="name" class="form-control"
                           placeholder="Nama Produk" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="price" class="form-control"
                           placeholder="Harga" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="stock" class="form-control"
                           placeholder="Stock" required>
                </div>

                <!-- 🔥 DROPDOWN KATEGORI FINAL -->
                <div class="col-md-3">
                    <select name="category" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Snack Pedas">Snack Pedas</option>
                        <option value="Snack Manis">Snack Manis</option>
                        <option value="Frozen Food">Frozen Food</option>
                        <option value="Best Seller">Best Seller</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success">
                        Tambah Produk
                    </button>
                </div>

            </div>
        </form>
    </div>


    <!-- ================= DAFTAR PRODUK ================= -->
    <div class="card p-4 shadow-sm">
        <h5 class="fw-bold mb-3">Daftar Produk</h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stock</th>
                        <th>Kategori</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($products as $product)
                    <tr>

                        <td width="90">
                            @if($product->image)
                                <img src="/images/products/{{ $product->image }}"
                                     width="70"
                                     style="border-radius:10px;">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>
                        <td>Rp {{ number_format($product->price,0,',','.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ $product->category }}</td>

                        <td>

                            <!-- EDIT -->
                            <button class="btn btn-warning btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $product->id }}">
                                Edit
                            </button>

                            <!-- DELETE -->
                            <form action="/admin/products/delete/{{ $product->id }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>

                    <!-- ================= MODAL EDIT ================= -->
                    <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="/admin/products/update/{{ $product->id }}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Produk</h5>
                                        <button type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Nama</label>
                                            <input type="text"
                                                   name="name"
                                                   class="form-control"
                                                   value="{{ $product->name }}"
                                                   required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Harga</label>
                                            <input type="number"
                                                   name="price"
                                                   class="form-control"
                                                   value="{{ $product->price }}"
                                                   required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Stock</label>
                                            <input type="number"
                                                   name="stock"
                                                   class="form-control"
                                                   value="{{ $product->stock }}"
                                                   required>
                                        </div>

                                        <!-- 🔥 DROPDOWN EDIT FINAL -->
                                        <div class="mb-3">
                                            <label>Kategori</label>
                                            <select name="category" class="form-select" required>
                                                <option value="Snack Pedas" {{ $product->category=='Snack Pedas'?'selected':'' }}>Snack Pedas</option>
                                                <option value="Snack Manis" {{ $product->category=='Snack Manis'?'selected':'' }}>Snack Manis</option>
                                                <option value="Frozen Food" {{ $product->category=='Frozen Food'?'selected':'' }}>Frozen Food</option>
                                                <option value="Best Seller" {{ $product->category=='Best Seller'?'selected':'' }}>Best Seller</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label>Ganti Gambar</label>
                                            <input type="file"
                                                   name="image"
                                                   class="form-control">
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit"
                                                class="btn btn-success">
                                            Update
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada produk
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <div class="mt-4">
        <a href="/admin" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
