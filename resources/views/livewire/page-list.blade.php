<div class="min-h-screen bg-[#0f1117]">
    {{-- Header --}}
    <header class="border-b border-white/10 bg-[#1a1d27]/80 backdrop-blur-xl sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-violet-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-semibold text-white">Page Builder</h1>
                    <p class="text-xs text-white/40">Visual drag-drop editor</p>
                </div>
            </div>
            <a href="{{ route('builder.create') }}"
               class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-lg shadow-violet-500/25 hover:shadow-violet-500/40 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                New Page
            </a>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 py-8">
        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 px-4 py-3 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-400 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="flex flex-col sm:flex-row gap-3 mb-8">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Search pages..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white/5 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-white/30 text-sm outline-none transition-colors"
                >
            </div>
            <select wire:model.live="statusFilter"
                    class="px-4 py-2.5 bg-white/5 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white text-sm outline-none transition-colors cursor-pointer">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            @php
                $total = \App\Models\Page::count();
                $published = \App\Models\Page::where('status','published')->count();
                $draft = \App\Models\Page::where('status','draft')->count();
            @endphp
            <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                <p class="text-2xl font-bold text-white">{{ $total }}</p>
                <p class="text-xs text-white/40 mt-0.5">Total Pages</p>
            </div>
            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-2xl p-4">
                <p class="text-2xl font-bold text-emerald-400">{{ $published }}</p>
                <p class="text-xs text-emerald-400/60 mt-0.5">Published</p>
            </div>
            <div class="bg-amber-500/10 border border-amber-500/20 rounded-2xl p-4">
                <p class="text-2xl font-bold text-amber-400">{{ $draft }}</p>
                <p class="text-xs text-amber-400/60 mt-0.5">Draft</p>
            </div>
            <div class="bg-violet-500/10 border border-violet-500/20 rounded-2xl p-4">
                <p class="text-2xl font-bold text-violet-400">{{ \App\Models\PageMedia::count() }}</p>
                <p class="text-xs text-violet-400/60 mt-0.5">Media Files</p>
            </div>
        </div>

        {{-- Pages Grid --}}
        @if($pages->isEmpty())
            <div class="flex flex-col items-center justify-center py-24 text-center">
                <div class="w-20 h-20 rounded-3xl bg-white/5 border border-white/10 flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-white/60 font-medium mb-1">No pages yet</h3>
                <p class="text-white/30 text-sm mb-6">Start building your first page</p>
                <a href="{{ route('builder.create') }}"
                   class="px-5 py-2.5 bg-violet-600 hover:bg-violet-500 text-white text-sm font-medium rounded-xl transition-colors">
                    Create First Page
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($pages as $page)
                    <div class="group relative bg-white/5 border border-white/10 hover:border-white/20 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-black/50">
                        {{-- Thumbnail / Preview --}}
                        <div class="relative aspect-video bg-gradient-to-br from-[#1e2130] to-[#252838] overflow-hidden">
                            @if($page->thumbnail)
                                <img src="{{ $page->thumbnail }}" alt="{{ $page->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-2">
                                            <svg class="w-6 h-6 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                                            </svg>
                                        </div>
                                        <p class="text-white/20 text-xs">No preview</p>
                                    </div>
                                </div>
                            @endif
                            {{-- Hover overlay --}}
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                                <a href="{{ route('builder.edit', $page) }}"
                                   class="w-10 h-10 rounded-xl bg-violet-600 hover:bg-violet-500 flex items-center justify-center transition-colors shadow-lg"
                                   title="Edit">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('page.preview', $page) }}" target="_blank"
                                   class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors"
                                   title="Preview">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <button wire:click="confirmDelete({{ $page->id }})"
                                        class="w-10 h-10 rounded-xl bg-red-500/20 hover:bg-red-500/40 flex items-center justify-center transition-colors"
                                        title="Delete">
                                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-2 mb-1">
                                <h3 class="font-medium text-white text-sm truncate">{{ $page->name }}</h3>
                                <button wire:click="toggleStatus({{ $page->id }})"
                                        class="flex-shrink-0 px-2 py-0.5 rounded-full text-xs font-medium transition-colors {{ $page->status === 'published' ? 'bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30' : 'bg-amber-500/20 text-amber-400 hover:bg-amber-500/30' }}">
                                    {{ ucfirst($page->status) }}
                                </button>
                            </div>
                            <p class="text-white/30 text-xs truncate">/{{ $page->slug }}</p>
                            <p class="text-white/20 text-xs mt-2">{{ $page->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $pages->links() }}
            </div>
        @endif
    </div>

    {{-- Delete Confirm Modal --}}
    @if($deletingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" wire:click.self="cancelDelete">
            <div class="bg-[#1a1d27] border border-white/10 rounded-2xl p-6 w-full max-w-sm shadow-2xl">
                <div class="w-12 h-12 rounded-2xl bg-red-500/20 border border-red-500/30 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.07 16.5C2.3 17.333 3.262 19 4.802 19z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold text-center mb-1">Delete Page?</h3>
                <p class="text-white/40 text-sm text-center mb-6">This action cannot be undone. The page will be permanently deleted.</p>
                <div class="flex gap-3">
                    <button wire:click="cancelDelete" class="flex-1 px-4 py-2.5 bg-white/5 hover:bg-white/10 text-white text-sm font-medium rounded-xl transition-colors">
                        Cancel
                    </button>
                    <button wire:click="delete" class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-500 text-white text-sm font-medium rounded-xl transition-colors">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
