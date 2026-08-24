@extends('admin.layouts.app')
@section('title', 'Kelola Layanan')
@section('page-title', 'Kelola Layanan')

@push('styles')
  <style>
    /* Token warna & radius/shadow sudah didefinisikan global di
       admin.layouts.app (:root --blue-950...--shadow-blue).
       Halaman ini tinggal pakai. */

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

    .btn-sm {
      padding: .4rem .7rem;
      font-size: .78rem;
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

    .filter-bar {
      display: flex;
      gap: .75rem;
      flex-wrap: wrap;
      margin-bottom: 1.25rem;
    }

    .filter-bar input,
    .filter-bar select {
      padding: .6rem .9rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      font-size: .85rem;
      font-family: inherit;
      background: var(--gray-50);
      color: var(--gray-900);
      outline: none;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }

    .filter-bar input:focus,
    .filter-bar select:focus {
      border-color: var(--blue-400);
      background: var(--white);
      box-shadow: 0 0 0 4px var(--blue-50);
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

    tr {
      transition: background .15s;
    }

    tr:hover td {
      background: var(--blue-50);
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      padding: .3rem .7rem;
      border-radius: 999px;
      font-size: .72rem;
      font-weight: 700;
      letter-spacing: .02em;
      white-space: nowrap;
    }

    .badge::before {
      content: '';
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: currentColor;
      flex-shrink: 0;
    }

    .badge-green {
      background: #dcfce7;
      color: #166534;
    }

    .badge-gray {
      background: var(--gray-100);
      color: var(--gray-600);
    }

    /* Layanan: thumbnail cover + nama, sama seperti pola blog-item di
       halaman Kelola Blog supaya konsisten di seluruh admin */
    .service-item {
      display: flex;
      align-items: center;
      gap: .75rem;
      min-width: 0;
    }

    .service-thumb {
      width: 46px;
      height: 46px;
      border-radius: var(--radius-sm);
      object-fit: cover;
      flex-shrink: 0;
      background: var(--gray-100);
      border: 1px solid var(--gray-200);
    }

    .item-name {
      font-weight: 600;
      color: var(--gray-900);
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
      max-width: 320px;
    }

    .item-name i {
      color: var(--blue-600);
      margin-right: .3rem;
    }

    .item-meta {
      font-size: .76rem;
      color: var(--gray-400);
      margin-top: .1rem;
      word-break: break-all;
    }

    .actions {
      display: flex;
      gap: .4rem;
      align-items: center;
    }

    /* ── Pagination (pakai vendor/pagination/custom.blade.php) ── */
    .pager {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: .75rem;
      padding: 1rem 1.1rem;
      border-top: 1px solid var(--gray-100);
    }

    .pager-info {
      font-size: .8rem;
      color: var(--gray-500);
    }

    .pager-info strong {
      color: var(--gray-700);
      font-weight: 700;
    }

    .pager-controls {
      display: flex;
      align-items: center;
      gap: .35rem;
    }

    .pager-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 34px;
      height: 34px;
      padding: 0 .6rem;
      border-radius: var(--radius-sm);
      font-size: .8rem;
      font-weight: 600;
      border: 1.5px solid var(--gray-200);
      background: var(--white);
      text-decoration: none;
      color: var(--gray-700);
      transition: border-color .2s, background .2s, color .2s;
    }

    .pager-btn:hover {
      border-color: var(--blue-400);
      background: var(--blue-50);
      color: var(--blue-700);
    }

    .pager-btn-active {
      background: var(--blue-600);
      color: var(--white);
      border-color: var(--blue-600);
      box-shadow: var(--shadow-blue);
    }

    .pager-btn-active:hover {
      background: var(--blue-600);
      color: var(--white);
    }

    .pager-btn-disabled {
      color: var(--gray-300);
      background: var(--gray-50);
      cursor: not-allowed;
    }

    .pager-btn-disabled:hover {
      border-color: var(--gray-200);
      background: var(--gray-50);
      color: var(--gray-300);
    }

    .pager-ellipsis {
      border: none;
      background: none;
      color: var(--gray-400);
      min-width: auto;
      padding: 0 .2rem;
    }

    .pager-ellipsis:hover {
      background: none;
      border: none;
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

    .empty-state a {
      color: var(--blue-600);
      font-weight: 700;
      text-decoration: none;
    }

    .empty-state a:hover {
      text-decoration: underline;
    }

    /* ═══════════════════════════════════════
       MODAL KONFIRMASI HAPUS
    ═══════════════════════════════════════ */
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
      max-width: 380px;
      max-height: calc(100vh - 2rem);
      overflow-y: auto;
      padding: 1.75rem 1.5rem 1.5rem;
      box-sizing: border-box;
      text-align: center;
      transform: scale(.94) translateY(6px);
      transition: transform .18s ease;
    }

    .modal-overlay.active .modal-box {
      transform: scale(1) translateY(0);
    }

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

    .modal-title {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: .4rem;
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

    .modal-actions {
      display: flex;
      gap: .6rem;
    }

    .modal-actions .btn {
      flex: 1;
      justify-content: center;
    }

    /* ══════════════════════════════════════════════════
       MOBILE (≤768px — selaras breakpoint sidebar admin)
       Tabel diubah jadi kartu bertumpuk lewat CSS Grid,
       tanpa perlu ubah markup Blade sama sekali: setiap
       <td> dipetakan ke grid-area lewat nth-child, jadi
       urutan visualnya bisa diatur ulang bebas.
    ══════════════════════════════════════════════════ */
    @media (max-width: 768px) {
      .page-header {
        align-items: flex-start;
      }

      .page-header h2 {
        margin-bottom: .35rem;
      }

      .page-header > div {
        width: 100%;
        margin-top: .5rem;
      }

      .page-header .btn {
        flex: 1;
        justify-content: center;
      }

      .filter-bar {
        flex-direction: row;
        flex-wrap: nowrap;
        align-items: stretch;
        gap: .5rem;
      }

      .filter-bar input[type="text"],
      .filter-bar select {
        min-width: 0;
        font-size: .8rem;
      }

      .filter-bar input[type="text"] {
        flex: 1 1 0;
      }

      .filter-bar select {
        flex: 1.6 1 0;
        padding-left: .55rem;
        padding-right: .3rem;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
      }

      /* Tombol Cari/Reset jadi ikon saja di baris sempit — teksnya
         "disembunyikan" pakai font-size:0 di parent lalu dikembalikan
         khusus untuk ikonnya, tanpa perlu ubah markup Blade. */
      .filter-bar .btn {
        flex: 0 0 auto;
        width: auto;
        padding: .6rem .7rem;
        font-size: 0;
      }

      .filter-bar .btn i {
        font-size: .85rem;
      }

      /* ── Card wrapper: biarkan transparan, kartu sesungguhnya
         sekarang ada di level <tr> ── */
      .card {
        background: transparent;
        border: none;
        box-shadow: none;
      }

      table,
      tbody {
        display: block;
        width: 100%;
      }

      thead {
        display: none;
      }

      tr {
        display: grid;
        grid-template-columns: 1fr auto;
        grid-template-areas:
          "name    status"
          "category category"
          "sort     sort"
          "actions  actions";
        gap: .55rem .75rem;
        background: var(--white);
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        padding: 1rem 1.1rem;
        margin-bottom: .85rem;
      }

      tr:hover {
        background: var(--white);
      }

      tr:hover td {
        background: transparent;
      }

      td {
        padding: 0;
        border-bottom: none;
      }

      /* Nomor urut (#) — tidak penting di tampilan kartu mobile */
      td:nth-child(1) {
        display: none;
      }

      /* Nama layanan + thumbnail + slug */
      td:nth-child(2) {
        grid-area: name;
        align-self: center;
      }

      /* Kategori */
      td:nth-child(3) {
        grid-area: category;
        display: flex;
        align-items: center;
        gap: .4rem;
        font-size: .8rem;
        padding-top: .55rem;
        border-top: 1px dashed var(--gray-100);
      }

      td:nth-child(3)::before {
        content: 'Kategori';
        font-size: .66rem;
        font-weight: 700;
        color: var(--gray-400);
        text-transform: uppercase;
        letter-spacing: .04em;
      }

      /* Status */
      td:nth-child(4) {
        grid-area: status;
        align-self: center;
        justify-self: end;
      }

      /* Urutan tampil */
      td:nth-child(5) {
        grid-area: sort;
        display: flex;
        align-items: center;
        gap: .4rem;
        font-size: .8rem;
      }

      td:nth-child(5)::before {
        content: 'Urutan Tampil';
        font-size: .66rem;
        font-weight: 700;
        color: var(--gray-400);
        text-transform: uppercase;
        letter-spacing: .04em;
      }

      /* Aksi */
      td:nth-child(6) {
        grid-area: actions;
        padding-top: .7rem;
        border-top: 1px solid var(--gray-100);
      }

      .actions {
        justify-content: stretch;
      }

      .actions .btn {
        flex: 1;
        justify-content: center;
      }

      /* Pagination */
      .pager {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
      }

      .pager-controls {
        justify-content: center;
        flex-wrap: wrap;
      }
    }

    @media (max-width: 380px) {
      tr {
        padding: .85rem .9rem;
      }

      .item-name {
        font-size: .82rem;
      }

      .actions {
        flex-wrap: wrap;
      }

      .actions .btn {
        flex: 1 1 auto;
        min-width: 0;
      }
    }
  </style>
@endpush

@section('content')
  <div class="page-header">
    <h2><span class="title-icon"><i class="fas fa-concierge-bell"></i></span> Kelola Layanan</h2>
    <div style="display:flex; gap:.6rem; flex-wrap:wrap;">
      <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">
        <i class="fas fa-tags"></i> Kelola Kategori
      </a>
      <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Layanan
      </a>
    </div>
  </div>

  <form method="GET" class="filter-bar">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari layanan...">
    <select name="category">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-outline"><i class="fas fa-search"></i> Cari</button>
    @if(request()->hasAny(['search', 'category']))
      <a href="{{ route('admin.services.index') }}" class="btn btn-outline"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>

  <div class="card">
    @if($services->count())
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Layanan</th>
              <th>Kategori</th>
              <th>Status</th>
              <th>Urutan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($services as $service)
              <tr>
                <td>{{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}</td>
                <td>
                  <div class="service-item">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="service-thumb"
                      onerror="this.onerror=null;this.src='https://placehold.co/80x80/2563eb/ffffff?text=S'">
                    <div style="min-width:0;">
                      <div class="item-name"><i class="fas {{ $service->icon }}"></i> {{ $service->name }}</div>
                      <div class="item-meta">/layanan/{{ $service->slug }}</div>
                    </div>
                  </div>
                </td>
                <td>{{ $service->category->name }}</td>
                <td>
                  @if($service->status === 'active')
                    <span class="badge badge-green">Aktif</span>
                  @else
                    <span class="badge badge-gray">Nonaktif</span>
                  @endif
                </td>
                <td>{{ $service->sort_order }}</td>
                <td>
                  <div class="actions">
                    <a href="{{ route('layanan.show', $service->slug) }}" target="_blank" class="btn btn-outline btn-sm"
                      title="Lihat"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline btn-sm" title="Edit"><i
                        class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.services.toggle', $service) }}" style="display:inline">
                      @csrf @method('PATCH')
                      <button class="btn btn-outline btn-sm" title="Toggle Status">
                        <i class="fas {{ $service->status === 'active' ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                      </button>
                    </form>

                    {{-- Tombol Hapus: tidak submit langsung, hanya membuka modal --}}
                    <button type="button" class="btn btn-danger btn-sm" title="Hapus"
                      onclick="openDeleteModal('{{ route('admin.services.destroy', $service) }}', '{{ addslashes($service->name) }}')">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $services->onEachSide(1)->links('vendor.pagination.custom') }}
    @else
      <div class="empty-state">
        <i class="fas fa-inbox"></i>
        Belum ada layanan. <a href="{{ route('admin.services.create') }}">Tambah sekarang</a>
      </div>
    @endif
  </div>

  {{-- ═══════════ MODAL KONFIRMASI HAPUS ═══════════ --}}
  <div class="modal-overlay" id="deleteModal" onclick="if(event.target===this) closeDeleteModal()">
    <div class="modal-box">
      <div class="modal-icon"><i class="fas fa-trash-alt"></i></div>
      <div class="modal-title">Hapus Layanan?</div>
      <div class="modal-text">
        Kamu akan menghapus <strong id="deleteModalName">layanan ini</strong>.
        Tindakan ini tidak dapat dibatalkan.
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="closeDeleteModal()">Batal</button>
        <form id="deleteModalForm" method="POST" action="" style="flex:1">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger" style="width:100%">
            <i class="fas fa-trash"></i> Ya, Hapus
          </button>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    function openDeleteModal(actionUrl, serviceName) {
      const modal = document.getElementById('deleteModal');
      const form = document.getElementById('deleteModalForm');
      const nameEl = document.getElementById('deleteModalName');

      form.setAttribute('action', actionUrl);
      nameEl.textContent = serviceName || 'layanan ini';

      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
      const modal = document.getElementById('deleteModal');
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeDeleteModal();
    });
  </script>
@endpush