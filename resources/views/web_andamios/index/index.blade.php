
@extends('layouts.web_andamios')
@section('css')
	<title>Andamios Ligeros | Andamios Galvanizados | Andamios en México</title>
	<meta name="description" content="En Andamios Ligeros, nuestra meta es que puedas adquirir andamios seguros, resistentes y 50% más ligeros que cualquier otro. ¡Compra andamios galvanizados fácilmente con nosotros!" />
	<meta name="keywords" content="andamios ligeros, andamios galvanizados, andamios en mexico, andamios, material de construccion, mexico" />
	<meta property="og:image" content="{{url('web/img/AndamiosLigeros-Ft-Banner.webp')}}" />
	<meta property="og:image:secure_url" content="{{url('web/img/AndamiosLigeros-Ft-Banner.webp')}}" />
	<meta property="og:title" content="Andamios Ligeros | Andamios Galvanizados | Andamios en México" />
	<meta property="og:site_name" content="Andamios Ligeros | Andamios Galvanizados | Andamios en México" />
	<meta property="og:description" content="En Andamios Ligeros, nuestra meta es que puedas adquirir andamios seguros, resistentes y 50% más ligeros que cualquier otro. ¡Compra andamios galvanizados fácilmente con nosotros!" />
	
	{{-- owl.carousel.min.css y prod-page.css diferidos: no bloquean el render inicial --}}
	<link rel="preload" href="{{url('web/owl/owlcarousel/assets/owl.carousel.min.css')}}" as="style"
	      onload="this.onload=null;this.rel='stylesheet'">
	<noscript><link rel="stylesheet" href="{{url('web/owl/owlcarousel/assets/owl.carousel.min.css')}}"></noscript>

	<link rel="preload" href="{{url('web/css/prod-page.css')}}" as="style"
	      onload="this.onload=null;this.rel='stylesheet'">
	<noscript><link rel="stylesheet" href="{{url('web/css/prod-page.css')}}"></noscript>

	<link rel="stylesheet" href="{{ url('loco/css/bootstrap.css') }}">

    <style>
        .col-4, .col-5, .col-7, .col-8 {
            max-width: 100%;
        }

        .row {
            margin: 0;
        }

        .px-4 {
            padding: 0 !important;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: bold !important;
        }

        #paquete-pr4, #paquete-pr5, #paquete-pr6 {
            display: none !important;
        }

        #al-snow-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 95;
            display: block;
        }

        @media (prefers-reduced-motion: reduce) {
            #al-snow-canvas {
                display: none !important;
            }
        }
    </style>
@stop

@section('content')
	<main class="page-normal">
	    @include('web_andamios.index.contenido_index')
	</main>
	<canvas id="al-snow-canvas" aria-hidden="true"></canvas>
    
@stop
@section('js')
    <script src="{{url('web/owl/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" defer></script>
    @include('web_andamios.includes.scripts_funciones')
    <script>
    $(document).ready(function(){
      $("#carrousel-andamios").owlCarousel({
        items:1,
        loop:true,
        nav:true,
        navText: [
              "<i class='fa fa-angle-left'></i>",
              "<i class='fa fa-angle-right'></i>"
          ]
      });

      $('#brand-logos').owlCarousel({
        loop: true,
        autoplay: true,
        autoplayTimeout: 2500,
        responsiveClass: true,
        responsive: {
            0: {
                items: 3
            },
            
            600: {
                items: 4
            },
            1000: {
                items: 9
            }
        }
      });
    });

    (function() {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        function startSnowfall() {
            var canvas = document.getElementById('al-snow-canvas');
            if (!canvas || !canvas.getContext) return;
            var ctx = canvas.getContext('2d');
            if (!ctx) return;

            var width = 0;
            var height = 0;
            var dpr = 1;
            var flakes = [];
            var rafId = null;
            var lastTime = 0;
            var resizeTimer = null;

            // Pre-renderizar sprites una sola vez para máximo rendimiento y buen contraste sobre fondo claro y oscuro
            function buildCrystalSprite() {
                var s = 40;
                var c = document.createElement('canvas');
                c.width = s;
                c.height = s;
                var g = c.getContext('2d');
                var cx = s / 2;
                var cy = s / 2;
                var arm = 13;

                g.translate(cx, cy);
                g.lineCap = 'round';

                // Contorno azul frío sutil para resaltar sobre blanco/gris claro
                function drawArms(color, lineW) {
                    g.strokeStyle = color;
                    g.lineWidth = lineW;
                    for (var k = 0; k < 6; k++) {
                        g.save();
                        g.rotate((Math.PI / 3) * k);
                        g.beginPath();
                        g.moveTo(0, 0);
                        g.lineTo(0, -arm);
                        // Ramitas laterales del copo
                        g.moveTo(0, -arm * 0.58);
                        g.lineTo(-arm * 0.28, -arm * 0.8);
                        g.moveTo(0, -arm * 0.58);
                        g.lineTo(arm * 0.28, -arm * 0.8);
                        g.stroke();
                        g.restore();
                    }
                }

                g.shadowColor = 'rgba(11, 46, 107, 0.35)';
                g.shadowBlur = 3;
                drawArms('rgba(59, 130, 246, 0.78)', 3.2);
                g.shadowBlur = 0;
                drawArms('#ffffff', 1.6);

                g.beginPath();
                g.arc(0, 0, 2.2, 0, Math.PI * 2);
                g.fillStyle = '#ffffff';
                g.fill();

                return c;
            }

            function buildDotSprite() {
                var s = 24;
                var c = document.createElement('canvas');
                c.width = s;
                c.height = s;
                var g = c.getContext('2d');
                var r = s / 2;
                var grad = g.createRadialGradient(r, r, 1, r, r, r - 1);
                grad.addColorStop(0, 'rgba(255, 255, 255, 1)');
                grad.addColorStop(0.45, 'rgba(219, 234, 254, 0.95)');
                grad.addColorStop(0.72, 'rgba(96, 165, 250, 0.55)');
                grad.addColorStop(1, 'rgba(37, 99, 235, 0)');
                g.fillStyle = grad;
                g.beginPath();
                g.arc(r, r, r - 1, 0, Math.PI * 2);
                g.fill();
                return c;
            }

            var crystalSprite = buildCrystalSprite();
            var dotSprite = buildDotSprite();

            function getTargetCount() {
                return window.innerWidth < 768 ? 26 : 52;
            }

            function createFlake(randomY) {
                var isCrystal = Math.random() < 0.45;
                var size = isCrystal ? (12 + Math.random() * 10) : (6 + Math.random() * 6);
                return {
                    isCrystal: isCrystal,
                    size: size,
                    x: Math.random() * width,
                    y: randomY ? Math.random() * height : -size - Math.random() * 24,
                    vy: 26 + Math.random() * 34 + (size * 1.1),
                    vxBase: -6 + Math.random() * 12,
                    swayAmp: 10 + Math.random() * 16,
                    swayFreq: 0.7 + Math.random() * 1.0,
                    phase: Math.random() * Math.PI * 2,
                    rot: Math.random() * Math.PI * 2,
                    rotSpeed: (Math.random() - 0.5) * 0.9,
                    alpha: 0.72 + Math.random() * 0.26
                };
            }

            function syncDimensions() {
                dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                var target = getTargetCount();
                if (flakes.length === 0) {
                    for (var i = 0; i < target; i++) {
                        flakes.push(createFlake(true));
                    }
                } else if (flakes.length < target) {
                    while (flakes.length < target) flakes.push(createFlake(true));
                } else if (flakes.length > target) {
                    flakes.length = target;
                }
            }

            function step(now) {
                if (document.hidden) {
                    rafId = null;
                    return;
                }

                if (!lastTime) lastTime = now;
                var dt = Math.min((now - lastTime) / 1000, 0.05);
                lastTime = now;

                ctx.clearRect(0, 0, width, height);

                for (var i = 0; i < flakes.length; i++) {
                    var f = flakes[i];
                    f.phase += f.swayFreq * dt;
                    f.y += f.vy * dt;
                    f.x += (f.vxBase + Math.sin(f.phase) * f.swayAmp) * dt;
                    if (f.isCrystal) {
                        f.rot += f.rotSpeed * dt;
                    }

                    if (f.y - f.size > height + 10) {
                        flakes[i] = createFlake(false);
                        continue;
                    }
                    if (f.x < -f.size) f.x = width + f.size * 0.5;
                    if (f.x > width + f.size) f.x = -f.size * 0.5;

                    ctx.globalAlpha = f.alpha;
                    if (f.isCrystal) {
                        ctx.save();
                        ctx.translate(f.x, f.y);
                        ctx.rotate(f.rot);
                        ctx.drawImage(crystalSprite, -f.size / 2, -f.size / 2, f.size, f.size);
                        ctx.restore();
                    } else {
                        ctx.drawImage(dotSprite, f.x - f.size / 2, f.y - f.size / 2, f.size, f.size);
                    }
                }
                ctx.globalAlpha = 1;

                rafId = window.requestAnimationFrame(step);
            }

            function startLoop() {
                if (rafId !== null || document.hidden) return;
                lastTime = 0;
                rafId = window.requestAnimationFrame(step);
            }

            syncDimensions();
            startLoop();

            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(syncDimensions, 150);
            });

            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    startLoop();
                } else if (rafId !== null) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
            });
        }

        function scheduleSnowfall() {
            if ('requestIdleCallback' in window) {
                window.requestIdleCallback(startSnowfall, { timeout: 1200 });
            } else {
                setTimeout(startSnowfall, 250);
            }
        }

        if (document.readyState === 'complete') {
            scheduleSnowfall();
        } else {
            window.addEventListener('load', scheduleSnowfall);
        }
    })();
    </script>
@stop

