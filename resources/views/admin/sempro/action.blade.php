@if (Route::currentRouteName() === 'admin.daftar.sempro')
<a href="{{ route('admin.detail.pendaftaran',$id) }}" data-toggle="tooltip" data-original-title="Detail" class="detail btn btn-info">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
        <circle cx="12" cy="12" r="3" />
    </svg>
    Detail
</a>


@elseif (Route::currentRouteName() === 'admin.index.sempro')
<a href="{{ route('admin.detail.pendaftaran',$id) }}" data-toggle="tooltip" data-original-title="Detail" class="detail btn btn-info">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
        <circle cx="12" cy="12" r="3" />
    </svg>
    Jadi
</a>



@endif