<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="/public/css/admin-panel.css?id=1">
<title>Admin - Banner Management</title>
<style>
  .stat-chip {
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }

  .stat-chip.is-active {
    background: #ef7b00;
    color: #fff;
    border-color: #ef7b00;
  }

  .banner-action {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .btn-danger {
    background: #c0392b;
    color: #fff;
    border: 0;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
  }

  .flash-status {
    margin-top: 8px;
    margin-bottom: 12px;
    padding: 10px 12px;
    border: 1px solid #dbead2;
    background: #eff9ea;
    color: #2f5d1a;
    border-radius: 8px;
    font-size: 13px;
  }

  .flash-error {
    margin: 8px 0 12px;
    padding: 10px 12px;
    border: 1px solid #f1c6c6;
    background: #fff0f0;
    color: #8a2332;
    border-radius: 8px;
    font-size: 13px;
  }

  .flash-error ul {
    margin: 0;
    padding-left: 20px;
  }

  .banner-grid {
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
    max-height: min(72vh, 780px);
    gap: 16px;
  }

  .banner-card {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-width: 0;
    padding: 14px;
  }

  .banner-image-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 9px;
  }

  .banner-image-wrap img {
    height: 168px;
    object-fit: cover;
    transition: transform 0.2s ease;
  }

  .banner-image-wrap:hover img {
    transform: scale(1.02);
  }

  .icon-button {
    display: inline-flex;
    flex: 0 0 38px;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    padding: 0;
    border: 0;
    border-radius: 10px;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: filter 0.2s ease, transform 0.2s ease;
  }

  .icon-button:hover {
    filter: brightness(0.94);
    transform: translateY(-1px);
  }

  .icon-button:focus-visible {
    outline: 3px solid rgba(15, 108, 191, 0.3);
    outline-offset: 2px;
  }

  .icon-button-primary {
    background: var(--primary);
  }

  .icon-button-neutral {
    border: 1px solid var(--panel-border);
    background: #fff;
    color: var(--text);
  }

  .icon-button-success {
    background: #1f8f59;
  }

  .icon-button-warning {
    background: var(--warning);
  }

  .icon-button-danger {
    background: #c0392b;
  }

  .banner-image-wrap .banner-image-full {
    position: absolute;
    right: 10px;
    bottom: 10px;
    border-color: rgba(255, 255, 255, 0.35);
    background: rgba(29, 42, 58, 0.88);
    color: #fff;
  }

  .banner-card .card-meta {
    margin: 0;
  }

  .banner-order {
    margin: 0;
  }

  .banner-order-controls {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .banner-order-controls .input-field {
    flex: 1;
    min-width: 0;
    max-width: none;
    text-align: center;
    font-weight: 600;
  }

  .banner-update {
    margin: 0;
    padding-top: 12px;
    border-top: 1px solid var(--panel-border);
  }

  .banner-update .form-row {
    margin-bottom: 10px;
  }

  .banner-file-picker {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .banner-file-input {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
  }

  .banner-file-input:focus-visible + .icon-button {
    outline: 3px solid rgba(15, 108, 191, 0.3);
    outline-offset: 2px;
  }

  .banner-file-name {
    min-width: 0;
    overflow: hidden;
    color: var(--muted);
    font-size: 12px;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .banner-action {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--panel-border);
  }

  .banner-action form {
    margin: 0;
  }

  .banner-image-dialog {
    max-width: 95vw;
    max-height: 95vh;
    padding: 44px 12px 12px;
    border: 0;
    border-radius: 12px;
    background: #fff;
  }

  .banner-image-dialog::backdrop {
    background: rgba(15, 23, 42, 0.8);
  }

  .banner-image-dialog img {
    display: block;
    max-width: min(90vw, 1400px);
    max-height: 85vh;
    object-fit: contain;
  }

  .banner-image-dialog-close {
    position: absolute;
    top: 8px;
    right: 8px;
  }

  @media (max-width: 640px) {
    .banner-grid {
      grid-template-columns: 1fr;
      max-height: none;
    }
  }
</style>
</head>
<body>
@include('admin.adminHeader')

<div class="admin-page">
  <h1 class="page-title">Banner Management</h1>
  <p class="page-subtitle">Review banners, set their display order (lower numbers appear first), and enable or disable homepage visibility.</p>

  @if (session('status'))
  <div class="flash-status">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
  <div class="flash-error" role="alert">
    <ul>
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <div class="stats">
    <a class="stat-chip {{$selectedFilter === 'all' ? 'is-active' : ''}}" href="{{ url('/admin') }}?filter=all"><strong>Total:</strong>&nbsp;{{$totalCount}}</a>
    <a class="stat-chip {{$selectedFilter === 'active' ? 'is-active' : ''}}" href="{{ url('/admin') }}?filter=active"><strong>Active:</strong>&nbsp;{{$activeCount}}</a>
    <a class="stat-chip {{$selectedFilter === 'disabled' ? 'is-active' : ''}}" href="{{ url('/admin') }}?filter=disabled"><strong>Disabled:</strong>&nbsp;{{$disabledCount}}</a>
  </div>

  <div class="layout-grid">
    <section class="panel">
      <div class="panel-head">
        <h2>{{ ucfirst($selectedFilter) }} Banners</h2>
      </div>
      <div class="panel-body">
        <div class="admin-grid banner-grid">
          @foreach ($banners as $banner)
          <article class="admin-card banner-card">
            <div class="banner-image-wrap">
              <img src="{{$banner->BannerUrl}}" alt="{{$banner->ImageAltText}}">
              <button class="banner-image-full icon-button" type="button" data-image-url="{{$banner->BannerUrl}}" data-image-alt="{{$banner->ImageAltText}}" aria-label="Preview full banner image" title="Preview full image">
                <i class="fa fa-expand" aria-hidden="true"></i>
              </button>
            </div>
            <div class="card-meta">
              <div>
                <strong>Status:</strong>
                @if ($banner->displayBanner==1)
                <span class="status_badge status_active">Active</span>
                @else
                <span class="status_badge status_disabled">Disabled</span>
                @endif
              </div>
            </div>
            <form class="banner-order" method="POST" action="{{url('update-banner-order')}}">
              @csrf
              <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
              <label class="form-label" for="display-order-{{$banner->bannerId}}">Display order</label>
              <div class="banner-order-controls">
                <input class="input-field" type="number" id="display-order-{{$banner->bannerId}}" name="displayOrder" min="1" value="{{$banner->displayOrder}}" required>
                <button class="icon-button icon-button-primary" type="submit" aria-label="Save display order" title="Save display order">
                  <i class="fa fa-floppy-o" aria-hidden="true"></i>
                </button>
              </div>
            </form>
            <form class="banner-update" method="POST" action="{{url('update-banner')}}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
              <div class="form-row">
                <label class="form-label" for="replace-banner-image-{{$banner->bannerId}}">Replace image</label>
                <div class="banner-file-picker">
                  <input class="banner-file-input" type="file" name="uploadfile" id="replace-banner-image-{{$banner->bannerId}}" data-file-name-target="replace-banner-image-name-{{$banner->bannerId}}" accept="image/jpeg,image/png,image/webp" required>
                  <label class="icon-button icon-button-neutral" for="replace-banner-image-{{$banner->bannerId}}" aria-label="Choose replacement image" title="Choose replacement image">
                    <i class="fa fa-picture-o" aria-hidden="true"></i>
                  </label>
                  <span class="banner-file-name" id="replace-banner-image-name-{{$banner->bannerId}}">No file selected</span>
                </div>
              </div>
              <div class="form-row">
                <label class="form-label" for="replace-banner-alt-{{$banner->bannerId}}">Alt text</label>
                <input class="input-field" type="text" name="altText" id="replace-banner-alt-{{$banner->bannerId}}" value="{{$banner->ImageAltText}}" maxlength="100" required>
              </div>
              <button class="icon-button icon-button-primary" type="submit" aria-label="Update banner image and alt text" title="Update banner">
                <i class="fa fa-upload" aria-hidden="true"></i>
              </button>
            </form>
            <div class="banner-action">
              @if ($banner->displayBanner==1)
              <form method="POST" action="{{url('disable-banner')}}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
                <input type="hidden" name="displayBanner" value="0">
                <button class="icon-button icon-button-warning" type="submit" aria-label="Disable banner" title="Disable banner">
                  <i class="fa fa-toggle-off" aria-hidden="true"></i>
                </button>
              </form>
              @else
              <form method="POST" action="{{url('enable-banner')}}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
                <input type="hidden" name="displayBanner" value="1">
                <button class="icon-button icon-button-success" type="submit" aria-label="Enable banner" title="Enable banner">
                  <i class="fa fa-toggle-on" aria-hidden="true"></i>
                </button>
              </form>
              @endif
              <form method="POST" action="{{url('delete-banner-permanent')}}" enctype="multipart/form-data" onsubmit="return confirm('Delete this banner permanently? This will remove DB record and banner file.');">
                @csrf
                <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
                <button class="icon-button icon-button-danger" type="submit" aria-label="Delete banner permanently" title="Delete banner permanently">
                  <i class="fa fa-trash" aria-hidden="true"></i>
                </button>
              </form>
            </div>
          </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="panel">
      <div class="panel-head">
        <h2>Add New Banner</h2>
      </div>
      <div class="panel-body">
        <form method="POST" action="{{url('upload-banner')}}" enctype="multipart/form-data">
          @csrf
          <div class="form-row">
            <label class="form-label" for="uploadfile">Choose Image</label>
            <div class="banner-file-picker">
              <input class="banner-file-input" type="file" name="uploadfile" id="uploadfile" data-file-name-target="upload-image-name" accept="image/*" required>
              <label class="icon-button icon-button-neutral" for="uploadfile" aria-label="Choose banner image" title="Choose banner image">
                <i class="fa fa-picture-o" aria-hidden="true"></i>
              </label>
              <span class="banner-file-name" id="upload-image-name">No file selected</span>
            </div>
          </div>
          <div class="form-row">
            <label class="form-label" for="altText">Alt Text</label>
            <input class="input-field" type="text" name="altText" id="altText" placeholder="Describe banner image">
          </div>
          <button class="icon-button icon-button-primary" type="submit" name="upload" aria-label="Upload banner" title="Upload banner">
            <i class="fa fa-upload" aria-hidden="true"></i>
          </button>
          <p class="muted">Tip: use meaningful alt text for accessibility and SEO.</p>
        </form>
      </div>
    </section>
  </div>
</div>
<dialog class="banner-image-dialog" id="banner-image-dialog" aria-label="Banner image preview">
  <button class="icon-button icon-button-danger banner-image-dialog-close" type="button" aria-label="Close image preview" title="Close preview">
    <i class="fa fa-times" aria-hidden="true"></i>
  </button>
  <img id="banner-image-dialog-preview" src="" alt="">
</dialog>
<script>
  const bannerImageDialog = document.getElementById('banner-image-dialog');
  const bannerImageDialogPreview = document.getElementById('banner-image-dialog-preview');
  const bannerImageDialogClose = bannerImageDialog.querySelector('.banner-image-dialog-close');

  document.querySelectorAll('.banner-file-input').forEach((input) => {
    const fileName = document.getElementById(input.dataset.fileNameTarget);

    input.addEventListener('change', () => {
      fileName.textContent = input.files.length > 0 ? input.files[0].name : 'No file selected';
    });
  });

  document.querySelectorAll('.banner-image-full').forEach((button) => {
    button.addEventListener('click', () => {
      bannerImageDialogPreview.src = button.dataset.imageUrl;
      bannerImageDialogPreview.alt = button.dataset.imageAlt || '';
      bannerImageDialog.showModal();
    });
  });

  bannerImageDialogClose.addEventListener('click', () => bannerImageDialog.close());
  bannerImageDialog.addEventListener('click', (event) => {
    if (event.target === bannerImageDialog) {
      bannerImageDialog.close();
    }
  });
  bannerImageDialog.addEventListener('close', () => bannerImageDialogPreview.removeAttribute('src'));
</script>
@include('admin.adminFooter')
</body>
</html>
