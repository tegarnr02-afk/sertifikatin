@extends('admin.layouts.app')
@section('title', 'Kategori Layanan')
@section('page-title', 'Kategori Layanan')

@push('styles')
  <style>
    .page-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: .75rem;
    }

    .page-header h2 {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--gray-900);
      display: flex;
      align-items: center;
      gap: .55rem;
    }

    .page-header h2 .title-icon {
      width: 34px;
      height: 34px;
      border-radius: var(--radius-sm);
      background: var(--blue-100);
      color: var(--blue-700);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .9rem;
      flex-shrink: 0;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: .4rem;
      padding: .65rem 1.15rem;
      border-radius: var(--radius-sm);
      font-size: .85rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      border: none;
      font-family: inherit;
      transition: background .2s, transform .15s, box-shadow .2s, border-color .2s, color .2s;
    }

    .btn-primary {
      background: var(--blue-600);
      color: var(--white);
      box-shadow: var(--shadow-blue);
    }

    .btn-primary:hover {
      background: var(--blue-700);
      transform: translateY(-1px);
      box-shadow: 0 12px 28px rgba(37, 99, 235, .26);
    }

    .btn-outline {
      background: var(--white);
      border: 1.5px solid var(--gray-200);
      color: var(--gray-700);
    }

    .btn-outline:hover {
      border-color: var(--blue-400);
      background: var(--blue-50);
      color: var(--blue-700);
    }

    .card {
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1.5px solid var(--gray-200);
      box-shadow: var(--shadow-md);
      overflow: hidden;
    }

    .table-scroll {
      width: 100%;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      padding: .8rem 1.1rem;
      font-size: .72rem;
      font-weight: 700;
      color: var(--gray-500);
      text-transform: uppercase;
      letter-spacing: .06em;
      background: var(--gray-50);
      border-bottom: 1px solid var(--gray-200);
      text-align: left;
      white-space: nowrap;
    }

    td {
      padding: .85rem 1.1rem;
      font-size: .85rem;
      color: var(--gray-700);
      border-bottom: 1px solid var(--gray-100);
      vertical-align: middle;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover td {
      background: var(--blue-50);
    }

    .cat-name {
      font-weight: 600;
      color: var(--gray-900);
    }

    .cat-slug {
      font-size: .78rem;
      color: var(--gray-400);
      font-family: monospace;
    }

    .badge-count {
      display: inline-flex;
      align-items: center;
      padding: .3rem .7rem;
      border-radius: 999px;
      background: var(--blue-100);
      color: var(--blue-700);
      font-weight: 700;
      font-size: .75rem;
      white-space: nowrap;
    }

    .badge-count.zero {
      background: var(--gray-100);
      color: var(--gray-400);
    }

    .actions {
      display: flex;
      gap: .4rem;
      justify-content: flex-end;
    }

    .actions button,
    .actions a.btn {
      padding: .4rem .7rem;
      font-size: .78rem;
    }

    .btn-danger {
      background: #fef2f2;
      color: #dc2626;
      border: 1.5px solid #fecaca;
    }

    .btn-danger:hover {
      background: #ef4444;
      color: var(--white);
      border-color: #ef4444;
    }

    .empty-state {
      padding: 3rem 1.5rem;
      text-align: center;
      color: var(--gray-400);
      font-size: .85rem;
    }

    .empty-state i {
      font-size: 1.8rem;
      color: var(--gray-300);
      display: block;
      margin-bottom: .6rem;
    }

    .alert {
      padding: .8rem 1rem;
      border-radius: var(--radius-sm);
      font-size: .85rem;
      margin-bottom: 1.25rem;
    }

    .alert-success {
      background: #dcfce7;
      color: #166534;
    }

    .alert-error {
      background: #fef2f2;
      color: #dc2626;
    }

    /* ═══════════════ MODAL ═══════════════ */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, .55);
      backdrop-filter: blur(2px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      opacity: 0;
      transition: opacity .18s ease;
    }

    .modal-overlay.active {
      display: flex;
      opacity: 1;
    }

    .modal-box {
      background: var(--white);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg);
      width: 100%;
      max-width: 420px;
      max-height: calc(100vh - 2rem);
      overflow-y: auto;
      padding: 1.75rem;
      box-sizing: border-box;
      transform: scale(.94) translateY(6px);
      transition: transform .18s ease;
    }

    .modal-overlay.active .modal-box {
      transform: scale(1) translateY(0);
    }

    .modal-box.text-center {
      text-align: center;
    }

    .modal-title {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: 1.1rem;
    }

    .modal-box label {
      font-size: .8rem;
      font-weight: 700;
      color: var(--gray-700);
      display: block;
      margin-bottom: .4rem;
    }

    .modal-box input[type="text"] {
      width: 100%;
      padding: .65rem .9rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      font-size: .875rem;
      font-family: inherit;
      outline: none;
      box-sizing: border-box;
      transition: border-color .2s, box-shadow .2s;
    }

    .modal-box input[type="text"]:focus {
      border-color: var(--blue-400);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    .modal-box .error-text {
      color: #dc2626;
      font-size: .78rem;
      margin-top: .4rem;
    }

    .modal-actions {
      display: flex;
      gap: .6rem;
      margin-top: 1.5rem;
    }

    .modal-actions .btn {
      flex: 1;
      justify-content: center;
    }

    /* ── Modal konfirmasi hapus / tidak bisa hapus ── */
    .modal-icon {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: #fef2f2;
      color: #dc2626;
      font-size: 1.4rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto .9rem;
    }

    .modal-icon.warning {
      background: var(--blue-100);
      color: var(--blue-700);
    }

    .modal-text {
      font-size: .85rem;
      color: var(--gray-500);
      line-height: 1.6;
      margin-bottom: 1.4rem;
    }

    .modal-text strong {
      color: var(--gray-700);
      font-weight: 700;
    }

    /* ═══════════════ RESPONSIVE ═══════════════ */

    @media(max-width:768px) {
      .modal-box {
        padding: 1.4rem;
      }
    }

    /* Mobile: tabel dirombak jadi kartu (tanpa scroll horizontal) */
    @media(max-width:640px) {
      .page-header {
        margin-bottom: 1.1rem;
      }

      .page-header .btn {
        width: 100%;
      }

      .page-header h2 {
        font-size: 1rem;
      }

      .card {
        border-radius: var(--radius-md);
        box-shadow: none;
      }

      table,
      thead,
      tbody,
      tr,
      td {
        display: block;
        width: 100%;
      }

      thead {
        display: none;
      }

      tbody tr {
        padding: .95rem 1rem;
        border-bottom: 1px solid var(--gray-100);
      }

      tbody tr:last-child {
        border-bottom: none;
      }

      tr:hover td {
        background: transparent;
      }

      td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .35rem 0;
        border-bottom: none;
        font-size: .85rem;
      }

      td::before {
        content: attr(data-label);
        font-size: .68rem;
        font-weight: 700;
        color: var(--gray-400);
        text-transform: uppercase;
        letter-spacing: .05em;
        flex-shrink: 0;
      }

      td.cell-name {
        padding-top: 0;
      }

      td.cell-name::before {
        display: none;
      }

      .cat-name {
        font-size: .95rem;
      }

      td.cell-actions {
        padding-top: .6rem;
        margin-top: .4rem;
        border-top: 1px dashed var(--gray-100);
      }

      td.cell-actions::before {
        display: none;
      }

      .actions {
        width: 100%;
        justify-content: flex-start;
      }

      .actions .btn {
        flex: 1;
        justify-content: center;
      }

      .empty-state {
        padding: 2.4rem 1.25rem;
      }
    }

    @media(max-width:400px) {
      .modal-box {
        padding: 1.1rem;
      }

      .modal-actions {
        flex-direction: column-reverse;
      }
    }
  </style>
@endpush

@section('content')
  <div class="page-header">
    <h2><span class="title-icon"><i class="fas fa-tags"></i></span> Kategori Layanan</h2>
    <button type="button" class="btn btn-primary" onclick="openCreateModal()">
      <i class="fas fa-plus"></i> Tambah Kategori
    </button>
  </div>

  @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
  @endif

  <div class="card">
    @if($categories->count())
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Nama Kategori</th>
              <th>Slug</th>
              <th>Jumlah Layanan</th>
              <th style="text-align:right;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($categories as $cat)
              <tr>
                <td class="cat-name cell-name" data-label="Nama Kategori">{{ $cat->name }}</td>
                <td class="cat-slug" data-label="Slug">{{ $cat->slug }}</td>
                <td data-label="Jumlah Layanan">
                  <span class="badge-count {{ $cat->services_count == 0 ? 'zero' : '' }}">
                    {{ $cat->services_count }} layanan
                  </span>
                </td>
                <td class="cell-actions" data-label="Aksi">
                  <div class="actions">
                    <button type="button" class="btn btn-outline"
                      onclick="openEditModal('{{ route('admin.categories.update', $cat) }}', '{{ $cat->id }}', '{{ addslashes($cat->name) }}')">
                      <i class="fas fa-edit"></i> Edit
                    </button>

                    @if($cat->services_count > 0)
                      <button type="button" class="btn btn-danger"
                        onclick="openCannotDeleteModal('{{ addslashes($cat->name) }}', {{ $cat->services_count }})">
                        <i class="fas fa-trash"></i>
                      </button>
                    @else
                      <button type="button" class="btn btn-danger"
                        onclick="openDeleteModal('{{ route('admin.categories.destroy', $cat) }}', '{{ addslashes($cat->name) }}')">
                        <i class="fas fa-trash"></i>
                      </button>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="empty-state">
        <i class="fas fa-inbox"></i>
        Belum ada kategori. <a href="#" onclick="openCreateModal(); return false;">Tambah sekarang</a>
      </div>
    @endif
  </div>

  {{-- ═══════════ MODAL TAMBAH KATEGORI ═══════════ --}}
  <div class="modal-overlay" id="createCategoryModal" onclick="if(event.target===this) closeModal('createCategoryModal')">
    <div class="modal-box">
      <div class="modal-title">Tambah Kategori</div>
      <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <label>Nama Kategori</label>
        <input type="text" name="name" value="{{ old('category_id') ? '' : old('name') }}"
          placeholder="mis: Sertifikasi ISO" autocomplete="off">
        @if($errors->any() && !old('category_id'))
          @error('name')
            <p class="error-text">{{ $message }}</p>
          @enderror
        @endif
        <div class="modal-actions">
          <button type="button" class="btn btn-outline" onclick="closeModal('createCategoryModal')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  {{-- ═══════════ MODAL EDIT KATEGORI ═══════════ --}}
  <div class="modal-overlay" id="editCategoryModal" onclick="if(event.target===this) closeModal('editCategoryModal')">
    <div class="modal-box">
      <div class="modal-title">Edit Kategori</div>
      <form method="POST" action="" id="editCategoryForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="category_id" id="editCategoryId">
        <label>Nama Kategori</label>
        <input type="text" name="name" id="editCategoryName" value="{{ old('category_id') ? old('name') : '' }}"
          placeholder="mis: Sertifikasi ISO" autocomplete="off">
        @if($errors->any() && old('category_id'))
          @error('name')
            <p class="error-text">{{ $message }}</p>
          @enderror
        @endif
        <div class="modal-actions">
          <button type="button" class="btn btn-outline" onclick="closeModal('editCategoryModal')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  {{-- ═══════════ MODAL KONFIRMASI HAPUS ═══════════ --}}
  <div class="modal-overlay" id="deleteCategoryModal" onclick="if(event.target===this) closeModal('deleteCategoryModal')">
    <div class="modal-box text-center">
      <div class="modal-icon"><i class="fas fa-trash-alt"></i></div>
      <div class="modal-title">Hapus Kategori?</div>
      <div class="modal-text">
        Kamu akan menghapus kategori <strong id="deleteCategoryName">ini</strong>.
        Tindakan ini tidak dapat dibatalkan.
      </div>
      <form id="deleteCategoryForm" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="modal-actions">
          <button type="button" class="btn btn-outline" onclick="closeModal('deleteCategoryModal')">Batal</button>
          <button type="submit" class="btn btn-danger" style="flex:1;justify-content:center;">
            <i class="fas fa-trash"></i> Ya, Hapus
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- ═══════════ MODAL TIDAK BISA HAPUS ═══════════ --}}
  <div class="modal-overlay" id="cannotDeleteModal" onclick="if(event.target===this) closeModal('cannotDeleteModal')">
    <div class="modal-box text-center">
      <div class="modal-icon warning"><i class="fas fa-exclamation-triangle"></i></div>
      <div class="modal-title">Tidak Bisa Dihapus</div>
      <div class="modal-text">
        Kategori <strong id="cannotDeleteName">ini</strong> masih dipakai oleh
        <strong id="cannotDeleteCount">0</strong> layanan.
        Pindahkan atau hapus layanan tersebut terlebih dahulu sebelum menghapus kategori ini.
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-primary" style="flex:1;justify-content:center;"
          onclick="closeModal('cannotDeleteModal')">Mengerti</button>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    function openCreateModal() {
      document.getElementById('createCategoryModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function openEditModal(actionUrl, categoryId, categoryName) {
      document.getElementById('editCategoryForm').setAttribute('action', actionUrl);
      document.getElementById('editCategoryId').value = categoryId;
      document.getElementById('editCategoryName').value = categoryName;
      document.getElementById('editCategoryModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function openDeleteModal(actionUrl, categoryName) {
      document.getElementById('deleteCategoryForm').setAttribute('action', actionUrl);
      document.getElementById('deleteCategoryName').textContent = categoryName;
      document.getElementById('deleteCategoryModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function openCannotDeleteModal(categoryName, count) {
      document.getElementById('cannotDeleteName').textContent = categoryName;
      document.getElementById('cannotDeleteCount').textContent = count;
      document.getElementById('cannotDeleteModal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
      document.getElementById(id).classList.remove('active');
      document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeModal('createCategoryModal');
        closeModal('editCategoryModal');
        closeModal('deleteCategoryModal');
        closeModal('cannotDeleteModal');
      }
    });

    // Auto-buka modal lagi kalau validasi gagal
    @if($errors->any())
      @if(old('category_id'))
        document.addEventListener('DOMContentLoaded', function () {
          openEditModal(
            "{{ route('admin.categories.update', old('category_id')) }}",
            "{{ old('category_id') }}",
            "{{ old('name') }}"
          );
        });
      @else
        document.addEventListener('DOMContentLoaded', function () {
          openCreateModal();
        });
      @endif
    @endif
  </script>
@endpush