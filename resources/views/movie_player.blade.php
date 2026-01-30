{{-- <!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - Secure Cloud Storage</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0b0f1a;
            background-image: radial-gradient(circle at top right, #1e293b, transparent),
                              radial-gradient(circle at bottom left, #0f172a, transparent);
            min-height: 100vh;
        }
        .premium-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
        }
        .btn-custom {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            width: 100%;
            max-width: 280px; /* উইডথ নিয়ন্ত্রণ */
            margin: 0 auto;
        }
        .btn-custom:hover { transform: translateY(-2px); filter: brightness(1.1); }
        .processing { display: none; }
        .processing.show { display: inline-flex; }
        .download-text.hide { display: none; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .animate-spin { animation: spin 0.8s linear infinite; }
    </style>
</head>
<body class="text-slate-200">

    <div class="navbar bg-slate-900/50 backdrop-blur-md sticky top-0 z-50 px-4 lg:px-20 border-b border-white/5">
        <div class="flex-1">
            <a class="text-xl font-extrabold tracking-tighter text-white flex items-center gap-2" href="#">
                <div class="p-2 bg-indigo-600 rounded-lg">
                    <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                </div>
                MOVIE-STREAM
            </a>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12">
        <div class="max-w-xl mx-auto">
            <div class="card premium-card shadow-3xl">
                <div class="card-body p-6">
                    <div class="text-center mb-8">
                        <h1 class="text-lg lg:text-xl font-bold text-white mb-4">{{ $movie->title }}</h1>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-[10px] font-medium">
                            <i data-lucide="hard-drive" class="w-3 h-3 text-indigo-400"></i> {{ $movie->file_size }}
                        </span>
                    </div>

                    <div class="flex flex-col items-center gap-3">
                        @php
                            $workerUrl = "https://your-worker-name.workers.dev";
                            $options =[
                                ['n' => 'Streaming Online', 's' => 'Direct Preview', 'c' => 'bg-cyan-600', 'i' => 'play', 'url' => 'stream'],
                                ['n' => 'Streaming HG', 's' => 'Proxy Player', 'c' => 'bg-emerald-600', 'i' => 'monitor-play', 'url' => 'stream_hg'],
                                ['n' => 'Instant Download', 's' => 'Direct Link', 'c' => 'bg-rose-600', 'i' => 'zap', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download"],
                                ['n' => 'FAST CLOUD [FSL]', 's' => 'High Speed', 'c' => 'bg-indigo-600', 'i' => 'cloud-lightning', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download&authuser=0"],
                                ['n' => 'Cloud Resumable', 's' => 'Official Drive', 'c' => 'bg-amber-600', 'i' => 'layers', 'url' => "https://drive.google.com/uc?export=download&id=$driveId"],
                                ['n' => 'PixelDrain Mirror', 's' => 'Fastest Mirror', 'c' => 'bg-purple-600', 'i' => 'server', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download"],
                            ];
                        @endphp

                        @foreach($options as $index => $opt)
                            <button onclick="handleAction(this, '{{ $index }}', '{{ $opt['url'] }}')"
                                    class="btn-custom flex items-center p-3 rounded-xl {{ $opt['c'] }} text-white shadow-lg group">

                                <span class="processing items-center mx-auto" id="loader-{{ $index }}">
                                    <i data-lucide="loader-2" class="w-4 h-4 mr-2 animate-spin"></i>
                                </span>

                                <div class="download-text w-full flex items-center gap-3" id="text-{{ $index }}">
                                    <div class="p-2 bg-white/20 rounded-lg">
                                        <i data-lucide="{{ $opt['i'] }}" class="w-4 h-4"></i>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-bold text-xs leading-none">{{ $opt['n'] }}</div>
                                        <div class="text-[9px] opacity-80 uppercase font-semibold mt-1">{{ $opt['s'] }}</div>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <dialog id="video_modal" class="modal">
        <div class="modal-box w-11/12 max-w-5xl p-0 bg-black overflow-hidden border border-white/10 relative">
            <form method="dialog">
                <button onclick="stopVideo()" class="btn btn-sm btn-circle absolute right-2 top-2 z-50 bg-black/50 border-0 text-white">✕</button>
            </form>
            <div class="aspect-video w-full" id="player_container">
                <iframe id="player_iframe" src="" class="w-full h-full" allowfullscreen allow="autoplay"></iframe>
            </div>
        </div>
    </dialog>

    <script>
        lucide.createIcons();

        function stopVideo() {
            const container = document.getElementById('player_container');
            container.innerHTML = '<iframe id="player_iframe" src="" class="w-full h-full" allowfullscreen allow="autoplay"></iframe>';
        }

        function handleAction(btn, id, finalUrl) {
            const driveId = "{{ $driveId }}";
            const adLink = "{{ $adLink }}";
            const workerUrl = "{{ $workerUrl ?? 'https://your-worker-name.workers.dev' }}";

            const loader = document.getElementById('loader-' + id);
            const text = document.getElementById('text-' + id);
            const iframe = document.getElementById('player_iframe');
            const modal = document.getElementById('video_modal');

            loader.classList.add('show');
            text.classList.add('hide');
            btn.style.pointerEvents = 'none';

            if (adLink && adLink !== "") { window.open(adLink, '_blank'); }

            setTimeout(() => {
                if (finalUrl === 'stream') {
                    iframe.src = `https://drive.google.com/file/d/${driveId}/preview`;
                    modal.showModal();
                    resetBtn(loader, text, btn);
                }
                else if (finalUrl === 'stream_hg') {
                    const proxyUrl = `${workerUrl}/?id=${driveId}`;
                    const container = document.getElementById('player_container');
                    container.innerHTML = `<video controls autoplay class="w-full h-full bg-black"><source src="${proxyUrl}" type="video/mp4"></video>`;
                    modal.showModal();
                    resetBtn(loader, text, btn);
                }
                else {
                    window.location.href = finalUrl;
                    setTimeout(() => resetBtn(loader, text, btn), 3000);
                }
            }, 1500);
        }

        function resetBtn(loader, text, btn) {
            loader.classList.remove('show');
            text.classList.remove('hide');
            btn.style.pointerEvents = 'auto';
        }
    </script>
</body>
</html> --}}

{{--
<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - Secure Cloud Storage</title>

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
        .premium-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
        }
        .btn-custom {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            width: 100%;
            max-width: 280px;
            margin: 0 auto;
        }
        .btn-custom:hover { transform: translateY(-2px); filter: brightness(1.1); }
        .processing { display: none; }
        .processing.show { display: inline-flex; }
        .download-text.hide { display: none; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .animate-spin { animation: spin 0.8s linear infinite; }
        :root { --plyr-color-main: #10b981; }


        /* Plyr কন্ট্রোল বার নিচে রাখার ফিক্স */
.plyr--video .plyr__controls {
    bottom: 0 !important;
    position: absolute !important;
    width: 100% !important;
}

/* প্লেয়ারের সাইজ এবং পজিশন ঠিক করার জন্য */
.plyr {
    height: 100% !important;
    width: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: flex-end !important;
}

/* ভিডিও ফ্রেমের ব্ল্যাক স্ক্রিন বা ওভারফ্লো ফিক্স */
#video_player {
    object-fit: contain !important;
}

    </style>
</head>
<body class="text-slate-200">

    <div class="navbar bg-slate-900/50 backdrop-blur-md sticky top-0 z-50 px-4 lg:px-20 border-b border-white/5">
        <div class="flex-1">
            <a class="text-xl font-extrabold tracking-tighter text-white flex items-center gap-2" href="/">
                <div class="p-2 bg-indigo-600 rounded-lg">
                    <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                </div>
                MOVIE-STREAM
            </a>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12">
        <div class="max-w-xl mx-auto">
            <div class="card premium-card shadow-3xl">
                <div class="card-body p-6">
                    <div class="text-center mb-8">
                        <h1 class="text-lg lg:text-xl font-bold text-white mb-4">{{ $movie->title }}</h1>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-[10px] font-medium">
                            <i data-lucide="hard-drive" class="w-3 h-3 text-indigo-400"></i> {{ $movie->file_size }}
                        </span>
                    </div>

                    <div class="flex flex-col items-center gap-3">
                        @php
                            // আপনার নতুন ক্লাউডফ্লেয়ার ওয়ার্কার লিঙ্ক এখানে দেওয়া হলো
                            $workerUrl = "https://shiny-wind-e5c1.shamratcomputer.workers.dev";

                            $options =[
                                ['n' => 'Streaming Online', 's' => 'Direct Preview', 'c' => 'bg-cyan-600', 'i' => 'play', 'url' => 'stream'],
                                ['n' => 'Streaming Proxy', 's' => 'Proxy Player', 'c' => 'bg-emerald-600', 'i' => 'monitor-play', 'url' => 'stream_hg'],
                                ['n' => 'Instant Download', 's' => 'Direct Link', 'c' => 'bg-rose-600', 'i' => 'zap', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download"],
                                ['n' => 'FAST CLOUD [FSL]', 's' => 'High Speed', 'c' => 'bg-indigo-600', 'i' => 'cloud-lightning', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download&authuser=0"],
                                ['n' => 'Cloud Resumable', 's' => 'Official Drive', 'c' => 'bg-amber-600', 'i' => 'layers', 'url' => "https://drive.google.com/uc?export=download&id=$driveId"],
                                ['n' => 'PixelDrain Mirror', 's' => 'Fastest Mirror', 'c' => 'bg-purple-600', 'i' => 'server', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download"],
                            ];
                        @endphp

                        @foreach($options as $index => $opt)
                            <button onclick="handleAction(this, '{{ $index }}', '{{ $opt['url'] }}')"
                                    class="btn-custom flex items-center p-3 rounded-xl {{ $opt['c'] }} text-white shadow-lg group">

                                <span class="processing items-center mx-auto" id="loader-{{ $index }}">
                                    <i data-lucide="loader-2" class="w-4 h-4 mr-2 animate-spin"></i>
                                </span>

                                <div class="download-text w-full flex items-center gap-3" id="text-{{ $index }}">
                                    <div class="p-2 bg-white/20 rounded-lg">
                                        <i data-lucide="{{ $opt['i'] }}" class="w-4 h-4"></i>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-bold text-xs leading-none">{{ $opt['n'] }}</div>
                                        <div class="text-[9px] opacity-80 uppercase font-semibold mt-1">{{ $opt['s'] }}</div>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <dialog id="video_modal" class="modal">
        <div class="modal-box w-11/12 max-w-5xl p-0 bg-black overflow-hidden border border-white/10 relative">
            <form method="dialog">
                <button onclick="stopVideo()" class="btn btn-sm btn-circle absolute right-2 top-2 z-50 bg-black/50 border-0 text-white">✕</button>
            </form>
            <div class="aspect-video w-full" id="player_container"></div>
        </div>
    </dialog>

    <script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
    <script>
        lucide.createIcons();
        let plyr_player;

        function stopVideo() {
            if (plyr_player) {
                plyr_player.destroy();
            }
            document.getElementById('player_container').innerHTML = '';
        }

        function handleAction(btn, id, finalUrl) {
            const driveId = "{{ $driveId }}";
            const adLink = "{{ $adLink }}";
            const workerUrl = "{{ $workerUrl }}"; // PHP থেকে পাওয়া ওয়ার্কার URL

            const loader = document.getElementById('loader-' + id);
            const text = document.getElementById('text-' + id);
            const container = document.getElementById('player_container');
            const modal = document.getElementById('video_modal');

            loader.classList.add('show');
            text.classList.add('hide');
            btn.style.pointerEvents = 'none';

            if (adLink && adLink !== "") { window.open(adLink, '_blank'); }

            setTimeout(() => {
                if (finalUrl === 'stream') {
                    container.innerHTML = `<iframe src="https://drive.google.com/file/d/${driveId}/preview" class="w-full h-full" allowfullscreen allow="autoplay"></iframe>`;
                    modal.showModal();
                    resetBtn(loader, text, btn);
                }
                else if (finalUrl === 'stream_hg') {
                    // প্রক্সি লিঙ্ক জেনারেট করা হচ্ছে
                    const proxyUrl = `${workerUrl}/?id=${driveId}`;

                    container.innerHTML = `
                        <video id="video_player" playsinline controls class="w-full h-full">
                            <source src="${proxyUrl}" type="video/mp4">
                        </video>`;

                    modal.showModal();

                    // Plyr প্লেয়ার ইনিশিয়ালাইজেশন
                    plyr_player = new Plyr('#video_player', {
                        title: '{{ $movie->title }}',
                        autoplay: true,
                        hideControls: false
                    });

                    resetBtn(loader, text, btn);
                }
                else {
                    window.location.href = finalUrl;
                    setTimeout(() => resetBtn(loader, text, btn), 3000);
                }
            }, 1500);
        }

        function resetBtn(loader, text, btn) {
            loader.classList.remove('show');
            text.classList.remove('hide');
            btn.style.pointerEvents = 'auto';
        }

plyr_player = new Plyr('#video_player', {
    title: '{{ $movie->title }}',
    autoplay: true,
    invertTime: false, // সময় উল্টা দেখালে এটি ঠিক করবে
    hideControls: true, // মাউস সরালে কন্ট্রোল লুকাতে সাহায্য করবে
});

    </script>
</body>
</html> --}}


<!DOCTYPE html>
<html lang="en" data-theme="dark" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- <title>{{ $movie->title }} - Secure Cloud Storage</title> --}}

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0b0f1a;
            background-image: radial-gradient(circle at top right, #1e293b, transparent),
                              radial-gradient(circle at bottom left, #0f172a, transparent);
            min-height: 100vh;
        }
        .premium-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
        }
        .btn-custom {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            width: 100%;
            max-width: 280px;
            margin: 0 auto;
        }
        .btn-custom:hover { transform: translateY(-2px); filter: brightness(1.1); }
        .processing { display: none; }
        .processing.show { display: inline-flex; }
        .download-text.hide { display: none; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .animate-spin { animation: spin 0.8s linear infinite; }
    </style>
</head>
<body class="text-slate-200">

    <div class="navbar bg-slate-900/50 backdrop-blur-md sticky top-0 z-50 px-4 lg:px-20 border-b border-white/5">
        <div class="flex-1 max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <a class="text-xl font-extrabold tracking-tighter text-white flex items-center gap-2" href="/">
                <div class="p-2 bg-indigo-600 rounded-lg">
                    <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                </div>
                MOVIE-STREAM
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-400">
            </div>
            @if (session('is_admin'))
            <a href="/admin" class="text-xs bg-white/5 hover:bg-white/10 px-4 py-2 rounded-full border border-white/10 transition">
                Dashboard
            </a>

            @else
            <a href="/admin/login" class="text-xs bg-white/5 hover:bg-white/10 px-4 py-2 rounded-full border border-white/10 transition">
                Login
            </a>

            @endif
        </div>
    </div>

    <div class="container mx-auto px-4 py-12">
        <div class="max-w-xl mx-auto">
            <div class="card premium-card shadow-3xl">
                <div class="card-body p-6">
                    <div class="text-center mb-8">
                        <h1 class="text-lg lg:text-xl font-bold text-white mb-4">{{ $movie->title }}</h1>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-[10px] font-medium">
                            <i data-lucide="hard-drive" class="w-3 h-3 text-indigo-400"></i> {{ $movie->file_size }}
                        </span>
                    </div>

                    <div class="flex flex-col items-center gap-3">
                        @php
                            $options =[
                                ['n' => 'Streaming Online', 's' => 'Direct Preview', 'c' => 'bg-cyan-600', 'i' => 'play', 'url' => 'stream'],
                                ['n' => 'Streaming Proxy', 's' => 'Proxy Player', 'c' => 'bg-emerald-600', 'i' => 'monitor-play', 'url' => 'stream_hg'],
                                ['n' => 'Instant Download', 's' => 'Direct Link', 'c' => 'bg-rose-600', 'i' => 'zap', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download"],
                                ['n' => 'FAST CLOUD [FSL]', 's' => 'High Speed', 'c' => 'bg-indigo-600', 'i' => 'cloud-lightning', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download&authuser=0"],
                                ['n' => 'Cloud Resumable', 's' => 'Official Drive', 'c' => 'bg-amber-600', 'i' => 'layers', 'url' => "https://drive.google.com/uc?export=download&id=$driveId"],
                                ['n' => 'PixelDrain Mirror', 's' => 'Fastest Mirror', 'c' => 'bg-purple-600', 'i' => 'server', 'url' => "https://drive.usercontent.google.com/download?id=$driveId&export=download"],
                            ];
                        @endphp

                        @foreach($options as $index => $opt)
                            <button onclick="handleAction(this, '{{ $index }}', '{{ $opt['url'] }}')"
                                    class="btn-custom flex items-center p-3 rounded-xl {{ $opt['c'] }} text-white shadow-lg group">

                                <span class="processing items-center mx-auto" id="loader-{{ $index }}">
                                    <i data-lucide="loader-2" class="w-4 h-4 mr-2 animate-spin"></i>
                                </span>

                                <div class="download-text w-full flex items-center gap-3" id="text-{{ $index }}">
                                    <div class="p-2 bg-white/20 rounded-lg">
                                        <i data-lucide="{{ $opt['i'] }}" class="w-4 h-4"></i>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-bold text-xs leading-none">{{ $opt['n'] }}</div>
                                        <div class="text-[9px] opacity-80 uppercase font-semibold mt-1">{{ $opt['s'] }}</div>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function handleAction(btn, id, finalUrl) {
            const driveId = "{{ $driveId }}";
            const adLink = "https://your-ad-link.com"; // আপনার অ্যাড লিঙ্ক এখানে বসান
            const movieTitle = encodeURIComponent("{{ $movie->title }}");

            const loader = document.getElementById('loader-' + id);
            const text = document.getElementById('text-' + id);

            loader.classList.add('show');
            text.classList.add('hide');
            btn.style.pointerEvents = 'none';

            // ১. নতুন ট্যাবে অ্যাড ওপেন হবে
            if (adLink && adLink !== "") {
                window.open(adLink, '_blank');
            }

            // ২. ১.৫ সেকেন্ড পর প্লেয়ার পেজে রিডাইরেক্ট হবে
            setTimeout(() => {
                if (finalUrl === 'stream' || finalUrl === 'stream_hg') {
                    // এটি আপনাকে নতুন পেজে নিয়ে যাবে
                    window.location.href = `/video-player/${driveId}/${finalUrl}?title=${movieTitle}`;
                }
                else {
                    window.location.href = finalUrl;
                    setTimeout(() => resetBtn(loader, text, btn), 3000);
                }
            }, 1500);
        }

        function resetBtn(loader, text, btn) {
            loader.classList.remove('show');
            text.classList.remove('hide');
            btn.style.pointerEvents = 'auto';
        }
    </script>
</body>
</html>
