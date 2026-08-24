@extends('admin.layouts.app')
@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')

@push('styles')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css">
  <style>
    /* Token warna & radius/shadow sudah didefinisikan global di
       admin.layouts.app (:root --blue-950...--shadow-blue). */

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      color: var(--blue-600);
      text-decoration: none;
      font-size: .85rem;
      font-weight: 600;
      margin-bottom: 1.1rem;
      transition: gap .15s;
    }

    .back-link:hover {
      gap: .6rem;
      text-decoration: underline;
    }

    .form-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1.5px solid var(--gray-200);
      box-shadow: var(--shadow-md);
      padding: 1.85rem;
      max-width: 900px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.35rem 1.5rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: .45rem;
      position: relative;
      min-width: 0;
      z-index: 1;
    }

    /* Saat dropdown kategori/status terbuka, angkat form-group-nya di atas
       field lain agar tidak tertimpa (perbaikan stacking context). */
    .form-group:has(.category-dropdown.open),
    .form-group:has(.status-dropdown.open) {
      z-index: 40;
    }

    .form-group.full {
      grid-column: 1/-1;
    }

    label {
      font-size: .78rem;
      font-weight: 700;
      color: var(--gray-700);
    }

    label .req {
      color: #ef4444;
      font-weight: 700;
    }

    input[type=text],
    select,
    textarea {
      padding: .68rem .9rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      font-size: .875rem;
      font-family: inherit;
      color: var(--gray-900);
      background: var(--gray-50);
      outline: none;
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: var(--blue-400);
      background: var(--white);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    textarea {
      resize: vertical;
      line-height: 1.55;
    }

    input::placeholder,
    textarea::placeholder {
      color: var(--gray-400);
    }

    .input-error {
      border-color: #fca5a5 !important;
      background: #fef2f2 !important;
    }

    .error-msg {
      display: flex;
      align-items: center;
      gap: .3rem;
      color: #dc2626;
      font-size: .76rem;
      font-weight: 500;
    }

    .form-hint {
      color: var(--gray-400);
      font-size: .74rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: .45rem;
      padding: .7rem 1.35rem;
      border-radius: var(--radius-sm);
      font-size: .875rem;
      font-weight: 700;
      cursor: pointer;
      border: none;
      font-family: inherit;
      text-decoration: none;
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

    .form-actions {
      display: flex;
      gap: .75rem;
      margin-top: 1.75rem;
      padding-top: 1.5rem;
      border-top: 1px solid var(--gray-100);
      flex-wrap: wrap;
    }

    .section-sep {
      grid-column: 1/-1;
      border: none;
      border-top: 1px solid var(--gray-100);
      margin: .35rem 0 .1rem;
    }

    .section-label {
      grid-column: 1/-1;
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      display: flex;
      align-items: center;
      gap: .55rem;
      font-size: .78rem;
      font-weight: 700;
      color: var(--blue-700);
      text-transform: uppercase;
      letter-spacing: .06em;
      margin-top: .6rem;
    }

    .section-label i {
      width: 26px;
      height: 26px;
      border-radius: var(--radius-sm);
      background: var(--blue-100);
      color: var(--blue-700);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .72rem;
      flex-shrink: 0;
    }

    .section-label:first-child {
      margin-top: 0;
    }

    /* ===== File input ===== */
    .file-input-wrap {
      position: relative;
    }

    input[type=file] {
      padding: .55rem .9rem;
      border: 1.5px dashed var(--gray-300);
      border-radius: var(--radius-sm);
      font-size: .82rem;
      font-family: inherit;
      background: var(--gray-50);
      color: var(--gray-600);
      width: 100%;
      box-sizing: border-box;
      cursor: pointer;
      transition: border-color .2s, background .2s;
    }

    input[type=file]:hover {
      border-color: var(--blue-400);
      background: var(--blue-50);
    }

    input[type=file]:focus {
      border-color: var(--blue-400);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    /* ===== Image preview (dengan tombol hapus) ===== */
    .img-preview-wrap {
      display: none;
      align-items: center;
      flex-wrap: wrap;
      gap: 1rem;
      margin-bottom: .65rem;
    }

    .img-preview-wrap.show {
      display: flex;
    }

    .img-preview-item {
      position: relative;
      flex-shrink: 0;
    }

    .img-preview {
      width: 96px;
      height: 96px;
      object-fit: cover;
      border-radius: var(--radius-md);
      border: 1.5px solid var(--gray-200);
      display: block;
    }

    .img-remove-btn {
      position: absolute;
      top: -8px;
      right: -8px;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #ef4444;
      color: var(--white);
      border: 2px solid var(--white);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .68rem;
      padding: 0;
      box-shadow: 0 2px 6px rgba(0, 0, 0, .18);
      transition: background .15s, transform .15s;
    }

    .img-remove-btn:hover {
      background: #dc2626;
      transform: scale(1.08);
    }

    /* ===== Category Picker (dropdown, pilih dari DB) ===== */
    .category-picker {
      position: relative;
    }

    .category-picker-trigger {
      display: flex;
      align-items: center;
      gap: .6rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      background: var(--gray-50);
      padding: 0 .9rem 0 .55rem;
      cursor: pointer;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }

    .category-picker-trigger:focus-within,
    .category-picker-trigger.active {
      border-color: var(--blue-400);
      background: var(--white);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    .category-preview {
      width: 26px;
      height: 26px;
      border-radius: var(--radius-sm);
      background: var(--blue-100);
      color: var(--blue-700);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .72rem;
      flex-shrink: 0;
    }

    .category-picker-trigger input {
      border: none !important;
      background: transparent !important;
      padding: .68rem 0 !important;
      flex: 1;
      min-width: 0;
      box-shadow: none !important;
      cursor: pointer;
    }

    .category-picker-trigger .chevron {
      font-size: .7rem;
      color: var(--gray-400);
      flex-shrink: 0;
      transition: transform .2s;
    }

    .category-picker-trigger.active .chevron {
      transform: rotate(180deg);
    }

    .category-dropdown {
      display: none;
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      right: 0;
      z-index: 30;
      background: var(--white);
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      box-shadow: var(--shadow-md);
      padding: .5rem;
      max-height: 230px;
      overflow-y: auto;
    }

    .category-dropdown.open {
      display: block;
    }

    .category-list-label {
      font-size: .68rem;
      font-weight: 700;
      color: var(--gray-400);
      text-transform: uppercase;
      letter-spacing: .05em;
      padding: .4rem .6rem .3rem;
    }

    .category-item {
      display: flex;
      align-items: center;
      gap: .55rem;
      padding: .55rem .65rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      font-size: .85rem;
      color: var(--gray-700);
      transition: background .15s, color .15s;
    }

    .category-item i {
      color: var(--blue-400);
      font-size: .7rem;
      width: 14px;
      flex-shrink: 0;
    }

    .category-item:hover,
    .category-item.selected {
      background: var(--blue-50);
      color: var(--blue-700);
    }

    .category-empty {
      padding: .7rem .65rem;
      font-size: .8rem;
      color: var(--gray-400);
      text-align: center;
    }

    .category-manage-link {
      display: flex;
      align-items: center;
      gap: .5rem;
      padding: .6rem .65rem;
      margin-top: .2rem;
      border-top: 1px dashed var(--gray-200);
      font-size: .8rem;
      color: var(--blue-600);
      font-weight: 700;
      text-decoration: none;
    }

    .category-manage-link:hover {
      text-decoration: underline;
    }

    .category-manage-link i {
      font-size: .75rem;
    }

    /* ===== Status Picker (Draft / Publish) ===== */
    .status-picker {
      position: relative;
    }

    .status-trigger {
      display: flex;
      align-items: center;
      gap: .6rem;
      width: 100%;
      padding: .62rem .9rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      background: var(--gray-50);
      cursor: pointer;
      font-family: inherit;
      font-size: .875rem;
      color: var(--gray-700);
      box-sizing: border-box;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }

    .status-trigger:hover,
    .status-trigger.active {
      border-color: var(--blue-400);
      background: var(--white);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    .status-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .status-dot.active {
      background: #16a34a;
      box-shadow: 0 0 0 3px #dcfce7;
    }

    .status-dot.inactive {
      background: var(--gray-400);
      box-shadow: 0 0 0 3px var(--gray-100);
    }

    .status-dropdown {
      display: none;
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      right: 0;
      z-index: 30;
      background: var(--white);
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      box-shadow: var(--shadow-md);
      padding: .4rem;
    }

    .status-dropdown.open {
      display: block;
    }

    .status-option {
      display: flex;
      align-items: center;
      gap: .6rem;
      padding: .6rem .7rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      font-size: .85rem;
      color: var(--gray-700);
      transition: background .15s;
    }

    .status-option:hover {
      background: var(--blue-50);
    }

    .status-option.selected {
      background: var(--blue-50);
      color: var(--blue-700);
      font-weight: 700;
    }

    .status-option .check {
      margin-left: auto;
      color: var(--blue-600);
      font-size: .75rem;
      display: none;
    }

    .status-option.selected .check {
      display: inline-block;
    }

    /* ===== Rich Text Editor (Quill) ===== */
    .editor-wrap {
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      background: var(--gray-50);
      overflow: hidden;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }

    .editor-wrap:focus-within {
      border-color: var(--blue-400);
      background: var(--white);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    .editor-wrap.input-error {
      border-color: #fca5a5;
      background: #fef2f2;
    }

    /* Toolbar Quill mengikuti token warna admin panel */
    .ql-toolbar.ql-snow {
      border: none;
      border-bottom: 1.5px solid var(--gray-200);
      background: var(--gray-100);
      padding: .6rem .7rem;
      font-family: inherit;
    }

    .ql-container.ql-snow {
      border: none;
      font-family: inherit;
      font-size: .875rem;
      background: transparent;
    }

    .ql-editor {
      min-height: 320px;
      line-height: 1.7;
      color: var(--gray-900);
    }

    .ql-editor.ql-blank::before {
      color: var(--gray-400);
      font-style: normal;
      font-size: .875rem;
    }

    .ql-snow .ql-picker {
      font-family: inherit;
    }

    .ql-snow .ql-stroke {
      stroke: var(--gray-600);
    }

    .ql-snow .ql-fill {
      fill: var(--gray-600);
    }

    .ql-snow.ql-toolbar button:hover .ql-stroke,
    .ql-snow.ql-toolbar button.ql-active .ql-stroke {
      stroke: var(--blue-600);
    }

    .ql-snow.ql-toolbar button:hover .ql-fill,
    .ql-snow.ql-toolbar button.ql-active .ql-fill {
      fill: var(--blue-600);
    }

    .ql-snow.ql-toolbar button:hover,
    .ql-snow.ql-toolbar button.ql-active {
      color: var(--blue-600);
    }

    /* ═══════════════ RESPONSIVE ═══════════════ */

    @media(max-width:768px) {
      .form-card {
        padding: 1.4rem;
        border-radius: var(--radius-md);
      }

      .form-grid {
        gap: 1.1rem 1.25rem;
      }
    }

    @media(max-width:640px) {
      .form-card {
        padding: 1.1rem;
        max-width: 100%;
      }

      .form-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
      }

      .form-group.full {
        grid-column: auto;
      }

      .section-label {
        font-size: .74rem;
        margin-top: .3rem;
      }

      input[type=text],
      select,
      textarea,
      .status-trigger,
      .category-picker-trigger {
        font-size: 16px; /* cegah auto-zoom Safari/Chrome iOS saat fokus input */
      }

      .category-dropdown,
      .status-dropdown {
        left: 0;
        right: 0;
        max-height: 200px;
      }

      .img-preview {
        width: 80px;
        height: 80px;
      }

      /* Toolbar Quill: scroll horizontal alih-alih wrap berantakan */
      .ql-toolbar.ql-snow {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        white-space: nowrap;
      }

      .ql-toolbar.ql-snow .ql-formats {
        flex-shrink: 0;
        margin-right: .5rem !important;
      }

      .ql-editor {
        min-height: 240px;
        font-size: 16px;
      }

      .form-actions {
        flex-direction: column-reverse;
        gap: .6rem;
        margin-top: 1.4rem;
        padding-top: 1.2rem;
      }

      .form-actions .btn {
        width: 100%;
      }

      .back-link {
        margin-bottom: .85rem;
        font-size: .82rem;
      }
    }

    @media(max-width:400px) {
      .form-card {
        padding: .85rem;
      }

      .category-preview {
        width: 24px;
        height: 24px;
        font-size: .68rem;
      }

      .section-label i {
        width: 22px;
        height: 22px;
      }

      .ql-editor {
        min-height: 200px;
      }
    }
  </style>
@endpush

@section('content')
  <a href="{{ route('admin.blogs.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Blog
  </a>

  <div class="form-card">
    <form method="POST" action="{{ route('admin.blogs.update', $blog) }}" enctype="multipart/form-data" id="blogForm">
      @csrf @method('PUT')
      <div class="form-grid">

        <div class="section-label"><i class="fas fa-info-circle"></i> Informasi Dasar</div>

        <div class="form-group full">
          <label>Judul Artikel <span class="req">*</span></label>
          <input type="text" name="title" value="{{ old('title', $blog->title) }}"
            class="{{ $errors->has('title') ? 'input-error' : '' }}">
          @error('title')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div class="form-group">
          <label>Slug (URL) <span class="req">*</span></label>
          <input type="text" name="slug" value="{{ old('slug', $blog->slug) }}"
            class="{{ $errors->has('slug') ? 'input-error' : '' }}">
          @error('slug')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        {{-- ═══ Kategori (dropdown, pilih dari tabel blog_categories) ═══ --}}
        <div class="form-group">
          <label>Kategori</label>
          <div class="category-picker" id="categoryPicker">
            <div class="category-picker-trigger {{ $errors->has('category_id') ? 'input-error' : '' }}" id="categoryTrigger">
              <span class="category-preview"><i class="fas fa-tag"></i></span>
              <input type="text" id="categoryDisplay" readonly autocomplete="off"
                value="{{ old('category_id') ? optional($categories->firstWhere('id', (int) old('category_id')))->name : optional($blog->blogCategory)->name }}"
                placeholder="Pilih kategori...">
              <i class="fas fa-chevron-down chevron"></i>
            </div>
            <input type="hidden" name="category_id" id="categoryInput"
              value="{{ old('category_id', $blog->category_id) }}">
            <div class="category-dropdown" id="categoryDropdown">
              <div class="category-list-label">Kategori Tersedia</div>
              <div id="categoryList">
                @forelse($categories as $cat)
                  <div class="category-item" data-id="{{ $cat->id }}" data-name="{{ $cat->name }}">
                    <i class="fas fa-tag"></i> <span>{{ $cat->name }}</span>
                  </div>
                @empty
                  <div class="category-empty">Belum ada kategori.</div>
                @endforelse
              </div>
              <a href="{{ route('admin.blog-categories.index') }}" class="category-manage-link">
                <i class="fas fa-plus-circle"></i> Kelola / tambah kategori baru
              </a>
            </div>
          </div>
          @error('category_id')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        {{-- ═══ Status (dropdown custom, konsisten dengan Layanan) ═══ --}}
        <div class="form-group">
          <label>Status</label>
          <div class="status-picker" id="statusPicker">
            <button type="button" class="status-trigger" id="statusTrigger">
              <span class="status-dot {{ $blog->is_published ? 'active' : 'inactive' }}" id="statusDot"></span>
              <span id="statusLabel">{{ $blog->is_published ? 'Publish' : 'Draft' }}</span>
              <i class="fas fa-chevron-down" style="margin-left:auto;font-size:.7rem;color:var(--gray-400);"></i>
            </button>
            <input type="hidden" name="is_published" id="statusInput"
              value="{{ old('is_published', $blog->is_published ? '1' : '0') }}">
            <div class="status-dropdown" id="statusDropdown">
              <div class="status-option" data-value="0">
                <span class="status-dot inactive"></span>
                <span>Draft</span>
                <i class="fas fa-check check"></i>
              </div>
              <div class="status-option" data-value="1">
                <span class="status-dot active"></span>
                <span>Publish</span>
                <i class="fas fa-check check"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group full">
          <label>Excerpt (Ringkasan) <span class="req">*</span></label>
          <textarea name="excerpt" rows="2"
            class="{{ $errors->has('excerpt') ? 'input-error' : '' }}">{{ old('excerpt', $blog->excerpt) }}</textarea>
          @error('excerpt')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        {{-- ═══ Konten Artikel (Rich Text Editor) ═══ --}}
        <div class="form-group full">
          <label>Konten Artikel <span class="req">*</span></label>
          <div class="editor-wrap {{ $errors->has('content') ? 'input-error' : '' }}" id="editorWrap">
            <div id="editorToolbar"></div>
            <div id="editorContainer"></div>
          </div>
          {{-- Textarea asli tetap dikirim ke server, disembunyikan & disinkronkan oleh JS --}}
          <textarea name="content" id="contentArea"
            style="display:none">{{ old('content', $blog->content) }}</textarea>
          <span class="form-hint">Gunakan toolbar untuk mengatur heading, font, warna, list, link, dan gambar</span>
          @error('content')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <hr class="section-sep">
        <div class="section-label"><i class="fas fa-image"></i> Gambar Artikel</div>

        <div class="form-group full">

          @if($blog->image)
            <div class="img-preview-wrap show" id="existingImageWrap">
              <div class="img-preview-item">
                <img src="{{ $blog->image_url }}" class="img-preview" alt="Gambar saat ini">
                <button type="button" class="img-remove-btn" id="existingImageRemoveBtn" title="Hapus gambar ini">
                  <i class="fas fa-times"></i>
                </button>
              </div>
              <span class="form-hint">Gambar saat ini. Klik × untuk menghapus, atau unggah gambar baru di bawah untuk
                menggantinya.</span>
            </div>
            <input type="hidden" name="remove_image" id="removeImageInput" value="0">
          @endif

          <div class="img-preview-wrap" id="newImagePreviewWrap">
            <div class="img-preview-item">
              <img src="" class="img-preview" id="newImagePreviewImg" alt="preview">
              <button type="button" class="img-remove-btn" id="newImageRemoveBtn" title="Batalkan gambar baru">
                <i class="fas fa-times"></i>
              </button>
            </div>
            <span class="form-hint">Gambar baru yang akan diunggah</span>
          </div>

          <div class="file-input-wrap">
            <input type="file" name="image" id="imageInput" accept="image/jpg,image/jpeg,image/png,image/webp">
          </div>
          <span class="form-hint">JPG, PNG, WebP &middot; maks 2MB</span>
          @error('image')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui Artikel</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>

  <script>
    // ═══ Category Picker (dropdown pilih dari blog_categories) ═══
    (function () {
      const wrap = document.getElementById('categoryPicker');
      const trigger = document.getElementById('categoryTrigger');
      const display = document.getElementById('categoryDisplay');
      const hiddenInput = document.getElementById('categoryInput');
      const dropdown = document.getElementById('categoryDropdown');
      const items = Array.from(document.querySelectorAll('#categoryList .category-item'));

      function markSelected() {
        items.forEach(item => {
          item.classList.toggle('selected', item.dataset.id === hiddenInput.value);
        });
      }

      function openDropdown() {
        dropdown.classList.add('open');
        trigger.classList.add('active');
        markSelected();
      }

      function closeDropdown() {
        dropdown.classList.remove('open');
        trigger.classList.remove('active');
      }

      trigger.addEventListener('click', () => {
        dropdown.classList.contains('open') ? closeDropdown() : openDropdown();
      });

      items.forEach(item => {
        item.addEventListener('click', () => {
          display.value = item.dataset.name;
          hiddenInput.value = item.dataset.id;
          closeDropdown();
        });
      });

      document.addEventListener('click', (e) => {
        if (!wrap.contains(e.target)) closeDropdown();
      });
    })();
  </script>

  <script>
    // ═══ Status Picker (Draft / Publish) ═══
    (function () {
      const picker = document.getElementById('statusPicker');
      const trigger = document.getElementById('statusTrigger');
      const dropdown = document.getElementById('statusDropdown');
      const input = document.getElementById('statusInput');
      const dot = document.getElementById('statusDot');
      const label = document.getElementById('statusLabel');
      const options = dropdown.querySelectorAll('.status-option');

      function applySelection(value) {
        input.value = value;
        options.forEach(opt => opt.classList.toggle('selected', opt.dataset.value === String(value)));
        if (String(value) === '1') {
          dot.className = 'status-dot active';
          label.textContent = 'Publish';
        } else {
          dot.className = 'status-dot inactive';
          label.textContent = 'Draft';
        }
      }

      function openDropdown() {
        dropdown.classList.add('open');
        trigger.classList.add('active');
      }

      function closeDropdown() {
        dropdown.classList.remove('open');
        trigger.classList.remove('active');
      }

      options.forEach(opt => {
        opt.addEventListener('click', () => {
          applySelection(opt.dataset.value);
          closeDropdown();
        });
      });

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.contains('open') ? closeDropdown() : openDropdown();
      });

      document.addEventListener('click', (e) => {
        if (!picker.contains(e.target)) closeDropdown();
      });

      applySelection(input.value);
    })();
  </script>

  <script>
    // ═══ Hapus gambar yang sudah ada (tanpa upload baru) ═══
    (function () {
      const existingWrap = document.getElementById('existingImageWrap');
      const removeExistingBtn = document.getElementById('existingImageRemoveBtn');
      const removeImageInput = document.getElementById('removeImageInput');

      if (removeExistingBtn) {
        removeExistingBtn.addEventListener('click', function () {
          existingWrap.classList.remove('show');
          existingWrap.style.display = 'none';
          removeImageInput.value = '1';
        });
      }

      // ═══ Preview + hapus gambar baru sebelum disimpan ═══
      const fileInput = document.getElementById('imageInput');
      const previewWrap = document.getElementById('newImagePreviewWrap');
      const previewImg = document.getElementById('newImagePreviewImg');
      const removeBtn = document.getElementById('newImageRemoveBtn');

      fileInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) {
          previewWrap.classList.remove('show');
          previewImg.src = '';
          return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
          previewImg.src = e.target.result;
          previewWrap.classList.add('show');
        };
        reader.readAsDataURL(file);
      });

      removeBtn.addEventListener('click', function () {
        fileInput.value = '';
        previewImg.src = '';
        previewWrap.classList.remove('show');
      });
    })();
  </script>

  <script>
    // ═══ Rich Text Editor (Quill) untuk konten artikel ═══
    (function () {
      const toolbarOptions = [
        [{ header: [2, 3, 4, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ color: [] }, { background: [] }],
        [{ align: [] }],
        [{ list: 'ordered' }, { list: 'bullet' }],
        ['blockquote', 'link', 'image'],
        ['clean']
      ];

      // Upload gambar ke server (bukan base64) saat tombol image di toolbar diklik
      function imageHandler() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/jpeg,image/jpg,image/png,image/webp');
        input.click();

        input.onchange = () => {
          const file = input.files[0];
          if (!file) return;

          const range = quill.getSelection(true);
          quill.insertText(range.index, 'Mengunggah gambar...', { italic: true });

          const formData = new FormData();
          formData.append('image', file);
          formData.append('_token', document.querySelector('input[name="_token"]').value);

          fetch('{{ route("admin.blogs.upload-content-image") }}', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
          })
            .then(res => res.json())
            .then(data => {
              quill.deleteText(range.index, 'Mengunggah gambar...'.length);
              if (data.url) {
                quill.insertEmbed(range.index, 'image', data.url);
                quill.setSelection(range.index + 1);
              } else {
                alert('Gagal mengunggah gambar.');
              }
            })
            .catch(() => {
              quill.deleteText(range.index, 'Mengunggah gambar...'.length);
              alert('Gagal mengunggah gambar. Periksa koneksi Anda.');
            });
        };
      }

      const quill = new Quill('#editorContainer', {
        theme: 'snow',
        placeholder: 'Tulis isi artikel di sini...',
        modules: {
          toolbar: {
            container: toolbarOptions,
            handlers: {
              image: imageHandler
            }
          }
        }
      });

      // Muat konten artikel yang sudah ada (atau old input saat validasi gagal)
      const hiddenTextarea = document.getElementById('contentArea');
      if (hiddenTextarea.value.trim()) {
        quill.root.innerHTML = hiddenTextarea.value;
      }

      // Sinkronkan isi editor ke textarea asli setiap kali berubah
      quill.on('text-change', function () {
        hiddenTextarea.value = quill.root.innerHTML;
      });

      // Jaga-jaga: pastikan textarea terisi tepat sebelum form dikirim
      document.getElementById('blogForm').addEventListener('submit', function () {
        hiddenTextarea.value = quill.root.innerHTML;
      });
    })();
  </script>
@endpush