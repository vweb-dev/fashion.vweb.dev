(()=>{
const motion=matchMedia('(prefers-reduced-motion: no-preference)');
for(const track of document.querySelectorAll('.reel-track,.bridal-track')){
 const cards=[...track.querySelectorAll('article')];if(!cards.length)continue;
 let frame=0,visible=!('IntersectionObserver' in window);
 const desktop=matchMedia('(min-width: 601px)');
 const update=()=>{frame=0;if(!visible||!motion.matches||!desktop.matches||document.hidden)return;const bounds=track.getBoundingClientRect(),center=(bounds.left+bounds.right)/2;let best=null,distance=Infinity;
 const geometry=cards.map(card=>({card,delta:bounds.left+card.offsetLeft-track.scrollLeft+card.offsetWidth/2-center}));
 for(const {card,delta} of geometry){const d=Math.abs(delta);if(d<distance){distance=d;best=card}card.style.setProperty('--arc-angle',Math.max(-24,Math.min(24,-delta/18))+'deg');card.style.setProperty('--arc-scale',String(Math.max(.88,1-d/1800)));}
 for(const card of cards)card.classList.toggle('is-current',card===best);};
 const schedule=()=>{if(!frame&&visible&&motion.matches&&desktop.matches&&!document.hidden)frame=requestAnimationFrame(update)};
 const reset=()=>{if(frame)cancelAnimationFrame(frame);frame=0;for(const card of cards){card.style.removeProperty('--arc-angle');card.style.removeProperty('--arc-scale');card.classList.remove('is-current')}schedule()};
 motion.addEventListener('change',reset);desktop.addEventListener('change',reset);document.addEventListener('visibilitychange',schedule);
 if('IntersectionObserver' in window){const observer=new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;if(!visible&&frame){cancelAnimationFrame(frame);frame=0}schedule()});observer.observe(track)}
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
