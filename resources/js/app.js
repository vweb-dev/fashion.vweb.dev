import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
window.Alpine=Alpine; Alpine.start();
gsap.registerPlugin(ScrollTrigger);
const mm=gsap.matchMedia();
mm.add('(prefers-reduced-motion: no-preference) and (min-width: 900px)',()=>{const lenis=new Lenis({anchors:true});const tick=t=>lenis.raf(t*1000);lenis.on('scroll',ScrollTrigger.update);gsap.ticker.add(tick);gsap.utils.toArray('.editorial h2,.film h2,.lookbook h2').forEach(el=>gsap.from(el,{y:20,opacity:.65,duration:.65,scrollTrigger:{trigger:el,start:'top 90%',once:true}}));return()=>{gsap.ticker.remove(tick);lenis.destroy()}});