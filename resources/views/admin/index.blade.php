<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Movie Link Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .glass-card { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .custom-input { background: #0f172a; border: 1px solid #334155; color: white; transition: all 0.3s; }
        .custom-input:focus { border-color: #38bdf8; outline: none; box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.2); }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <header class="flex justify-between items-center mb-8 bg-slate-800/50 p-6 rounded-2xl border border-slate-700">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">Admin Dashboard</h1>
                <p class="text-slate-400 text-sm">Manage your movie links efficiently</p>
            </div>
            <a href="{{ route('admin.logout') }}" class="px-5 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg hover:bg-red-500 hover:text-white transition-all duration-300">
                Logout
            </a>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-1 space-y-6">
                <div class="glass-card p-6 rounded-2xl">
                    <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <span class="w-2 h-6 bg-red-500 rounded-full"></span>
                        Update Adsterra Link
                    </h4>
                    <form action="{{ route('admin.updateAd') }}" method="POST">
                        @csrf
                        <div class="space-y-3">
                            <input type="url" name="ad_link" value="{{ $adLink ?? '' }}"
                                   class="custom-input w-full p-3 rounded-xl text-sm" placeholder="Paste Adsterra Link">
                            <button class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-xl transition-all shadow-lg shadow-red-900/20">
                                Update Link
                            </button>
                        </div>
                    </form>
                </div>

                <div class="glass-card p-6 rounded-2xl">
                    <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <span class="w-2 h-6 bg-blue-500 rounded-full"></span>
                        Add New Movie
                    </h4>

                    @if(session('success'))
                        <div class="mb-4 p-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-lg text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase mb-1 ml-1">Movie Title</label>
                            <input type="text" value="-" style="display: none;" name="title" class="custom-input w-full p-3 rounded-xl" placeholder="e.g. Inception" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase mb-1 ml-1">Google Drive Link</label>
                            <input type="url" name="drive_link" class="custom-input w-full p-3 rounded-xl text-sm" placeholder="https://drive.google.com/..." style="height: 100px" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase mb-1 ml-1">Description</label>
                            <textarea name="description" style="display: none;" rows="3" class="custom-input w-full p-3 rounded-xl" placeholder="Optional movie info"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold py-3 rounded-xl transition-all shadow-xl shadow-blue-900/20">
                            Generate & Save
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="glass-card rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-slate-700 flex flex-col md:flex-row justify-between items-center gap-4">
                        <h4 class="text-lg font-semibold">Registered Movies</h4>

                        <div class="relative w-full md:w-64">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </span>
                            <input type="text" id="movieSearch" onkeyup="filterMovies()"
                                class="custom-input w-full pl-10 p-2.5 rounded-xl text-sm"
                                placeholder="Search by title...">
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800/50">
                                    <th class="p-4 text-xs font-semibold text-slate-400 uppercase">Movie Details</th>
                                    <th class="p-4 text-xs font-semibold text-slate-400 uppercase">Shareable Link</th>
                                    <th class="p-4 text-xs font-semibold text-slate-400 uppercase text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="movieTableBody" class="divide-y divide-slate-700">
                                @foreach($movies as $movie)
                                <tr class="movie-row hover:bg-slate-800/30 transition-colors">
                                    <td class="p-4">
                                        <div class="font-medium text-slate-200 movie-title">{{ $movie->title }}</div>
                                        <div class="text-xs text-slate-500 truncate w-30">{{ $movie->description }}</div>
                                    </td>
                                    {{-- <td class="p-4">
                                        <div class="flex items-center gap-2">
                                            <input type="text" readonly value="{{ url('/play/'.$movie->slug) }}"
                                                   class="bg-slate-900 border border-slate-700 text-xs p-2 rounded w-full text-blue-400">
                                        </div>
                                    </td> --}}
                                    <td class="p-4">
                                        <div class="flex flex-col gap-3 min-w-[150px]">
                                            <input type="hidden" id="link-{{ $movie->id }}" value="{{ url('/play/'.$movie->slug) }}">

                                            <button onclick="copyLink('link-{{ $movie->id }}', this)"
                                                    class="flex items-center justify-center gap-2 w-full py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl transition-all shadow-lg shadow-blue-900/20 active:scale-95 relative group">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                                </svg>
                                                <span class="font-semibold text-sm">Copy Link</span>

                                                <span class="absolute -top-10 bg-emerald-500 text-white text-[10px] py-1 px-3 rounded-full opacity-0 transition-opacity pointer-events-none tooltip-text shadow-xl">
                                                    Copied!
                                                </span>
                                            </button>

                                            <a href="{{ url('/play/'.$movie->slug) }}" target="_blank"
                                            class="flex items-center justify-center gap-2 w-full py-3 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-all border border-slate-600 active:scale-95">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                                    <polyline points="15 3 21 3 21 9"></polyline>
                                                    <line x1="10" y1="14" x2="21" y2="3"></line>
                                                </svg>
                                                <span class="font-semibold text-sm">View Link</span>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="p-4 text-center">
                                        <form action="{{ route('admin.destroy', $movie->id) }}" method="POST" onsubmit="return confirm('Delete this movie?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2 text-slate-400 hover:text-red-500 transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>



<script>
    function copyLink(inputId, button) {
        const copyText = document.getElementById(inputId).value;

        navigator.clipboard.writeText(copyText).then(() => {
            // বাটনের ভেতরের টুলেটিপ সিলেক্ট করা
            const tooltip = button.querySelector('.tooltip-text');

            // টুলেটিপ দেখানো
            tooltip.style.opacity = '1';

            // বাটন কালার ক্ষণস্থায়ী পরিবর্তন (Optional)
            const originalBg = button.style.backgroundColor;
            button.classList.replace('bg-blue-600', 'bg-emerald-600');

            setTimeout(() => {
                tooltip.style.opacity = '0';
                button.classList.replace('bg-emerald-600', 'bg-blue-600');
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }

    function filterMovies() {
        // ইনপুট এবং টেবিল বডি ধরা
        let input = document.getElementById('movieSearch').value.toLowerCase();
        let rows = document.querySelectorAll('.movie-row');

        rows.forEach(row => {
            // মুভির টাইটেলটি বের করা
            let title = row.querySelector('.movie-title').textContent.toLowerCase();

            // যদি টাইটেল সার্চ ইনপুটের সাথে মেলে তবে দেখাবে, নয়তো হাইড করবে
            if (title.includes(input)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
</script>


</body>
</html>
