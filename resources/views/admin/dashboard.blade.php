@extends('layouts.admin')
@section('content')
<h1>Overview</h1><div class="stats">@foreach(['Collections'=>$collections,'Products'=>$products,'Variants'=>$variants,'Orders'=>$orders] as $label=>$value)<article><p>{{ $label }}</p><strong>{{ $value }}</strong></article>@endforeach</div>
@endsection