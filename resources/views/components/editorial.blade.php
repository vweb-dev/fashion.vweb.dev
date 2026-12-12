<section class="editorial" id="silks"><p class="eyebrow">05 / Textile studies</p><h2>Pick your palette.</h2><div class="silk-fan">@foreach(['Wine','Emerald','Copper','Plum','Amber'] as $i=>$name)<a href="#rack" class="fan-card tone-{{ $i }}" style="--tilt:{{ ($i-2)*5 }}deg"><span>{{ $name }}</span><small>Explore the rack</small></a>@endforeach</div></section><section class="film" id="film"><p class="eyebrow">06 / Muse film</p><h2>Movement in every thread.</h2>@php($film=\App\Models\MediaAsset::where('active',true)->where('kind','video')->where('placement','film')->orderBy('position')->orderBy('id')->first())
<div class="film-frame">
@if($film)
<video controls playsinline preload="none" aria-label="{{ $film->title }}" src="{{ asset('storage/'.$film->path) }}"></video>
@else
<p>Editorial film coming soon</p><span>Concept edition · No video available yet</span>
@endif
</div></section>@php($reels=\App\Models\MediaAsset::where('active',true)->where('kind','video')->where('placement','reel')->orderBy('position')->orderBy('id')->limit(12)->get())
@if($reels->isNotEmpty())
<section class="editorial" id="reels"><p class="eyebrow">Muse reels</p><h2>Stories in motion.</h2><div class="reel-track" tabindex="0" aria-label="Editorial reels">
@foreach($reels as $reel)
<article><video controls playsinline preload="none" aria-label="{{ $reel->title }}" src="{{ asset('storage/'.$reel->path) }}"></video><h3>{{ $reel->title }}</h3></article>
@endforeach
</div></section>
@endif
<section class="editorial bridal" id="bridal"><p class="eyebrow">07 / Bridal edit</p><h2>For the extraordinary day.</h2><div class="bridal-track" tabindex="0" aria-label="Bridal concept collections">@foreach(['Crimson','Antique gold','Ivory','Rose','Emerald'] as $i=>$name)<article><div class="arch tone-{{ $i }}" aria-hidden="true"></div><h3>{{ $name }}</h3><p>Bridal concept palette</p></article>@endforeach</div><div class="look-controls"><button type="button" data-bridal="-1" aria-label="Previous bridal collection">←</button><button type="button" data-bridal="1" aria-label="Next bridal collection">→</button></div></section>