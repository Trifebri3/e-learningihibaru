@extends('peserta.layouts.app')

@section('title', 'Materi: ' . $material->title)

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6">
        <a href="{{ route('participant.classes.show', $courseClass->id) }}"
           class="text-sm font-bold text-slate-600 hover:text-slate-900 inline-flex items-center gap-1 transition">
            &larr; Kembali ke Kelas: {{ $courseClass->title }}
        </a>
    </div>

    <div class="bg-slate-900 rounded-3xl p-8 md:p-12 shadow-xl mb-8 text-white relative overflow-hidden">
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xs bg-blue-500/20 text-blue-300 font-extrabold px-3 py-1 rounded-full border border-blue-500/30">
                    📖 Modul {{ $material->order_number }}
                </span>
                @if($material->is_mandatory)
                    <span class="text-xs bg-red-500/20 text-red-300 font-extrabold px-3 py-1 rounded-full border border-red-500/30 animate-pulse">
                        Wajib Dipelajari
                    </span>
                @endif
            </div>

            <h1 class="text-3xl md:text-4xl font-black mb-3">{{ $material->title }}</h1>

            @if($material->brief_summary)
                <p class="text-slate-300 text-sm md:text-base max-w-3xl leading-relaxed">
                    {{ $material->brief_summary }}
                </p>
            @endif
        </div>

        <div class="absolute right-0 bottom-0 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl -mr-20 -mb-20"></div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm space-y-8">
        @foreach($material->content_blocks as $block)
            <div class="block-container border-b border-slate-100 pb-6 last:border-0 last:pb-0">

                @if($block['type'] === 'text')
                    <div class="prose max-w-none text-slate-800 leading-relaxed text-sm md:text-base">
                        {!! $block['content'] !!}
                    </div>

                @elseif($block['type'] === 'subtitle' || $block['type'] === 'sub_title')
                    <h2 class="text-xl font-bold text-slate-900 mt-6 mb-3 first:mt-0">
                        {{ $block['content'] }}
                    </h2>

                @elseif($block['type'] === 'youtube')
                    @php
                        $youtubeId = null;
                        if (isset($block['url']) && preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $block['url'], $match)) {
                            $youtubeId = $match[1];
                        }
                    @endphp

                    <div class="space-y-2">
                        @if($youtubeId)
                            <div class="flex items-center justify-between bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm">
                                <span class="text-xs font-bold text-slate-700">📺 Video YouTube Wajib</span>
                                <div id="status-yt-{{ $youtubeId }}" class="text-xs shrink-0">
                                    <span class="bg-amber-50 text-amber-700 border border-amber-200 font-bold px-2 py-0.5 rounded-md">Wajib ditonton sampai selesai</span>
                                </div>
                            </div>
                            <div class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-md border border-slate-200 bg-slate-900 group">
                                <div id="player-yt-{{ $youtubeId }}" class="yt-player-placeholder absolute inset-0 w-full h-full" data-videoid="{{ $youtubeId }}"></div>
                                <!-- Lapisan Transparan (Glass Screen Overlay) -->
                                <div class="absolute inset-0 z-20 cursor-pointer bg-black/0 flex items-center justify-center transition-all duration-300 yt-overlay" id="overlay-yt-{{ $youtubeId }}" data-playerid="player-yt-{{ $youtubeId }}">
                                    <!-- Centered Play Icon Overlay on Hover -->
                                    <div class="w-14 h-14 rounded-full bg-slate-900/80 hover:bg-slate-900/90 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all scale-90 group-hover:scale-100 shadow-lg border border-white/20">
                                        <span class="text-xl ml-1 play-icon">▶</span>
                                        <span class="text-xl pause-icon hidden">❚❚</span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700">📺 Tonton Video YouTube:</span>
                                <a href="{{ $block['url'] ?? '#' }}"
                                   target="_blank"
                                   class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                    Buka YouTube
                                </a>
                            </div>
                        @endif
                    </div>

                @elseif($block['type'] === 'video')
                    <div class="space-y-2">
                        <div class="flex items-center justify-between bg-slate-50 border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm">
                            <span class="text-xs font-bold text-slate-700">📹 Video Lokal Wajib</span>
                            <div id="status-local-{{ $loop->index }}" class="text-xs shrink-0">
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 font-bold px-2 py-0.5 rounded-md">Wajib ditonton sampai selesai</span>
                            </div>
                        </div>
                        <div class="relative rounded-2xl overflow-hidden shadow-md bg-black border border-slate-200 group flex flex-col">
                            <video class="w-full local-video-element" id="player-local-{{ $loop->index }}" data-index="{{ $loop->index }}">
                                <source src="{{ asset('storage/' . $block['url']) }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutar video.
                            </video>
                            <!-- Lapisan Transparan (Glass Screen Overlay) -->
                            <div class="absolute inset-0 z-20 cursor-pointer bg-black/0 flex items-center justify-center transition-all duration-300 local-overlay" id="overlay-local-{{ $loop->index }}" data-videoid="player-local-{{ $loop->index }}">
                                <!-- Centered Play/Pause Icon Overlay on Hover -->
                                <div class="w-14 h-14 rounded-full bg-slate-900/80 hover:bg-slate-900/90 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all scale-90 group-hover:scale-100 shadow-lg border border-white/20">
                                    <span class="text-xl ml-1 play-icon">▶</span>
                                    <span class="text-xl pause-icon hidden">❚❚</span>
                                </div>
                            </div>
                            <!-- Custom Progress Bar (Non-interactive) -->
                            <div class="w-full bg-slate-800 h-1.5 z-30">
                                <div id="progress-bar-local-{{ $loop->index }}" class="bg-red-600 h-full w-0 transition-all duration-100"></div>
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'audio')
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">🎵</span>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">Audio Materi Pendukung</h4>
                                <p class="text-[10px] text-slate-500">Putar audio untuk mendengarkan penjelasan</p>
                            </div>
                        </div>
                        <audio controls class="w-full md:w-2/3">
                            <source src="{{ asset('storage/' . $block['url']) }}" type="audio/mpeg">
                            Browser Anda tidak mendukung pemutar audio.
                        </audio>
                    </div>

                @elseif($block['type'] === 'image')
                    <div class="space-y-3">
                        <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 flex justify-center p-2 shadow-sm">
                            <img src="{{ asset('storage/' . $block['url']) }}"
                                 class="max-h-[500px] object-contain rounded-xl"
                                 alt="Ilustrasi materi">
                        </div>
                        @if(isset($block['caption']) && !empty($block['caption']))
                            <p class="text-center text-xs text-slate-500 italic font-medium">
                                {{ $block['caption'] }}
                            </p>
                        @endif
                    </div>
                @elseif($block['type'] === 'link')
                    <div class="p-5 bg-indigo-50/50 border border-indigo-100 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl text-indigo-600 shrink-0">🔗</span>
                            <div>
                                <h4 class="text-xs font-extrabold text-slate-800">Tautan Pendukung</h4>
                                <div id="status-link-{{ $block['id'] }}" class="text-[10px] text-slate-500 font-semibold mt-0.5">
                                    <span class="bg-amber-50 text-amber-700 border border-amber-250 font-bold px-2 py-0.5 rounded-md text-[9px]">Wajib dibuka</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ $block['url'] }}"
                           target="_blank"
                           class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition shadow-md hover:shadow-lg inline-flex items-center gap-1.5 w-fit material-link-btn"
                           data-blockid="{{ $block['id'] }}">
                            {{ $block['label'] ?? 'Kunjungi Tautan' }}
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                @endif

            </div>
        @endforeach
    </div>

    <div class="mt-8 flex justify-center">
        <form action="{{ route('participant.materials.complete', $material->id) }}" method="POST" id="complete-form">
            @csrf
            <button type="submit"
                    id="btn-complete"
                    class="px-8 py-3 text-white font-extrabold rounded-xl shadow-lg transition-all {{ $isCompleted ? 'bg-slate-900 hover:bg-slate-800 active:scale-[0.98]' : 'bg-slate-400 cursor-not-allowed' }}"
                    {{ $isCompleted ? '' : 'disabled' }}>
                @if($isCompleted)
                    Selesai Membaca & Kembali
                @else
                    Selesai Membaca & Kembali (Tonton Video Terlebih Dahulu)
                @endif
            </button>
        </form>
    </div>

</div>

<script src="https://www.youtube.com/iframe_api"></script>
<script>
    let ytPlayers = {};
    let ytMaxTimeWatched = {};
    let ytIntervals = {};
    let finishedVideos = {};
    let isCompleted = {{ $isCompleted ? 'true' : 'false' }};
    let isScrolledToBottom = false;

    // Callback dari YouTube API
    function onYouTubeIframeAPIReady() {
        document.querySelectorAll('.yt-player-placeholder').forEach(function(el) {
            let videoId = el.dataset.videoid;
            let playerId = el.id;
            
            ytMaxTimeWatched[playerId] = 0;
            
            ytPlayers[playerId] = new YT.Player(playerId, {
                videoId: videoId,
                playerVars: {
                    'controls': 1,
                    'rel': 0,
                    'disablekb': 1 // Nonaktifkan keyboard
                },
                events: {
                    'onStateChange': function(event) {
                        onPlayerStateChange(playerId, event);
                    }
                }
            });
        });

        // Event handler klik overlay YouTube untuk Play/Pause
        document.querySelectorAll('.yt-overlay').forEach(function(overlay) {
            overlay.addEventListener('click', function() {
                let playerId = overlay.dataset.playerid;
                let player = ytPlayers[playerId];
                if (!player || typeof player.getPlayerState !== 'function') return;
                
                let state = player.getPlayerState();
                if (state === YT.PlayerState.PLAYING) {
                    player.pauseVideo();
                } else {
                    player.playVideo();
                }
            });
        });
    }

    function onPlayerStateChange(playerId, event) {
        let overlay = document.getElementById('overlay-' + playerId.replace('player-', ''));
        if (overlay) {
            let playIcon = overlay.querySelector('.play-icon');
            let pauseIcon = overlay.querySelector('.pause-icon');
            
            if (event.data === YT.PlayerState.PLAYING) {
                if (playIcon) playIcon.classList.add('hidden');
                if (pauseIcon) pauseIcon.classList.remove('hidden');
                startTrackingYt(playerId);
            } else {
                if (playIcon) playIcon.classList.remove('hidden');
                if (pauseIcon) pauseIcon.classList.add('hidden');
                stopTrackingYt(playerId);
            }
        }

        if (event.data === YT.PlayerState.ENDED) {
            markItemAsFinished('yt-' + playerId, 'status-yt-' + playerId.replace('player-yt-', ''));
        }
    }

    function startTrackingYt(playerId) {
        if (ytIntervals[playerId]) return;
        
        ytIntervals[playerId] = setInterval(function() {
            let player = ytPlayers[playerId];
            if (!player || typeof player.getCurrentTime !== 'function') return;
            
            let currentTime = player.getCurrentTime();
            let maxTime = ytMaxTimeWatched[playerId];
            
            // Cek jika user mencoba melompati video (maju lebih dari 2.5 detik)
            if (currentTime > maxTime + 2.5) {
                player.seekTo(maxTime, true);
            } else {
                if (currentTime > maxTime) {
                    ytMaxTimeWatched[playerId] = currentTime;
                }
            }
            
            // Tandai selesai jika video sudah ditonton sampai akhir (sisa <= 3 detik)
            let duration = player.getDuration();
            if (duration > 0 && ytMaxTimeWatched[playerId] >= duration - 3) {
                markItemAsFinished('yt-' + playerId, 'status-yt-' + playerId.replace('player-yt-', ''));
            }
        }, 300);
    }

    function stopTrackingYt(playerId) {
        if (ytIntervals[playerId]) {
            clearInterval(ytIntervals[playerId]);
            ytIntervals[playerId] = null;
        }
    }

    // TANDAI ITEM SEBAGAI SELESAI
    function markItemAsFinished(itemKey, statusElementId) {
        if (finishedVideos[itemKey]) return;
        finishedVideos[itemKey] = true;
        
        let statusEl = document.getElementById(statusElementId);
        if (statusEl) {
            let text = itemKey.startsWith('link-') ? '✓ Terbuka' : '✓ Selesai Ditonton';
            statusEl.innerHTML = `<span class="bg-emerald-50 text-emerald-700 border border-emerald-250 font-bold px-2.5 py-0.5 rounded-md flex items-center gap-1">${text}</span>`;
        }
        
        checkAllProgress();
    }

    // CEK APAKAH SEMUA ELEMEN SELESAI DITINJAU
    function checkAllProgress() {
        if (isCompleted) {
            enableCompleteButton();
            return;
        }
        
        let allFinished = true;
        
        // 1. Cek YouTube
        document.querySelectorAll('.yt-player-placeholder').forEach(function(el) {
            let playerId = el.id;
            if (!finishedVideos['yt-' + playerId]) {
                allFinished = false;
            }
        });
        
        // 2. Cek Video Lokal
        document.querySelectorAll('.local-video-element').forEach(function(el) {
            let idx = el.dataset.index;
            if (!finishedVideos['local-' + idx]) {
                allFinished = false;
            }
        });

        // 3. Cek Tautan / Link
        document.querySelectorAll('.material-link-btn').forEach(function(el) {
            let blockId = el.dataset.blockid;
            if (!finishedVideos['link-' + blockId]) {
                allFinished = false;
            }
        });

        // 4. Cek Scroll ke Bawah (Baca semua teks/gambar)
        if (!isScrolledToBottom) {
            allFinished = false;
        }
        
        if (allFinished) {
            enableCompleteButton();
        } else {
            updateCompleteButtonText();
        }
    }

    function enableCompleteButton() {
        let btn = document.getElementById('btn-complete');
        if (btn) {
            btn.disabled = false;
            btn.classList.remove('bg-slate-400', 'cursor-not-allowed');
            btn.classList.add('bg-slate-900', 'hover:bg-slate-800', 'active:scale-[0.98]');
            btn.innerHTML = 'Selesai Membaca & Kembali';
        }
    }

    function updateCompleteButtonText() {
        let btn = document.getElementById('btn-complete');
        if (!btn || !btn.disabled) return;
        
        let missingYt = false;
        document.querySelectorAll('.yt-player-placeholder').forEach(function(el) {
            if (!finishedVideos['yt-' + el.id]) missingYt = true;
        });
        
        let missingLocal = false;
        document.querySelectorAll('.local-video-element').forEach(function(el) {
            if (!finishedVideos['local-' + el.dataset.index]) missingLocal = true;
        });
        
        let missingLink = false;
        document.querySelectorAll('.material-link-btn').forEach(function(el) {
            if (!finishedVideos['link-' + el.dataset.blockid]) missingLink = true;
        });
        
        if (missingYt || missingLocal) {
            btn.innerHTML = 'Selesai Membaca & Kembali (Tonton Video Terlebih Dahulu)';
        } else if (missingLink) {
            btn.innerHTML = 'Selesai Membaca & Kembali (Buka Link Terlebih Dahulu)';
        } else if (!isScrolledToBottom) {
            btn.innerHTML = 'Selesai Membaca & Kembali (Scroll ke Bawah untuk Membaca Semua)';
        } else {
            btn.innerHTML = 'Selesai Membaca & Kembali';
        }
    }

    // Cek tinggi halaman dan offset scroll
    function checkScroll() {
        if (isScrolledToBottom) return;
        
        let scrollHeight = document.documentElement.scrollHeight;
        let clientHeight = document.documentElement.clientHeight;
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Jika halaman tidak bisa di-scroll (pendek) atau jika sudah scroll sampai bawah (toleransi 100px)
        if (scrollHeight <= clientHeight + 100 || (scrollTop + clientHeight >= scrollHeight - 100)) {
            isScrolledToBottom = true;
            checkAllProgress();
        }
    }

    // LOGIKA VIDEO LOKAL & BINDINGS LAINNYA
    document.addEventListener('DOMContentLoaded', function() {
        // Jalankan pengecekan scroll saat pertama kali load
        checkScroll();
        window.addEventListener('scroll', checkScroll);
        window.addEventListener('resize', checkScroll);

        // Bind click handler untuk link tracking
        document.querySelectorAll('.material-link-btn').forEach(function(btn) {
            let blockId = btn.dataset.blockid;
            btn.addEventListener('click', function() {
                markItemAsFinished('link-' + blockId, 'status-link-' + blockId);
            });
        });
        
        document.querySelectorAll('.local-overlay').forEach(function(overlay) {
            let videoId = overlay.dataset.videoid;
            let video = document.getElementById(videoId);
            let idx = video.dataset.index;
            let videoKey = 'local-' + idx;
            let statusId = 'status-local-' + idx;
            let progressBar = document.getElementById('progress-bar-local-' + idx);
            let playIcon = overlay.querySelector('.play-icon');
            let pauseIcon = overlay.querySelector('.pause-icon');
            let maxLocalTime = 0;

            overlay.addEventListener('click', function() {
                if (video.paused) {
                    video.play();
                    if (playIcon) playIcon.classList.add('hidden');
                    if (pauseIcon) pauseIcon.classList.remove('hidden');
                } else {
                    video.pause();
                    if (playIcon) playIcon.classList.remove('hidden');
                    if (pauseIcon) pauseIcon.classList.add('hidden');
                }
            });

            video.addEventListener('timeupdate', function() {
                if (!video.seeking) {
                    if (video.currentTime > maxLocalTime) {
                        maxLocalTime = video.currentTime;
                    }
                }
                
                // Update progress bar kustom
                if (video.duration > 0) {
                    let pct = (video.currentTime / video.duration) * 100;
                    if (progressBar) progressBar.style.width = pct + '%';
                }
            });

            video.addEventListener('seeking', function() {
                if (video.currentTime > maxLocalTime + 2.5) {
                    video.currentTime = maxLocalTime;
                }
            });

            video.addEventListener('ended', function() {
                if (playIcon) playIcon.classList.remove('hidden');
                if (pauseIcon) pauseIcon.classList.add('hidden');
                markItemAsFinished(videoKey, statusId);
            });
        });
    });
</script>

</div>
@endsection
