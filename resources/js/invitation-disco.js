// Project mirrored tiles onto a sphere. Only the longitude advances; the ball never rocks.
export function enhanceDiscoBalls() {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const balls = [...document.querySelectorAll('.disco')].map((element, index) => {
        const canvas = document.createElement('canvas');
        canvas.setAttribute('aria-hidden', 'true');
        element.append(canvas);
        element.classList.add('disco-sphere');
        return {element, canvas, context: canvas.getContext('2d'), visible: false, phase: index * 1.9};
    });
    const project = (latitude, longitude, radius) => ({
        x: radius * Math.cos(latitude) * Math.sin(longitude),
        y: radius * Math.sin(latitude),
        z: Math.cos(latitude) * Math.cos(longitude),
    });
    function draw(ball, seconds) {
        const size = ball.element.clientWidth;
        if (!size) return;
        const ratio = Math.min(devicePixelRatio || 1, 1.75);
        if (ball.canvas.width !== Math.round(size * ratio)) {
            ball.canvas.width = ball.canvas.height = Math.round(size * ratio);
        }
        const ctx = ball.context;
        if (!ctx) return;
        ctx.setTransform(ratio, 0, 0, ratio, size / 2 * ratio, size / 2 * ratio);
        const radius = size * .492;
        ctx.clearRect(-size / 2, -size / 2, size, size);
        ctx.fillStyle = '#14131b';
        ctx.beginPath(); ctx.arc(0, 0, radius, 0, Math.PI * 2); ctx.fill();
        const rows = size < 150 ? 24 : 32, columns = size < 150 ? 48 : 64;
        const rotation = seconds * Math.PI * 2 / 24 + ball.phase;
        for (let row = 0; row < rows; row++) {
            const a = -Math.PI / 2 + row * Math.PI / rows;
            const b = a + Math.PI / rows;
            for (let column = 0; column < columns; column++) {
                const left = column * Math.PI * 2 / columns + rotation;
                const right = left + Math.PI * 2 / columns;
                const center = project((a + b) / 2, (left + right) / 2, radius);
                if (center.z < .015) continue;
                const vertices = [project(a,left,radius),project(a,right,radius),project(b,right,radius),project(b,left,radius)];
                const nx = center.x / radius, ny = center.y / radius, nz = center.z;
                // A mirrored room: dark side walls, silver ceiling, warm floor and bright softboxes.
                const reflection = Math.sin(nx * 7.2 + nz * 2.5) * Math.cos(ny * 9 - nz * 4);
                const lamp = Math.pow(Math.max(0, -nx * .48 - ny * .55 + nz * .68), 22);
                const rim = Math.pow(Math.max(0, nx * .65 - ny * .3 + nz * .55), 36);
                const tileVariation = Math.sin(row * 41.7 + column * 17.3) * 12;
                const base = 80 + nz * 95 - ny * 24 + reflection * 64 + tileVariation + lamp * 165 + rim * 120;
                const warm = Math.max(0, ny) * 19;
                ctx.fillStyle = 'rgb(' + Math.min(255,base + warm) + ',' + Math.min(255,base + 2) + ',' + Math.min(255,base + 10) + ')';
                ctx.beginPath();
                vertices.forEach((p,i) => i ? ctx.lineTo(p.x,p.y) : ctx.moveTo(p.x,p.y));
                ctx.closePath(); ctx.fill();
                ctx.strokeStyle = 'rgba(12,12,22,.68)';
                ctx.lineWidth = Math.max(.35,size / 650);
                ctx.stroke();
                // A narrow bevel catches the light at the top edge of each mirror.
                ctx.beginPath();ctx.moveTo(vertices[0].x,vertices[0].y);ctx.lineTo(vertices[1].x,vertices[1].y);
                ctx.strokeStyle = 'rgba(255,250,233,' + (.12 + lamp * .5) + ')';ctx.lineWidth=.45;ctx.stroke();
            }
        }
        const shade = ctx.createRadialGradient(-radius*.32,-radius*.36,radius*.05,0,0,radius);
        shade.addColorStop(0,'rgba(255,255,255,.1)');
        shade.addColorStop(.65,'rgba(8,6,18,0)');
        shade.addColorStop(1,'rgba(8,6,18,.62)');
        ctx.fillStyle=shade;ctx.beginPath();ctx.arc(0,0,radius,0,Math.PI*2);ctx.fill();
    }
    const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
        entries.forEach(entry => {
            const ball=balls.find(b=>b.element===entry.target);
            ball.visible=entry.isIntersecting;
            if(ball.visible) draw(ball,reduced.matches?0:performance.now()/1000);
        });
    }) : null;
    balls.forEach(ball=>{draw(ball,0);if(observer)observer.observe(ball.element);else ball.visible=true;});
    const entrance=document.querySelector('#entrance');
    let last=0;
    function frame(now) {
        if (!document.hidden && !reduced.matches && now-last>1000/30) {
            balls.forEach(ball=>{if(ball.visible && (!entrance || entrance.hidden || entrance.classList.contains('leaving')))draw(ball,now/1000);});
            last=now;
        }
        requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
    reduced.addEventListener('change',()=>balls.forEach(ball=>draw(ball,0)));
}
