@extends('admin.layouts.app')
@section('title', 'Kelola Blog')
@section('page-title', 'Kelola Blog')

@push('styles')
  <style>
    /* Token warna & radius/shadow sudah didefinisikan global di
       admin.layouts.app (:root --blue-950...--shadow-blue).
       Halaman ini tinggal pakai — struktur sama persis dengan
       Kelola Layanan supaya konsisten di seluruh admin. */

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

    .header-actions {
      display: flex;
      gap: .6rem;
      flex-wrap: wrap;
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
      box-sizing: border-box;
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

    /* Artikel: thumbnail + judul, khusus halaman blog */
    .blog-item {
      display: flex;
      align-items: center;
      gap: .75rem;
      min-width: 0;
    }

    .blog-thumb {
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
      flex-wrap: wrap;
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

    /* ═══════════════ RESPONSIVE ═══════════════ */

    @media(max-width:768px) {
      .modal-box {
        padding: 1.4rem 1.25rem 1.25rem;
      }
    }

    @media (max-width: 640px) {
      .page-header {
        margin-bottom: 1.1rem;
      }

      .page-header h2 {
        font-size: 1rem;
      }

      .header-actions {
        width: 100%;
      }

      .header-actions .btn {
        flex: 1;
      }

      .filter-bar {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .6rem;
      }

      .filter-bar input[name="search"] {
        grid-column: 1/-1;
      }

      .filter-bar select,
      .filter-bar input {
        width: 100%;
        box-sizing: border-box;
      }

      .filter-bar button[type="submit"],
      .filter-bar a.btn {
        grid-column: 1/-1;
      }

      .card {
        border-radius: var(--radius-md);
        box-shadow: none;
      }

      /* Tabel -> kartu, konsisten dengan halaman admin lain */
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
        padding: .3rem 0;
        border-bottom: none;
      }

      td[data-label]:not(.cell-article):not(.cell-actions) {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
      }

      td[data-label]:not(.cell-article):not(.cell-actions)::before {
        content: attr(data-label);
        font-size: .68rem;
        font-weight: 700;
        color: var(--gray-400);
        text-transform: uppercase;
        letter-spacing: .05em;
        flex-shrink: 0;
      }

      td.cell-number {
        display: none;
      }

      td.cell-article {
        padding-bottom: .6rem;
      }

      .item-name {
        max-width: 100%;
      }

      td.cell-actions {
        padding-top: .6rem;
        margin-top: .3rem;
        border-top: 1px dashed var(--gray-100);
      }

      .actions {
        width: 100%;
        justify-content: flex-start;
        flex-wrap: wrap;
      }

      .actions .btn {
        flex: 1;
        min-width: 44px;
      }

      .pager {
        justify-content: center;
        text-align: center;
      }

      .modal-actions {
        flex-direction: column-reverse;
      }
    }
  </style>
@endpush

@section('content')
  <div class="page-header">
    <h2><span class="title-icon"><i class="fas fa-newspaper"></i></span> Kelola Blog</h2>
    <div class="header-actions">
      <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-outline">
        <i class="fas fa-tags"></i> Kelola Kategori
      </a>
      <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tulis Artikel
      </a>
    </div>
  </div>

  <form method="GET" class="filter-bar">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel...">
    <select name="category">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
      @endforeach
    </select>
    <select name="status">
      <option value="">Semua Status</option>
      <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
      <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
    </select>
    <button type="submit" class="btn btn-outline"><i class="fas fa-search"></i> Cari</button>
    @if(request()->hasAny(['search', 'category', 'status']))
      <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline"><i class="fas fa-times"></i> Reset</a>
    @endif
  </form>

  <div class="card">
    @if($blogs->count())
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Artikel</th>
              <th>Kategori</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($blogs as $blog)
              <tr>
                <td class="cell-number" data-label="#">{{ $loop->iteration + ($blogs->currentPage() - 1) * $blogs->perPage() }}</td>
                <td class="cell-article" data-label="Artikel">
                  <div class="blog-item">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="blog-thumb"
                      onerror="this.src='https://via.placeholder.com/80x80/2563eb/ffffff?text=S'">
                    <div style="min-width:0;">
                      <div class="item-name"><i class="fas fa-file-alt"></i> {{ $blog->title }}</div>
                      <div class="item-meta">/blog/{{ $blog->slug }}</div>
                    </div>
                  </div>
                </td>
                <td data-label="Kategori">{{ $blog->category ?? '—' }}</td>
                <td data-label="Status">
                  @if($blog->is_published)
                    <span class="badge badge-green">Published</span>
                  @else
                    <span class="badge badge-gray">Draft</span>
                  @endif
                </td>
                <td data-label="Tanggal">{{ $blog->created_at->format('d M Y') }}</td>
                <td class="cell-actions" data-label="Aksi">
                  <div class="actions">
                    <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="btn btn-outline btn-sm"
                      title="Lihat"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-outline btn-sm" title="Edit"><i
                        class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('admin.blogs.toggle', $blog) }}" style="display:inline">
                      @csrf @method('PATCH')
                      <button class="btn btn-outline btn-sm" title="Toggle Status">
                        <i class="fas {{ $blog->is_published ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                      </button>
                    </form>

                    {{-- Tombol Hapus: tidak submit langsung, hanya membuka modal --}}
                    <button type="button" class="btn btn-danger btn-sm" title="Hapus"
                      onclick="openDeleteModal('{{ route('admin.blogs.destroy', $blog) }}', '{{ addslashes($blog->title) }}')">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $blogs->onEachSide(1)->links('vendor.pagination.custom') }}
    @else
      <div class="empty-state">
        <i class="fas fa-inbox"></i>
        Belum ada artikel. <a href="{{ route('admin.blogs.create') }}">Tulis sekarang</a>
      </div>
    @endif
  </div>

  {{-- ═══════════ MODAL KONFIRMASI HAPUS ═══════════ --}}
  <div class="modal-overlay" id="deleteModal" onclick="if(event.target===this) closeDeleteModal()">
    <div class="modal-box">
      <div class="modal-icon"><i class="fas fa-trash-alt"></i></div>
      <div class="modal-title">Hapus Artikel?</div>
      <div class="modal-text">
        Kamu akan menghapus <strong id="deleteModalName">artikel ini</strong>.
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
    function openDeleteModal(actionUrl, blogTitle) {
      const modal = document.getElementById('deleteModal');
      const form = document.getElementById('deleteModalForm');
      const nameEl = document.getElementById('deleteModalName');

      form.setAttribute('action', actionUrl);
      nameEl.textContent = blogTitle || 'artikel ini';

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