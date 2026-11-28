<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Juan Diego Coronado Viggiano | Ingeniero en Computación</title>
    <meta name="description"
        content="Currículum Vitae y portafolio profesional de Juan Diego Coronado Viggiano - Ingeniero en Computación">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        :root {
            --bg-deep: #020617;
            --bg-mid: #0f172a;
            --aqua: #06b6d4;
            --cyan: #22d3ee;
            --sky: #38bdf8;
            --teal: #2dd4bf;
            --glass: rgba(14, 165, 233, 0.15);
            --glass-border: rgba(56, 189, 248, 0.4);
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
        }

        * {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.25), transparent 55%),
                radial-gradient(circle at 20% 80%, rgba(45, 212, 191, 0.18), transparent 50%),
                linear-gradient(180deg, #020617 0%, #041025 40%, #020617 100%);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
        }

        .sky-aura {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -3;
            background: radial-gradient(ellipse at top, rgba(56, 189, 248, 0.16) 0%, transparent 60%),
                radial-gradient(ellipse at bottom, rgba(6, 182, 212, 0.12) 0%, transparent 65%);
        }

        .floating-orb {
            position: fixed;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(160px);
            opacity: 0.35;
            pointer-events: none;
            z-index: -2;
            animation: float-orb 18s ease-in-out infinite;
        }

        .orb-one {
            top: -160px;
            right: -120px;
            background: radial-gradient(circle, rgba(34, 211, 238, 0.9), transparent);
        }

        .orb-two {
            bottom: -220px;
            left: -160px;
            background: radial-gradient(circle, rgba(45, 212, 191, 0.8), transparent);
            animation-delay: -6s;
        }

        .orb-three {
            top: 40%;
            left: 55%;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.7), transparent);
            animation-delay: -12s;
        }

        @keyframes float-orb {
            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(40px, -30px, 0) scale(1.08);
            }
        }

        .ripple-layer {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .ripple {
            position: absolute;
            width: 680px;
            height: 680px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.14) 0%, transparent 70%);
            filter: blur(80px);
            animation: ripple-drift 26s linear infinite;
        }

        .ripple:nth-child(2) {
            top: 25%;
            left: -18%;
            animation-delay: -8s;
        }

        .ripple:nth-child(3) {
            bottom: -25%;
            right: -12%;
            animation-delay: -16s;
        }

        @keyframes ripple-drift {
            0% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.5;
            }

            50% {
                transform: translate3d(60px, -40px, 0) scale(1.12);
                opacity: 0.8;
            }

            100% {
                transform: translate3d(-40px, 30px, 0) scale(1);
                opacity: 0.5;
            }
        }

        .nav-glass {
            backdrop-filter: blur(18px) saturate(140%);
            -webkit-backdrop-filter: blur(18px) saturate(140%);
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.18) 0%, rgba(15, 23, 42, 0.55) 100%);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 30px 60px -40px rgba(56, 189, 248, 0.9);
        }

        .glass-card {
            position: relative;
            backdrop-filter: blur(22px) saturate(150%);
            -webkit-backdrop-filter: blur(22px) saturate(150%);
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.22), transparent 70%),
                linear-gradient(160deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.72) 100%);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 1.25rem;
            box-shadow: 0 60px 120px -80px rgba(14, 165, 233, 0.9), inset 0 1px 0 rgba(224, 242, 254, 0.18);
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(34, 211, 238, 0.16), transparent 55%);
            pointer-events: none;
        }

        .glass-card > * {
            position: relative;
            z-index: 1;
        }

        .glass-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid rgba(56, 189, 248, 0.5);
            background: radial-gradient(circle, rgba(56, 189, 248, 0.25), transparent);
            color: var(--text-secondary);
            font-size: 0.9rem;
            letter-spacing: 0.02em;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .hero-title {
            font-family: 'Orbitron', 'Inter', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5rem;
        }

        .glow-text {
            text-shadow: 0 0 80px rgba(56, 189, 248, 0.45);
        }

        .btn-glow {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.9rem 2.6rem;
            border-radius: 9999px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.85rem;
            border: 1px solid rgba(56, 189, 248, 0.7);
            background: radial-gradient(circle at top, rgba(224, 242, 254, 0.25), transparent 70%),
                linear-gradient(90deg, rgba(14, 165, 233, 0.9) 0%, rgba(45, 212, 191, 0.8) 100%);
            box-shadow: 0 40px 80px -50px rgba(34, 211, 238, 0.9), inset 0 1px 0 rgba(248, 250, 252, 0.4);
            transition: all 0.4s ease;
            overflow: hidden;
            color: #f8fafc;
            text-decoration: none;
        }

        .btn-glow::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle, rgba(248, 250, 252, 0.25), transparent 60%);
            transform: translateY(-60%);
            transition: transform 0.6s ease;
        }

        .btn-glow > * {
            position: relative;
            z-index: 1;
        }

        .btn-glow:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 50px 100px -40px rgba(34, 211, 238, 1);
        }

        .btn-glow:hover::after {
            transform: translateY(-40%);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.9rem 2.4rem;
            border-radius: 9999px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.85rem;
            border: 1px solid rgba(148, 163, 184, 0.6);
            color: var(--text-secondary);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.4s ease;
            text-decoration: none;
        }

        .btn-ghost:hover {
            border-color: rgba(56, 189, 248, 0.8);
            color: var(--text-primary);
            box-shadow: 0 40px 80px -60px rgba(56, 189, 248, 0.9);
            transform: translateY(-4px);
        }

        .section-heading {
            font-family: 'Orbitron', 'Inter', sans-serif;
            letter-spacing: 0.4rem;
            text-transform: uppercase;
        }

        .divider-wave {
            position: relative;
            height: 120px;
            margin-top: -60px;
            overflow: hidden;
        }

        .divider-wave svg {
            position: absolute;
            width: 200%;
            height: 100%;
            left: -50%;
            animation: wave-slide 18s linear infinite;
        }

        @keyframes wave-slide {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-25%);
            }
        }

        .tag-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid rgba(56, 189, 248, 0.45);
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.22) 0%, transparent 100%);
            font-size: 0.9rem;
            color: var(--text-secondary);
            backdrop-filter: blur(12px);
        }

        .grid-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            background-image: radial-gradient(rgba(56, 189, 248, 0.9) 1px, transparent 1px);
            background-size: 40px 40px;
            mix-blend-mode: screen;
        }

        .stat-card {
            position: relative;
            text-align: center;
            padding: 2.8rem 2rem;
            border-radius: 1.2rem;
            border: 1px solid rgba(56, 189, 248, 0.5);
            background: radial-gradient(circle at top, rgba(224, 242, 254, 0.18), transparent 70%),
                linear-gradient(180deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.7) 100%);
            backdrop-filter: blur(20px);
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at bottom, rgba(45, 212, 191, 0.16), transparent 65%);
        }

        .stat-card > * {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 1024px) {
            .hero-title {
                letter-spacing: 0.3rem;
            }

            .section-heading {
                letter-spacing: 0.25rem;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                letter-spacing: 0.18rem;
            }

            .section-heading {
                letter-spacing: 0.16rem;
            }
        }
    </style>
</head>

<body>
    <div class="sky-aura"></div>
    <div class="floating-orb orb-one"></div>
    <div class="floating-orb orb-two"></div>
    <div class="floating-orb orb-three"></div>
    <div class="ripple-layer">
        <div class="ripple"></div>
        <div class="ripple"></div>
        <div class="ripple"></div>
    </div>

    <header class="fixed top-0 left-0 right-0 z-50">
        <div class="mx-auto flex max-w-7xl items-center justify-start px-6 py-5">
        </div>
    </header>

    <main>
        <section id="inicio" class="relative pt-36 pb-28 sm:pt-44 sm:pb-36">
            <div class="mx-auto flex max-w-6xl flex-col items-center gap-12 px-6 text-center">
                <div class="flex flex-col items-center gap-6">
                    <span class="glass-pill">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-300 shadow-[0_0_40px_rgba(34,211,238,0.9)]"></span>
                        Perfil profesional
                    </span>
                    <h1 class="hero-title glow-text text-4xl sm:text-6xl lg:text-7xl xl:text-8xl">Juan Diego</h1>
                    <h1 class="hero-title glow-text -mt-4 text-4xl sm:text-6xl lg:text-7xl xl:text-8xl">Coronado
                        Viggiano</h1>
                    <p class="mt-2 text-lg uppercase tracking-[0.8em] text-cyan-200 sm:text-xl">Ingeniero en Computación
                    </p>
                    <p class="max-w-3xl text-lg text-slate-300 sm:text-xl">
                        Soporte técnico, diagnóstico y configuración de equipos de cómputo. Gestión técnica y comercial
                        de hardware, selección y compatibilidad de componentes, con enfoque en soluciones confiables y
                        atención al cliente.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a class="btn-glow" href="#sobre-mi">
                        <span>Explorar mi perfil</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </a>
                    <a class="btn-ghost" href="#contacto">
                        <span>Contactarme</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                            </path>
                        </svg>
                    </a>
                </div>
                <div class="relative mt-10">
                    <svg width="220" height="140" viewBox="0 0 220 140" fill="none" xmlns="http://www.w3.org/2000/svg"
                        class="opacity-80">
                        <circle cx="40" cy="70" r="2" fill="#22d3ee">
                            <animate attributeName="opacity" values="0.2;1;0.2" dur="4s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="80" cy="40" r="1.6" fill="#38bdf8">
                            <animate attributeName="opacity" values="0.1;0.9;0.1" dur="5s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="140" cy="30" r="2" fill="#22d3ee">
                            <animate attributeName="opacity" values="0.2;1;0.2" dur="6s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="180" cy="80" r="1.8" fill="#38bdf8">
                            <animate attributeName="opacity" values="0.1;0.8;0.1" dur="4.5s" repeatCount="indefinite" />
                        </circle>
                        <path d="M20 90 C60 40, 160 20, 200 70" stroke="url(#g2)" stroke-width="1.2" opacity="0.6">
                            <animate attributeName="stroke-dasharray" values="0 400; 400 0" dur="10s"
                                repeatCount="indefinite" />
                        </path>
                        <path d="M30 100 C80 70, 140 60, 190 90" stroke="url(#g2)" stroke-width="0.8" opacity="0.4">
                            <animate attributeName="stroke-dasharray" values="400 0; 0 400" dur="12s"
                                repeatCount="indefinite" />
                        </path>
                        <defs>
                            <linearGradient id="g2" x1="0" y1="0" x2="1" y2="0">
                                <stop stop-color="rgba(34,211,238,0)" />
                                <stop offset="0.5" stop-color="rgba(34,211,238,0.8)" />
                                <stop offset="1" stop-color="rgba(45,212,191,0)" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </section>

        <div class="divider-wave">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                    d="M0,60 C150,120 350,0 600,60 C850,120 1050,0 1200,60 L1200,120 L0,120 Z"
                    fill="url(#waveGradient)"></path>
                <defs>
                    <linearGradient id="waveGradient" x1="0" y1="0" x2="0" y2="1">
                        <stop stop-color="rgba(14, 165, 233, 0.18)" />
                        <stop offset="1" stop-color="rgba(2, 6, 23, 1)" />
                    </linearGradient>
                </defs>
            </svg>
        </div>

        <section id="sobre-mi" class="relative -mt-1 pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Sobre mí</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Perfil humano y profesional</h2>
                    <p class="max-w-2xl text-slate-300">Principios que guían mi forma de trabajar</p>
                </div>
                <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
                    <article class="glass-card p-8 sm:p-10 lg:p-12">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-6">
                            <p class="text-lg text-slate-200 sm:text-xl">
                                Soy una persona proactiva, organizada y responsable, con buenas relaciones
                                interpersonales. Me destaco por el buen trabajo en equipo, la rápida toma de decisiones y
                                el buen manejo de la presión. Busco un puesto de trabajo desafiante para continuar
                                aprendiendo.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <span class="tag-chip">Organización</span>
                                <span class="tag-chip">Responsabilidad</span>
                                <span class="tag-chip">Trabajo en equipo</span>
                                <span class="tag-chip">Toma de decisiones</span>
                                <span class="tag-chip">Aprendizaje continuo</span>
                            </div>
                        </div>
                    </article>
                    <article class="glass-card p-8 sm:p-10">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-6">
                            <h3 class="text-xl font-semibold text-cyan-200 sm:text-2xl">Foco técnico</h3>
                            <p class="text-slate-300">
                                Experiencia en diagnóstico, configuración y solución de problemas de hardware y software
                                en equipos de cómputo, con énfasis en compatibilidad, cotizaciones, asesoría técnica y
                                gestión comercial.
                            </p>
                            <div class="flex flex-col gap-3 text-slate-300">
                                <div class="flex items-center gap-3">
                                    <span class="h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <span>Soporte y diagnóstico integral</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <span>Selección, compatibilidad y ensamble</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <span>Gestión técnica y comercial</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="experiencia" class="relative pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Experiencia profesional</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Trayectoria laboral</h2>
                </div>
                <div class="glass-card p-8 sm:p-10 lg:p-12">
                    <div class="grid-pattern"></div>
                    <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
                        <div class="flex flex-col gap-6">
                            <div>
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Empresa</p>
                                <h3 class="mt-2 text-2xl font-semibold text-cyan-200 sm:text-3xl">Random Access México
                                </h3>
                            </div>
                            <div class="flex flex-col gap-2">
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Periodo</p>
                                <p class="text-lg text-slate-200">Agosto 2025 – Presente</p>
                            </div>
                            <div class="flex flex-col gap-2">
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Área</p>
                                <p class="text-lg text-slate-200">Gerencia</p>
                            </div>
                        </div>
                        <div class="flex flex-col gap-6">
                            <h4 class="text-xl font-semibold text-cyan-200">Responsabilidades</h4>
                            <div class="flex flex-col gap-4 text-slate-300">
                                <div class="flex items-start gap-4">
                                    <span class="mt-2 h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <p>Diagnóstico, configuración y solución de problemas de hardware y software en
                                        equipos de cómputo.</p>
                                </div>
                                <div class="flex items-start gap-4">
                                    <span class="mt-2 h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <p>Elaboración de cotizaciones y asesoría técnica a clientes.</p>
                                </div>
                                <div class="flex items-start gap-4">
                                    <span class="mt-2 h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <p>Selección y compatibilidad de componentes.</p>
                                </div>
                                <div class="flex items-start gap-4">
                                    <span class="mt-2 h-2 w-2 rounded-full bg-cyan-300 shadow-[0_0_30px_rgba(34,211,238,0.8)]"></span>
                                    <p>Supervisión de producción y coordinación de pedidos y envíos.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Experiencia práctica y logros</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Cifras que respaldan la trayectoria
                    </h2>
                </div>
                <div class="grid gap-6 md:grid-cols-2">
                    <article class="stat-card">
                        <div class="grid-pattern"></div>
                        <p class="text-5xl font-semibold text-cyan-200 sm:text-6xl lg:text-7xl">+200</p>
                        <p class="mt-4 text-lg uppercase tracking-[0.5em] text-slate-400">Equipos ensamblados</p>
                        <p class="mt-4 text-slate-300">Ensamble de equipos de cómputo con enfoque en compatibilidad
                            y calidad.</p>
                    </article>
                    <article class="stat-card">
                        <div class="grid-pattern"></div>
                        <p class="text-5xl font-semibold text-cyan-200 sm:text-6xl lg:text-7xl">+1,500</p>
                        <p class="mt-4 text-lg uppercase tracking-[0.5em] text-slate-400">Computadoras gestionadas</p>
                        <p class="mt-4 text-slate-300">Gestión técnica y comercial, incluyendo diagnóstico,
                            compatibilidad de hardware, cotizaciones y solución de problemas en equipos de gama alta y
                            estaciones de trabajo.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="habilidades" class="relative pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Habilidades y conocimientos técnicos</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Stack tecnológico</h2>
                </div>
                <div class="grid gap-6 lg:grid-cols-3">
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <h3 class="text-xl font-semibold text-cyan-200">Lenguajes de programación</h3>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <span class="tag-chip">C#</span>
                            <span class="tag-chip">Java</span>
                            <span class="tag-chip">C++</span>
                            <span class="tag-chip">Python</span>
                            <span class="tag-chip">JavaScript</span>
                        </div>
                    </article>
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <h3 class="text-xl font-semibold text-cyan-200">Desarrollo y bases de datos</h3>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <span class="tag-chip">SQL</span>
                            <span class="tag-chip">HTML/CSS</span>
                            <span class="tag-chip">Windows Forms</span>
                            <span class="tag-chip">MySQL</span>
                            <span class="tag-chip">SQL Server</span>
                            <span class="tag-chip">Bootstrap</span>
                        </div>
                    </article>
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <h3 class="text-xl font-semibold text-cyan-200">Herramientas, sistemas y redes</h3>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <span class="tag-chip">Git/GitHub</span>
                            <span class="tag-chip">Docker</span>
                            <span class="tag-chip">Linux</span>
                            <span class="tag-chip">Cisco Packet Tracer</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="relative pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Áreas de trabajo técnico</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Experiencia técnica</h2>
                </div>
                <div class="grid gap-6 md:grid-cols-2">
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="16 18 22 12 16 6"></polyline>
                                        <polyline points="8 6 2 12 8 18"></polyline>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-cyan-200">Aplicaciones en Java y C#</h3>
                            </div>
                            <p class="text-slate-300">Desarrollo de aplicaciones utilizando ambos lenguajes.</p>
                        </div>
                    </article>
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path
                                            d="M12 1v6m0 6v6m11-7h-6m-6 0H1m15.5-6.5L17 7l4.5-4.5M7 17l-4.5 4.5M17 17l4.5 4.5M7 7 2.5 2.5">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-cyan-200">Algoritmos y estructuras de datos</h3>
                            </div>
                            <p class="text-slate-300">Implementación de algoritmos de grafos y estructuras de datos.</p>
                        </div>
                    </article>
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="7" y1="7" x2="7" y2="7"></line>
                                        <line x1="17" y1="7" x2="17" y2="7"></line>
                                        <line x1="7" y1="17" x2="7" y2="17"></line>
                                        <line x1="17" y1="17" x2="17" y2="17"></line>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-cyan-200">Compiladores</h3>
                            </div>
                            <p class="text-slate-300">Desarrollo básico de un compilador léxico y semántico.</p>
                        </div>
                    </article>
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                        <line x1="8" y1="21" x2="16" y2="21"></line>
                                        <line x1="12" y1="17" x2="12" y2="21"></line>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-cyan-200">Redes y servicios</h3>
                            </div>
                            <p class="text-slate-300">Configuración de redes y despliegue de servicios mediante Docker.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="educacion" class="relative pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Formación académica</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Educación</h2>
                </div>
                <div class="glass-card p-8 sm:p-10 lg:p-12">
                    <div class="grid-pattern"></div>
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex flex-col gap-4">
                            <div>
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Institución</p>
                                <h3 class="mt-2 text-2xl font-semibold text-cyan-200 sm:text-3xl">Universidad Autónoma
                                    de San Luis Potosí</h3>
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Carrera</p>
                                <p class="mt-2 text-lg text-slate-200">Ingeniería en Computación</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-start gap-2 sm:items-end">
                            <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Graduación prevista</p>
                            <p class="text-2xl font-semibold text-cyan-200">Julio 2027</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative pb-24">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Certificaciones</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Formación complementaria</h2>
                </div>
                <div class="grid gap-6 md:grid-cols-2">
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-cyan-200">CCNAv7: Introduction to Networks</h3>
                            </div>
                            <p class="text-slate-300">Cisco Networking Academy</p>
                        </div>
                    </article>
                    <article class="glass-card p-8">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-cyan-200">CCNAv7: Switching, Routing, and
                                    Wireless Essentials</h3>
                            </div>
                            <p class="text-slate-300">Cisco Networking Academy</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="contacto" class="relative pb-28">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mb-12 flex flex-col items-center gap-4 text-center">
                    <span class="glass-pill">Contacto</span>
                    <h2 class="section-heading text-2xl sm:text-3xl lg:text-4xl">Pongámonos en contacto</h2>
                    <p class="max-w-2xl text-slate-300">Disponible para oportunidades profesionales y proyectos
                        desafiantes.</p>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    <article class="glass-card p-8 text-center">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col items-center gap-4">
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Teléfono</p>
                                <p class="mt-2 text-lg text-slate-200">496 124 7217</p>
                            </div>
                        </div>
                    </article>
                    <article class="glass-card p-8 text-center">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col items-center gap-4">
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M4 4h16v16H4z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Correo</p>
                                <p class="mt-2 text-lg text-slate-200">diegocoronadoviggiano@gmail.com</p>
                            </div>
                        </div>
                    </article>
                    <article class="glass-card p-8 text-center">
                        <div class="grid-pattern"></div>
                        <div class="flex flex-col items-center gap-4">
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-full border border-sky-400/60 bg-sky-400/15">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm uppercase tracking-[0.5em] text-slate-400">Ubicación</p>
                                <p class="mt-2 text-lg text-slate-200">San Luis Potosí Capital, San Luis Potosí</p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative border-t border-sky-400/30">
        <div class="mx-auto flex max-w-6xl flex-col items-center gap-2 px-6 py-8 text-center">
            <p class="text-sm uppercase tracking-[0.6em] text-slate-400">Juan Diego Coronado Viggiano</p>
            <p class="text-sm text-slate-500">Ingeniero en Computación · CV Web Personal</p>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const navMobile = document.getElementById('nav-mobile');
        if (menuToggle && navMobile) {
            menuToggle.addEventListener('click', () => {
                navMobile.classList.toggle('hidden');
            });
            navMobile.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    navMobile.classList.add('hidden');
                });
            });
        }
    </script>
</body>

</html>
