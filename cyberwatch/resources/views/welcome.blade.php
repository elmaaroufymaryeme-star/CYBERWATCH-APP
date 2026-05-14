<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CyberWatch – Centre d’opérations sécurité</title>
    <!-- Tailwind (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: radial-gradient(circle at 10% 20%, #0a0c10, #030507);
            font-family: 'Inter', sans-serif;
            color: #e0e0e0;
        }
        .glow {
            text-shadow: 0 0 8px rgba(0, 255, 255, 0.6);
        }
        .card-glow {
            transition: all 0.2s ease;
            border: 1px solid rgba(0, 255, 255, 0.2);
            background: rgba(12, 18, 28, 0.7);
            backdrop-filter: blur(8px);
        }
        .card-glow:hover {
            border-color: #0ff;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
            transform: translateY(-4px);
        }
        .btn-primary {
            background: linear-gradient(90deg, #0a5c9e, #0b7bff);
            border: none;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 0 12px #0b7bff;
        }
        .btn-outline-cyber {
            border: 1px solid #0ff;
            background: transparent;
            transition: all 0.2s;
        }
        .btn-outline-cyber:hover {
            background: #0ff;
            color: #000;
            box-shadow: 0 0 12px #0ff;
        }
        .footer {
            border-top: 1px solid rgba(0, 255, 255, 0.2);
        }
    </style>
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="py-5 px-6 md:px-12 flex justify-between items-center border-b border-cyan-500/20">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-cyan-500 rounded-lg shadow-lg"></div>
            <span class="text-xl font-bold text-white glow">CyberWatch</span>
            <span class="text-xs text-cyan-400 ml-1">SOC</span>
        </div>
        <div class="flex gap-4">
            <!-- Liens Connexion et Inscription toujours visibles -->
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg btn-outline-cyber">Connexion</a>
            <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg btn-primary text-white">Inscription</a>
        </div>
    </nav>

    <!-- Hero -->
    <section class="flex flex-col items-center justify-center text-center px-4 py-20 md:py-32">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white glow mb-4">
            CyberWatch <span class="text-cyan-400">• SOC</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-300 max-w-2xl mb-8">
            Surveillance, détection d’anomalies et réponse aux incidents en temps réel.<br>
            La plateforme SOC nouvelle génération.
        </p>
        <div class="flex gap-4">
            <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl btn-primary text-white font-semibold">Commencer</a>
            <a href="#features" class="px-6 py-3 rounded-xl btn-outline-cyber font-semibold">En savoir plus</a>
        </div>
        <div class="mt-12 text-cyan-400/50 text-sm">
            <span class="inline-block mr-4">✓ Détection en temps réel</span>
            <span class="inline-block mr-4">✓ Cartographie des menaces</span>
            <span class="inline-block">✓ Moteur de règles IA</span>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-16 px-6 md:px-12 max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-white mb-12">Fonctionnalités principales</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl card-glow text-center">
                <div class="text-4xl mb-3">📊</div>
                <h3 class="text-xl font-semibold text-white">Dashboard temps réel</h3>
                <p class="text-gray-400 text-sm mt-2">KPI, graphiques, alertes actives, flux des logs.</p>
            </div>
            <div class="p-6 rounded-2xl card-glow text-center">
                <div class="text-4xl mb-3">🌍</div>
                <h3 class="text-xl font-semibold text-white">Carte interactive</h3>
                <p class="text-gray-400 text-sm mt-2">Géolocalisation des IPs malveillantes et clusters d’attaques.</p>
            </div>
            <div class="p-6 rounded-2xl card-glow text-center">
                <div class="text-4xl mb-3">⚙️</div>
                <h3 class="text-xl font-semibold text-white">Moteur de règles</h3>
                <p class="text-gray-400 text-sm mt-2">Définissez des seuils, générez des alertes automatiques.</p>
            </div>
            <div class="p-6 rounded-2xl card-glow text-center">
                <div class="text-4xl mb-3">📰</div>
                <h3 class="text-xl font-semibold text-white">Agrégateur de news</h3>
                <p class="text-gray-400 text-sm mt-2">Flux RSS des meilleures sources cybersécurité.</p>
            </div>
            <div class="p-6 rounded-2xl card-glow text-center">
                <div class="text-4xl mb-3">🔐</div>
                <h3 class="text-xl font-semibold text-white">Gestion des CVE</h3>
                <p class="text-gray-400 text-sm mt-2">Import automatique depuis la base NVD.</p>
            </div>
            <div class="p-6 rounded-2xl card-glow text-center">
                <div class="text-4xl mb-3">🤖</div>
                <h3 class="text-xl font-semibold text-white">Assistant IA</h3>
                <p class="text-gray-400 text-sm mt-2">Analyse et recommandations contextuelles.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-8 text-center text-gray-500 text-sm">
        <p>© {{ date('Y') }} CyberWatch – Plateforme de cybersécurité opérationnelle</p>
        <p class="mt-1">Tous droits réservés.</p>
    </footer>

    <!-- Smooth scroll optional -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) target.scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>
</body>
</html>