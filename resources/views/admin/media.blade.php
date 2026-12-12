@extends('layouts.admin')
@section('content')
<h1>Media library</h1><p>Upload licensed JPEG, PNG, WebP, MP4 or WebM files. Maximum 25 MB, subject to hosting limits. Publish videos to film or reels.</p>
<section><form method="post" enctype="multipart/form-data" action="{{ route('admin.media.store') }}">@csrf<label>File<input type="file" name="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" required></label><label>Title<input name="title" required></label><label>Alternative text<input name="alt"></label><label>Placement<select name="placement"><option>library</option><option>film</option><option>reel</option></select></label><label>Position<input type="number" name="position" value="0" min="0" required></label><label><input type="checkbox" name="active" value="1"> Publish</label><button>Upload</button></form></section>
<section><h2>Find media</h2><form method="get" action="{{ route('admin.media') }}"><label>Search title<input name="q" maxlength="120" value="{{ $filters['q']??'' }}"></label>
@foreach(['kind'=>['image','video'],'placement'=>['library','film','reel'],'status'=>['published','draft']] as $field=>$options)
<label>{{ ucfirst($field) }}<select name="{{ $field }}"><option value="">All</option>
@foreach($options as $option)
<option value="{{ $option }}" @selected(($filters[$field]??'')===$option)>{{ ucfirst($option) }}</option>
@endforeach
</select></label>
@endforeach
<button>Filter</button><a href="{{ route('admin.media') }}">Clear filters</a></form><p>{{ $assets->total() }} matching assets</p></section>
@forelse($assets as $a)
<section><h2>{{ $a->title }}</h2><p>{{ ucfirst($a->placement) }} · {{ $a->active?'Published':'Draft' }} · Position {{ $a->position }}</p>
@if($a->kind==='image')
<img src="{{ asset('storage/'.$a->path) }}" alt="{{ $a->alt??'' }}" loading="lazy" decoding="async" style="max-width:180px;max-height:180px;object-fit:contain">
@endif
<a href="{{ asset('storage/'.$a->path) }}" target="_blank" rel="noopener">Preview {{ $a->kind }}</a><form method="post" action="{{ route('admin.media.update',$a) }}">@csrf @method('PATCH')<label>Title<input name="title" value="{{ $a->title }}" required></label><label>Alternative text<input name="alt" value="{{ $a->alt }}"></label><label>Placement<select name="placement">@foreach(['library','film','reel'] as $place)<option @selected($a->placement===$place)>{{ $place }}</option>@endforeach</select></label><label>Position<input type="number" name="position" value="{{ $a->position }}" min="0" required></label><label><input type="checkbox" name="active" value="1" @checked($a->active)> Published</label><button>Save</button></form></section>
@empty
<p>No media matches these filters.</p>
@endforelse
{{ $assets->links() }}
@endsection