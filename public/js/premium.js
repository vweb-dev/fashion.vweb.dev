(()=>{
const motion=matchMedia('(prefers-reduced-motion: no-preference)');
for(const track of document.querySelectorAll('.reel-track,.bridal-track')){
 const cards=[...track.querySelectorAll('article')];if(!cards.length)continue;
 let frame=0;
 const update=()=>{frame=0;const bounds=track.getBoundingClientRect(),center=(bounds.left+bounds.right)/2;let best=null,distance=Infinity;
 for(const card of cards){const r=card.getBoundingClientRect(),delta=(r.left+r.right)/2-center,d=Math.abs(delta);if(d<distance){distance=d;best=card}card.style.setProperty('--arc-angle',Math.max(-24,Math.min(24,-delta/18))+'deg');card.style.setProperty('--arc-scale',String(Math.max(.88,1-d/1800)));}
 for(const card of cards)card.classList.toggle('is-current',card===best);};
 const schedule=()=>{if(!frame)frame=requestAnimationFrame(update)};
 track.addEventListener('scroll',schedule,{passive:true});window.addEventListener('resize',schedule,{passive:true});schedule();
}
document.addEventListener('play',e=>{if(e.target instanceof HTMLVideoElement)for(const video of document.querySelectorAll('main video'))if(video!==e.target)video.pause()},true);
const pointer=matchMedia('(hover:hover) and (pointer:fine)');
for(const card of document.querySelectorAll('.fan-card')){
 const reset=()=>{card.style.removeProperty('--rx');card.style.removeProperty('--ry');card.classList.remove('is-tilting')};
 card.addEventListener('pointermove',e=>{if(!motion.matches||!pointer.matches||e.pointerType==='touch')return;const r=card.getBoundingClientRect();card.style.setProperty('--rx',((.5-(e.clientY-r.top)/r.height)*12)+'deg');card.style.setProperty('--ry',(((e.clientX-r.left)/r.width-.5)*12)+'deg');card.classList.add('is-tilting')});
 card.addEventListener('pointerleave',reset);card.addEventListener('blur',reset);motion.addEventListener('change',reset);
}
if('IntersectionObserver' in window&&motion.matches){
 const observer=new IntersectionObserver(entries=>{for(const entry of entries)if(entry.isIntersecting){entry.target.classList.add('editorial-arrived');observer.unobserve(entry.target)}},{threshold:.15});
 for(const el of document.querySelectorAll('.collections .arch,.film-frame,.atelier h2'))observer.observe(el);
}
})();
