if('IntersectionObserver' in window){const ambientObserver=new IntersectionObserver(entries=>entries.forEach(entry=>entry.target.classList.toggle('ambient-paused',!entry.isIntersecting)));document.querySelectorAll('.disco,.vinyl,.card-star,.card-glitter,.entrance-stars,.confetti,.party-ribbon,.countdown-marquee,.countdown-stars,.details-heading .big-sparkle').forEach(el=>ambientObserver.observe(el));}

const cardGlitter=document.querySelector('.card-glitter');
[
    [7,9,'.55rem','-1.2s'],[91,11,'.45rem','-3.5s'],
    [5,24,'.5rem','-4.2s'],[94,27,'.75rem','-.8s'],
    [6,41,'.35rem','-2.1s'],[94,44,'.4rem','-4.8s'],
    [8,57,'.65rem','-3s'],[91,61,'.35rem','-.4s'],
    [6,74,'.45rem','-4s'],[94,76,'.6rem','-1.9s'],
    [13,89,'.45rem','-2.7s'],[86,88,'.55rem','-5.1s']
].forEach(([x,y,size,delay])=>{
    const glint=document.createElement('i');
    glint.textContent='✦';
    glint.style.cssText=`--x:${x}%;--y:${y}%;--size:${size};--delay:${delay}`;
    cardGlitter.append(glint);
});const sparkleField=document.createElement('div');sparkleField.className='hero-sparkles';sparkleField.setAttribute('aria-hidden','true');for(let i=0;i<18;i++){const dot=document.createElement('i');dot.style.cssText='--x:'+((i*43+7)%100)+'%;--y:'+((i*31+5)%95)+'%;--duration:'+(5+i%5)+'s;--delay:'+(-i*.7)+'s';sparkleField.append(dot);}document.querySelector('.hero').append(sparkleField);
const spotlightMarkup = "<svg class=\"stage-spotlights\" viewBox=\"0 0 1440 1000\" preserveAspectRatio=\"none\" aria-hidden=\"true\" focusable=\"false\">\n<defs>\n <linearGradient id=\"beam-left\" class=\"stage-color stage-color-left\" x1=\"0\" y1=\"1\" x2=\"1\" y2=\"0\"><stop offset=\"0\" stop-color=\"currentColor\" stop-opacity=\".8\"/><stop offset=\".45\" stop-color=\"currentColor\" stop-opacity=\".25\"/><stop offset=\"1\" stop-color=\"currentColor\" stop-opacity=\"0\"/></linearGradient>\n <linearGradient id=\"beam-right\" class=\"stage-color stage-color-right\" x1=\"1\" y1=\"1\" x2=\"0\" y2=\"0\"><stop offset=\"0\" stop-color=\"currentColor\" stop-opacity=\".8\"/><stop offset=\".45\" stop-color=\"currentColor\" stop-opacity=\".25\"/><stop offset=\"1\" stop-color=\"currentColor\" stop-opacity=\"0\"/></linearGradient>\n <filter id=\"beam-softness\" x=\"-20%\" y=\"-20%\" width=\"140%\" height=\"140%\"><feGaussianBlur stdDeviation=\"9\"/></filter>\n</defs>\n<g class=\"stage-color stage-color-left\"><path d=\"M100 780 L500 80 Q760 130 1010 440 Z\" fill=\"url(#beam-left)\" filter=\"url(#beam-softness)\"/><path d=\"M100 780 L625 180 L810 350 Z\" fill=\"url(#beam-left)\" opacity=\".5\"/></g>\n<g class=\"stage-color stage-color-right\"><path d=\"M1340 780 L940 80 Q680 130 430 440 Z\" fill=\"url(#beam-right)\" filter=\"url(#beam-softness)\"/><path d=\"M1340 780 L815 180 L630 350 Z\" fill=\"url(#beam-right)\" opacity=\".5\"/></g>\n</svg>\n<div class=\"stage-lamp stage-lamp-left stage-color stage-color-left\" aria-hidden=\"true\"><span></span></div>\n<div class=\"stage-lamp stage-lamp-right stage-color stage-color-right\" aria-hidden=\"true\"><span></span></div>";
document.querySelector('.hero').insertAdjacentHTML('afterbegin', spotlightMarkup);


const spotlightStage = document.querySelector('.stage-spotlights');
document.querySelectorAll('.stage-lamp').forEach(lamp => {
    const lens = document.createElement('i');
    lens.className = 'stage-lens';
    lamp.append(lens);
});
function alignSpotlights() {
    const {width, height} = spotlightStage.getBoundingClientRect();
    // Match the projected direction of the beam, whose aspect ratio changes on mobile.
    const angle = Math.atan2((755 - 100) / 1440 * width, (780 - 260) / 1000 * height) * 180 / Math.PI;
    document.querySelector('.hero').style.setProperty('--spotlight-angle', angle + 'deg');
}
alignSpotlights();
if ('ResizeObserver' in window) new ResizeObserver(alignSpotlights).observe(spotlightStage);
else window.addEventListener('resize', alignSpotlights);


