<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Watching: {{ request('title') }} - MOVIE-STREAM</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0b0f1a;
            background-image: radial-gradient(circle at top right, #1e293b, transparent),
                              radial-gradient(circle at bottom left, #0f172a, transparent);
            min-height: 100vh;
        }
        :root { --plyr-color-main: #10b981; }

        /* Plyr Layout Fixes */
        .video-container {
            width: 100%;
            max-width: 1100px;
            background: #000;
            border-radius: 1.25rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
        }

        .plyr {
            height: 100% !important;
            width: 100% !important;
        }

        /* Overlay Style */
        #ad-overlay {
            position: absolute;
            inset: 0;
            z-index: 50;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.5s ease;
        }

        .play-trigger {
            background: #10b981;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 20px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .hidden-content { display: none; }
    </style>
</head>
<body class="text-slate-200">

    <nav class="navbar bg-slate-900/50 backdrop-blur-md sticky top-0 z-[100] px-4 lg:px-20 border-b border-white/5">
        <div class="flex-1">
            <a class="text-xl font-extrabold tracking-tighter text-white flex items-center gap-2" href="/">
                <div class="p-2 bg-emerald-600 rounded-lg">
                    <i data-lucide="play" class="w-5 h-5 text-white fill-white"></i>
                </div>
                MOVIE-STREAM
            </a>
        </div>
        <div class="flex-none">
            <a href="javascript:history.back()" class="btn btn-ghost btn-sm text-slate-400">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Back
            </a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-10 flex flex-col items-center">

        <div class="video-container aspect-video mb-8">
            <div id="ad-overlay" onclick="startStreaming()">
                <div class="text-center">
                    <div class="play-trigger mx-auto mb-4">
                        <i data-lucide="play" fill="white" class="w-8 h-8 text-white ml-1"></i>
                    </div>
                    <h2 class="text-white font-bold text-lg">Click to Unlock Player</h2>
                    <p class="text-slate-400 text-xs mt-1">Free Stream supported by Ads</p>
                </div>
            </div>

            <div id="main-player" class="hidden-content w-full h-full">
                @if($type == 'stream')
                    <iframe id="iframe_player" src="" class="w-full h-full" allowfullscreen allow="autoplay"></iframe>
                @else
                    <video id="video_player" playsinline controls class="w-full h-full">
                        <source id="video_source" src="" type="video/mp4">
                    </video>
                @endif
            </div>
        </div>

        <div class="max-w-4xl w-full">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-white mb-2">{{ request('title') }}</h1>
                    <div class="flex flex-wrap gap-2">
                        <span class="badge badge-outline text-emerald-400 border-emerald-500/30">Active Server</span>
                        {{-- <span class="badge badge-outline text-slate-400">1080p</span>
                        <span class="badge badge-outline text-slate-400">x265/HEVC</span> --}}
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="window.location.reload()" class="btn btn-sm bg-white/5 border-white/10 text-white hover:bg-white/10">
                        <i data-lucide="refresh-cw" class="w-3 h-3"></i> Refresh
                    </button>
                </div>
            </div>

            {{-- <div class="bg-slate-900/50 rounded-2xl p-6 border border-white/5 backdrop-blur-sm">
                <h3 class="text-white font-semibold mb-3 flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-emerald-500"></i> Streaming Notice
                </h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    If the video stays on "Loading", it might be due to the <b>HEVC (x265)</b> format which some browsers don't support directly. In that case, we recommend using the <b>Instant Download</b> option and playing it with VLC or MX Player.
                </p>
            </div> --}}
        </div>
    </main>

    <script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
    <script>
        lucide.createIcons();
        let plyr_player;

        function startStreaming() {
            const adLink = "https://your-ad-link.com"; // আপনার অ্যাড লিঙ্ক
            const driveId = "{{ $id }}";
            const streamType = "{{ $type }}";
            const workerUrl = "https://shiny-wind-e5c1.shamratcomputer.workers.dev";

            // ১. অ্যাড ওপেন হবে
            window.open(adLink, '_blank');

            // ২. ওভারলে রিমুভ এবং প্লেয়ার লোড
            document.getElementById('ad-overlay').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('ad-overlay').style.display = 'none';
                document.getElementById('main-player').classList.remove('hidden-content');

                if (streamType === 'stream') {
                    // ?autoplay=1 অনেক সময় কাজ করে না তাই সরাসরি লিঙ্ক দেওয়া ভালো
                    document.getElementById('iframe_player').src = `https://drive.google.com/file/d/${driveId}/preview`;
                } else {
                    const video = document.getElementById('video_player');
                    const source = document.getElementById('video_source');
                    source.src = `${workerUrl}/?id=${driveId}`;
                    video.load();

                    plyr_player = new Plyr('#video_player', {
                        autoplay: true,
                        invertTime: false,
                        controls: ['play-large', 'play', 'progress', 'current-time', 'mute', 'volume', 'settings', 'pip', 'airplay', 'fullscreen']
                    });
                }
            }, 500);
        }
    </script>
</body>
</html>
