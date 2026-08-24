@extends('admin.layouts.app')
@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')

@push('styles')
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

    /* Saat dropdown icon/kategori terbuka, angkat form-group-nya di atas
           field-field lain agar tidak tertimpa (perbaikan stacking context). */
    .form-group:has(.icon-picker-dropdown.open),
    .form-group:has(.category-dropdown.open) {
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
    input[type=number],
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

    /* ===== Image Preview ===== */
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

    /* ===== Icon Picker ===== */
    .icon-picker {
      position: relative;
    }

    .icon-picker-trigger {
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

    .icon-picker-trigger:hover,
    .icon-picker-trigger.active {
      border-color: var(--blue-400);
      background: var(--white);
      box-shadow: 0 0 0 4px var(--blue-50);
    }

    .icon-preview {
      width: 30px;
      height: 30px;
      border-radius: var(--radius-sm);
      background: var(--blue-100);
      color: var(--blue-700);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .85rem;
      flex-shrink: 0;
    }

    .icon-preview-text {
      font-family: 'Space Mono', monospace;
      font-size: .78rem;
      color: var(--gray-600);
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .icon-picker-dropdown {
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
      padding: .75rem;
    }

    .icon-picker-dropdown.open {
      display: block;
    }

    .icon-search {
      width: 100%;
      padding: .55rem .8rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      font-size: .82rem;
      font-family: inherit;
      margin-bottom: .65rem;
      outline: none;
      box-sizing: border-box;
    }

    .icon-search:focus {
      border-color: var(--blue-400);
    }

    .icon-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: .4rem;
      max-height: 220px;
      overflow-y: auto;
      overflow-x: hidden;
      padding-right: .15rem;
    }

    .icon-grid-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: .3rem;
      height: 62px;
      padding: .5rem .25rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      border: 1.5px solid transparent;
      transition: background .15s, border-color .15s;
    }

    .icon-grid-item:hover {
      background: var(--blue-50);
      border-color: var(--blue-400);
    }

    .icon-grid-item.selected {
      background: var(--blue-100);
      border-color: var(--blue-600);
    }

    .icon-grid-item i {
      font-size: 1rem;
      color: var(--blue-700);
    }

    .icon-grid-item span {
      font-size: .58rem;
      color: var(--gray-500);
      text-align: center;
      line-height: 1.15;
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .icon-grid-empty {
      grid-column: 1/-1;
      text-align: center;
      padding: 1.2rem 0;
      color: var(--gray-400);
      font-size: .8rem;
    }

    /* ═══════════════ RESPONSIVE ═══════════════ */

    /* Tablet */
    @media(max-width:768px) {
      .form-card {
        padding: 1.4rem;
        border-radius: var(--radius-md);
      }

      .form-grid {
        gap: 1.1rem 1.25rem;
      }
    }

    /* Mobile (HP besar / tablet portrait kecil) */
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
      input[type=number],
      select,
      textarea,
      .icon-picker-trigger,
      .category-picker-trigger {
        font-size: 16px;
        /* cegah auto-zoom Safari/Chrome iOS saat fokus input */
      }

      .icon-grid {
        grid-template-columns: repeat(4, 1fr);
        max-height: 200px;
      }

      .icon-picker-dropdown,
      .category-dropdown {
        left: 0;
        right: 0;
        max-height: 200px;
      }

      .img-preview {
        width: 80px;
        height: 80px;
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

    /* Mobile kecil */
    @media(max-width:400px) {
      .form-card {
        padding: .85rem;
      }

      .icon-grid {
        grid-template-columns: repeat(3, 1fr);
      }

      .category-preview,
      .icon-preview {
        width: 24px;
        height: 24px;
        font-size: .68rem;
      }

      .section-label i {
        width: 22px;
        height: 22px;
      }
    }

    /* ===== Price Repeater ===== */
    .price-repeater {
      grid-column: 1/-1;
    }

    .price-rows {
      display: flex;
      flex-direction: column;
      gap: .65rem;
      margin-bottom: .65rem;
    }

    .price-row {
      display: grid;
      grid-template-columns: 2fr 2fr 2fr auto auto;
      gap: .6rem;
      align-items: center;
      padding: .75rem;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius-sm);
      background: var(--gray-50);
    }

    .price-row:hover {
      border-color: var(--blue-200);
      background: var(--blue-50);
    }

    .price-row-note {
      display: flex;
      align-items: center;
      gap: .35rem;
      font-size: .78rem;
      color: var(--gray-600);
      white-space: nowrap;
    }

    .price-row-note input[type=checkbox] {
      width: auto;
      padding: 0;
      border: none;
      background: transparent;
      box-shadow: none;
      cursor: pointer;
      accent-color: #059669;
    }

    .btn-remove-row {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      border-radius: var(--radius-sm);
      border: 1.5px solid #fca5a5;
      background: #fef2f2;
      color: #dc2626;
      font-size: .75rem;
      cursor: pointer;
      flex-shrink: 0;
      transition: background .15s, border-color .15s;
    }

    .btn-remove-row:hover {
      background: #fee2e2;
      border-color: #f87171;
    }

    .btn-add-price {
      width: fit-content;
    }

    /* ===== Price Repeater — Mobile (stacked card) ===== */
    @media(max-width:768px) {
      .price-rows {
        gap: 1rem;
        margin-bottom: 1rem;
      }

      .price-row {
        grid-template-columns: 1fr auto;
        grid-template-areas:
          "label label"
          "desc desc"
          "price price"
          "note remove";
        gap: .7rem;
        padding: 1rem;
        border-radius: var(--radius-lg, 12px);
        background: var(--gray-50);
        border: 1.5px solid var(--gray-200);
        margin-bottom: .1rem;
      }

      /* setiap input (nama paket, keterangan, harga) full-width & jadi baris sendiri */
      .price-row input[type=text] {
        grid-column: 1/-1;
        font-size: 16px; /* min 16px biar iOS Safari tidak auto-zoom saat fokus */
        padding: .8rem .9rem;
      }

      .price-row input[name$="[label]"] {
        grid-area: label;
      }

      .price-row input[name$="[desc]"] {
        grid-area: desc;
      }

      .price-row input[name$="[price]"],
      .price-row input[name$="[value]"] {
        grid-area: price;
      }

      /* checkbox "Catatan" & tombol hapus sejajar di baris bawah */
      .price-row-note {
        grid-area: note;
        font-size: .9rem;
        padding: .35rem 0;
      }

      .price-row-note input[type=checkbox] {
        width: 21px;
        height: 21px;
        flex-shrink: 0;
      }

      .btn-remove-row {
        grid-area: remove;
        justify-self: end;
        align-self: center;
        width: 40px;
        height: 40px;
        font-size: 1rem;
      }

      .btn-add-price {
        width: 100%;
      }
    }
  </style>
@endpush

@section('content')
  <a href="{{ route('admin.services.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Layanan
  </a>

  <div class="form-card">
    <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-grid">

        <div class="section-label"><i class="fas fa-info-circle"></i> Informasi Dasar</div>

        <div class="form-group full">
          <label>Nama Layanan <span class="req">*</span></label>
          <input type="text" name="name" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'input-error' : '' }}"
            id="nameInput" placeholder="mis: Sertifikasi ISO 9001">
          @error('name')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div class="form-group">
          <label>Slug (URL) <span class="req">*</span></label>
          <input type="text" name="slug" value="{{ old('slug') }}" class="{{ $errors->has('slug') ? 'input-error' : '' }}"
            id="slugInput">
          <span class="form-hint">Contoh: iso-9001, pendirian-pt</span>
          @error('slug')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div class="form-group">
          <label>Kategori <span class="req">*</span></label>
          <div class="category-picker" id="categoryPicker">
            <div class="category-picker-trigger {{ $errors->has('category_id') ? 'input-error' : '' }}"
              id="categoryTrigger">
              <span class="category-preview"><i class="fas fa-tag"></i></span>
              <input type="text" id="categoryDisplay" readonly autocomplete="off"
                value="{{ optional($categories->firstWhere('id', (int) old('category_id')))->name }}"
                placeholder="Pilih kategori...">
              <i class="fas fa-chevron-down chevron"></i>
            </div>
            <input type="hidden" name="category_id" id="categoryInput" value="{{ old('category_id') }}">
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
              <a href="{{ route('admin.categories.index') }}" class="category-manage-link">
                <i class="fas fa-plus-circle"></i> Kelola / tambah kategori baru
              </a>
            </div>
          </div>
          @error('category_id')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div class="form-group">
          <label>Icon</label>
          <div class="icon-picker" id="iconPicker">
            <button type="button" class="icon-picker-trigger" id="iconPickerTrigger">
              <span class="icon-preview"><i class="fas fa-certificate" id="iconPreviewTag"></i></span>
              <span class="icon-preview-text" id="iconPreviewText">fa-certificate</span>
              <i class="fas fa-chevron-down" style="margin-left:auto;font-size:.7rem;color:var(--gray-400);"></i>
            </button>
            <input type="hidden" name="icon" id="iconInput" value="{{ old('icon', 'fa-certificate') }}">

            <div class="icon-picker-dropdown" id="iconDropdown">
              <input type="text" class="icon-search" id="iconSearch"
                placeholder="Cari icon... (mis: building, dokumen, sertifikat)">
              <div class="icon-grid" id="iconGrid"></div>
            </div>
          </div>
          <span class="form-hint">Klik untuk memilih icon dari daftar</span>
        </div>

        <div class="form-group">
          <label>Status <span class="req">*</span></label>
          <select name="status">
            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
          </select>
        </div>

        <div class="form-group">
          <label>Urutan Tampil</label>
          <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
        </div>

        <div class="form-group full">
          <label>Deskripsi Singkat <span class="req">*</span></label>
          <textarea name="short_description" rows="2"
            class="{{ $errors->has('short_description') ? 'input-error' : '' }}">{{ old('short_description') }}</textarea>
          @error('short_description')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div class="form-group full">
          <label>Deskripsi Lengkap <span class="req">*</span></label>
          <textarea name="description" rows="5"
            class="{{ $errors->has('description') ? 'input-error' : '' }}">{{ old('description') }}</textarea>
          @error('description')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <hr class="section-sep">
        <div class="section-label"><i class="fas fa-image"></i> Media</div>

        <div class="form-group full">
          <label>Gambar Layanan</label>

          <div class="img-preview-wrap" id="newImagePreviewWrap">
            <div class="img-preview-item">
              <img src="" class="img-preview" id="newImagePreviewImg" alt="preview">
              <button type="button" class="img-remove-btn" id="newImageRemoveBtn" title="Hapus gambar">
                <i class="fas fa-times"></i>
              </button>
            </div>
            <span class="form-hint">Gambar yang akan diunggah</span>
          </div>

          <div class="file-input-wrap">
            <input type="file" name="featured_image" id="featuredImageInput"
              accept="image/jpg,image/jpeg,image/png,image/webp">
          </div>
          <span class="form-hint">JPG, PNG, WebP &middot; maks 2MB</span>
          @error('featured_image')
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <hr class="section-sep">
        <div class="section-label"><i class="fas fa-list-check"></i> Detail Layanan</div>

        <div class="form-group full">
          <label>Manfaat Layanan</label>
          <textarea name="benefits" rows="5" placeholder="Satu manfaat per baris">{{ old('benefits') }}</textarea>
          <span class="form-hint">Tulis satu manfaat per baris</span>
        </div>

        <div class="form-group full">
          <label>Tahapan / Proses</label>
          <textarea name="steps" rows="5" placeholder="Satu tahapan per baris">{{ old('steps') }}</textarea>
          <span class="form-hint">Tulis satu tahapan per baris</span>
        </div>

        <div class="form-group full">
          <label>Persyaratan</label>
          <textarea name="requirements" rows="4"
            placeholder="Satu persyaratan per baris">{{ old('requirements') }}</textarea>
          <span class="form-hint">Tulis satu persyaratan per baris</span>
        </div>

        <hr class="section-sep">
        <div class="section-label"><i class="fas fa-tags"></i> Paket Harga</div>

        <div class="form-group full price-repeater">
          <div class="price-rows" id="priceList">
            @if(old('prices'))
              @foreach(old('prices') as $i => $oldPrice)
                <div class="price-row">
                  <input type="text" name="prices[{{ $i }}][label]" value="{{ $oldPrice['label'] ?? '' }}"
                    placeholder="Nama paket *" class="{{ $errors->has('prices.' . $i . '.label') ? 'input-error' : '' }}">
                  <input type="text" name="prices[{{ $i }}][desc]" value="{{ $oldPrice['desc'] ?? '' }}"
                    placeholder="Keterangan (opsional)">
                  <input type="text" name="prices[{{ $i }}][price]" value="{{ $oldPrice['price'] ?? '' }}"
                    placeholder="Harga / teks *" class="{{ $errors->has('prices.' . $i . '.price') ? 'input-error' : '' }}">
                  <label class="price-row-note">
                    <input type="checkbox" name="prices[{{ $i }}][note]" value="1" {{ !empty($oldPrice['note']) ? 'checked' : '' }}> Catatan
                  </label>
                  <button type="button" class="btn-remove-row" title="Hapus baris"><i class="fas fa-times"></i></button>
                </div>
              @endforeach
            @endif
          </div>
          <button type="button" class="btn btn-outline btn-add-price" id="addPriceRowBtn">
            <i class="fas fa-plus"></i> Tambah Paket Harga
          </button>
          <span class="form-hint">Centang "Catatan" jika nilai ini bukan nominal harga (tampil hijau di frontend).</span>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Layanan</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
@endsection

@push('scripts')
  <script>
    document.getElementById('nameInput').addEventListener('input', function () {
      const slug = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').trim();
      document.getElementById('slugInput').value = slug;
    });
  </script>

  <script>
    // ═══ Category Picker (dropdown pilih dari tabel categories) ═══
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
    // Daftar icon relevan untuk layanan/jasa. Format: [class tanpa 'fa-', kata kunci pencarian]
    const ICON_LIST = [
      ['certificate', 'sertifikasi sertifikat'],
      ['award', 'penghargaan award'],
      ['building', 'gedung perusahaan pt'],
      ['building-columns', 'instansi pemerintah'],
      ['file-contract', 'kontrak legal'],
      ['file-signature', 'tanda tangan dokumen'],
      ['file-invoice', 'invoice tagihan'],
      ['file-lines', 'dokumen'],
      ['file-shield', 'proteksi keamanan dokumen'],
      ['clipboard-check', 'checklist audit'],
      ['clipboard-list', 'daftar checklist'],
      ['shield-halved', 'keamanan proteksi'],
      ['shield-check', 'verifikasi aman'],
      ['scale-balanced', 'hukum legal timbangan'],
      ['gavel', 'hukum palu putusan'],
      ['stamp', 'stempel legalisir'],
      ['landmark', 'instansi lembaga'],
      ['briefcase', 'bisnis kerja'],
      ['handshake', 'kerjasama kesepakatan'],
      ['users', 'tim kelompok'],
      ['user-tie', 'konsultan profesional'],
      ['chart-line', 'pertumbuhan analisis'],
      ['chart-pie', 'statistik data'],
      ['coins', 'keuangan uang'],
      ['money-bill-wave', 'pembayaran uang'],
      ['calculator', 'akuntansi hitung'],
      ['book', 'panduan buku'],
      ['graduation-cap', 'pelatihan edukasi'],
      ['chalkboard-user', 'pelatihan trainer'],
      ['laptop-code', 'IT pengembangan'],
      ['globe', 'internasional global'],
      ['industry', 'pabrik industri'],
      ['warehouse', 'gudang logistik'],
      ['truck', 'pengiriman logistik'],
      ['leaf', 'lingkungan hijau'],
      ['recycle', 'daur ulang'],
      ['heart-pulse', 'kesehatan k3'],
      ['hard-hat', 'k3 konstruksi'],
      ['helmet-safety', 'keselamatan kerja'],
      ['wrench', 'perbaikan teknis'],
      ['gears', 'sistem mekanisme'],
      ['id-card', 'identitas kartu'],
      ['passport', 'izin paspor'],
      ['map-location-dot', 'lokasi izin lokasi'],
      ['store', 'toko usaha'],
      ['seedling', 'usaha kecil pertanian'],
      ['circle-check', 'lolos verifikasi'],
      ['star', 'unggulan bintang'],
      ['bolt', 'cepat instan'],
      ['headset', 'layanan konsultasi'],
      ['comments', 'konsultasi diskusi'],
    ];

    (function () {
      const trigger = document.getElementById('iconPickerTrigger');
      const dropdown = document.getElementById('iconDropdown');
      const grid = document.getElementById('iconGrid');
      const search = document.getElementById('iconSearch');
      const iconInput = document.getElementById('iconInput');
      const previewTag = document.getElementById('iconPreviewTag');
      const previewText = document.getElementById('iconPreviewText');

      function currentIconName() {
        // ambil nama icon dari value input (buang prefix 'fa-')
        return (iconInput.value || 'certificate').replace(/^fa[srb]?\s*/, '').replace(/^fa-/, '');
      }

      function renderGrid(filter = '') {
        const selected = currentIconName();
        const filtered = ICON_LIST.filter(([name, keywords]) =>
          !filter || name.includes(filter) || keywords.includes(filter)
        );

        if (filtered.length === 0) {
          grid.innerHTML = '<div class="icon-grid-empty">Icon tidak ditemukan</div>';
          return;
        }

        grid.innerHTML = filtered.map(([name]) => `
              <div class="icon-grid-item ${name === selected ? 'selected' : ''}" data-icon="${name}">
                <i class="fas fa-${name}"></i>
                <span>${name}</span>
              </div>
            `).join('');

        grid.querySelectorAll('.icon-grid-item').forEach(item => {
          item.addEventListener('click', () => selectIcon(item.dataset.icon));
        });
      }

      function selectIcon(name) {
        const fullClass = 'fa-' + name;
        iconInput.value = fullClass;
        previewText.textContent = fullClass;
        previewTag.className = 'fas fa-' + name;
        closeDropdown();
      }

      function openDropdown() {
        dropdown.classList.add('open');
        trigger.classList.add('active');
        search.value = '';
        renderGrid();
        search.focus();
      }

      function closeDropdown() {
        dropdown.classList.remove('open');
        trigger.classList.remove('active');
      }

      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.contains('open') ? closeDropdown() : openDropdown();
      });

      search.addEventListener('input', () => renderGrid(search.value.trim().toLowerCase()));

      document.addEventListener('click', (e) => {
        if (!document.getElementById('iconPicker').contains(e.target)) closeDropdown();
      });

      // set preview awal sesuai value lama (old input / default)
      const initialName = currentIconName();
      previewTag.className = 'fas fa-' + initialName;
      previewText.textContent = 'fa-' + initialName;
    })();
  </script>

  <script>
    (function () {
      const fileInput = document.getElementById('featuredImageInput');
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
    (function () {
      const list = document.getElementById('priceList');
      const addBtn = document.getElementById('addPriceRowBtn');
      // Index counter — dimulai dari jumlah baris yang sudah di-render (old input)
      let priceIndex = list.querySelectorAll('.price-row').length;

      function makeRow(idx, data) {
        data = data || {};
        const row = document.createElement('div');
        row.className = 'price-row';
        row.innerHTML = `
              <input type="text" name="prices[${idx}][label]" value="${escHtml(data.label || '')}" placeholder="Nama paket *">
              <input type="text" name="prices[${idx}][desc]" value="${escHtml(data.desc || '')}" placeholder="Keterangan (opsional)">
              <input type="text" name="prices[${idx}][value]" value="${escHtml(data.value || '')}" placeholder="Harga / teks *">
              <label class="price-row-note">
                <input type="checkbox" name="prices[${idx}][note]" value="1" ${data.note ? 'checked' : ''}> Catatan
              </label>
              <button type="button" class="btn-remove-row" title="Hapus baris"><i class="fas fa-times"></i></button>
            `;
        row.querySelector('.btn-remove-row').addEventListener('click', () => row.remove());
        return row;
      }

      function escHtml(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }

      // Attach remove listener ke baris yang sudah ada (old input)
      list.querySelectorAll('.price-row').forEach(row => {
        row.querySelector('.btn-remove-row').addEventListener('click', () => row.remove());
      });

      addBtn.addEventListener('click', () => {
        list.appendChild(makeRow(priceIndex++));
      });
    })();
  </script>
@endpush