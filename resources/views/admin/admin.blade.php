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

  .banner-image-full {
    display: inline-block;
    margin-top: 8px;
    padding: 0;
    border: 0;
    background: transparent;
    color: var(--primary);
    font: inherit;
    text-decoration: underline;
    cursor: pointer;
  }

  .banner-order {
    margin-top: 10px;
  }

  .banner-order-controls {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .banner-order-controls .input-field {
    max-width: 90px;
  }

  .banner-update {
    margin-top: 12px;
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
        <div class="admin-grid">
          @foreach ($banners as $banner)
          <article class="admin-card">
            <img src="{{$banner->BannerUrl}}" alt="{{$banner->ImageAltText}}">
            <button class="banner-image-full" type="button" data-image-url="{{$banner->BannerUrl}}" data-image-alt="{{$banner->ImageAltText}}">View Full Image</button>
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
                <button class="btn btn-primary" type="submit">Save Order</button>
              </div>
            </form>
            <form class="banner-update" method="POST" action="{{url('update-banner')}}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
              <div class="form-row">
                <label class="form-label" for="replace-banner-image-{{$banner->bannerId}}">Replace image</label>
                <input class="input-field" type="file" name="uploadfile" id="replace-banner-image-{{$banner->bannerId}}" accept="image/jpeg,image/png,image/webp" required>
              </div>
              <div class="form-row">
                <label class="form-label" for="replace-banner-alt-{{$banner->bannerId}}">Alt text</label>
                <input class="input-field" type="text" name="altText" id="replace-banner-alt-{{$banner->bannerId}}" value="{{$banner->ImageAltText}}" maxlength="100" required>
              </div>
              <button class="btn btn-primary" type="submit">Update Banner</button>
            </form>
            <div class="banner-action">
              @if ($banner->displayBanner==1)
              <form method="POST" action="{{url('disable-banner')}}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
                <input type="hidden" name="displayBanner" value="0">
                <button class="btn btn-warning" type="submit">Disable Banner</button>
              </form>
              @else
              <form method="POST" action="{{url('enable-banner')}}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
                <input type="hidden" name="displayBanner" value="1">
                <button class="btn btn-success" type="submit">Enable Banner</button>
              </form>
              @endif
              <form method="POST" action="{{url('delete-banner-permanent')}}" enctype="multipart/form-data" onsubmit="return confirm('Delete this banner permanently? This will remove DB record and banner file.');">
                @csrf
                <input type="hidden" name="bannerId" value="{{$banner->bannerId}}">
                <button class="btn-danger" type="submit">Delete Permanently</button>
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
            <input class="input-field" type="file" name="uploadfile" id="uploadfile" accept="image/*" required>
          </div>
          <div class="form-row">
            <label class="form-label" for="altText">Alt Text</label>
            <input class="input-field" type="text" name="altText" id="altText" placeholder="Describe banner image">
          </div>
          <button class="btn btn-primary" type="submit" name="upload">Upload Banner</button>
          <p class="muted">Tip: use meaningful alt text for accessibility and SEO.</p>
        </form>
      </div>
    </section>
  </div>
</div>
<dialog class="banner-image-dialog" id="banner-image-dialog" aria-label="Banner image preview">
  <button class="btn btn-primary banner-image-dialog-close" type="button">Close</button>
  <img id="banner-image-dialog-preview" src="" alt="">
</dialog>
<script>
  const bannerImageDialog = document.getElementById('banner-image-dialog');
  const bannerImageDialogPreview = document.getElementById('banner-image-dialog-preview');
  const bannerImageDialogClose = bannerImageDialog.querySelector('.banner-image-dialog-close');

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
