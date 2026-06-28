<div
    x-data="pageBuilderApp({
        pageId: @js($pageId),
        initialHtml: @js($html),
        initialCss: @js($css),
        initialJs: @js($js),
        initialGjsData: @js($gjsData),
    })"
    x-init="init()"
    class="flex flex-col h-screen bg-[#0f1117] overflow-hidden"
    @keydown.ctrl.s.window.prevent="save()"
    @keydown.meta.s.window.prevent="save()"
>
    {{-- ===== TOP NAVBAR ===== --}}
    <nav class="flex-shrink-0 flex items-center justify-between px-4 h-14 border-b border-white/10 bg-[#1a1d27] z-50">
        {{-- Left: Logo + Page Title --}}
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('pages.index') }}" class="flex-shrink-0 flex items-center gap-2 text-white/60 hover:text-white transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="hidden sm:inline">Pages</span>
            </a>
            <div class="w-px h-5 bg-white/10 flex-shrink-0"></div>
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-7 h-7 flex-shrink-0 rounded-lg bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                </div>
                <input
                    wire:model="name"
                    x-on:change="$wire.updatedName($event.target.value)"
                    type="text"
                    placeholder="Untitled Page"
                    class="bg-transparent text-white text-sm font-medium placeholder-white/30 outline-none border-b border-transparent focus:border-violet-500 py-0.5 min-w-0 w-40 sm:w-64 transition-colors"
                >
            </div>
        </div>

        {{-- Center: View Controls --}}
        <div class="flex items-center gap-1 bg-white/5 border border-white/10 rounded-xl p-1">
            <button @click="setDevice('desktop')"
                    :class="device === 'desktop' ? 'bg-violet-600 text-white shadow-lg shadow-violet-500/25' : 'text-white/40 hover:text-white/70'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="hidden sm:inline">Desktop</span>
            </button>
            <button @click="setDevice('tablet')"
                    :class="device === 'tablet' ? 'bg-violet-600 text-white shadow-lg shadow-violet-500/25' : 'text-white/40 hover:text-white/70'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span class="hidden sm:inline">Tablet</span>
            </button>
            <button @click="setDevice('mobile')"
                    :class="device === 'mobile' ? 'bg-violet-600 text-white shadow-lg shadow-violet-500/25' : 'text-white/40 hover:text-white/70'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-all flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span class="hidden sm:inline">Mobile</span>
            </button>
        </div>

        {{-- Right: Actions --}}
        <div class="flex items-center gap-2">
            {{-- Undo/Redo --}}
            <button @click="undo()" class="w-8 h-8 flex items-center justify-center rounded-lg text-white/40 hover:text-white/80 hover:bg-white/5 transition-all" title="Undo (Ctrl+Z)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                </svg>
            </button>
            <button @click="redo()" class="w-8 h-8 flex items-center justify-center rounded-lg text-white/40 hover:text-white/80 hover:bg-white/5 transition-all" title="Redo (Ctrl+Y)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a8 8 0 00-8 8v2m18-10l-6 6m6-6l-6-6"/>
                </svg>
            </button>

            <div class="w-px h-5 bg-white/10"></div>

            {{-- Preview --}}
            @if($pageId)
                <a href="{{ route('page.preview', $page ?? $pageId) }}" target="_blank"
                   class="flex items-center gap-1.5 px-3 py-1.5 bg-white/5 hover:bg-white/10 border border-white/10 text-white/70 hover:text-white text-xs font-medium rounded-xl transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Preview
                </a>
            @endif
            {{-- Export HTML --}}
            <button @click="exportHtmlFile()"
                    class="flex items-center gap-1.5 px-3 py-1.5 bg-white/5 hover:bg-white/10 border border-white/10 text-white/70 hover:text-white text-xs font-medium rounded-xl transition-all" title="Export as single HTML file">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </button>
            {{-- Status --}}
            <select wire:model="status" class="px-3 py-1.5 bg-white/5 border border-white/10 text-white/70 text-xs rounded-xl outline-none cursor-pointer hover:border-white/20 transition-colors">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>

            {{-- Save Button --}}
            <button @click="save()"
                    :disabled="isSaving"
                    :class="savedSuccess ? 'bg-emerald-600 shadow-emerald-500/25' : 'bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 shadow-violet-500/25'"
                    class="flex items-center gap-1.5 px-4 py-1.5 text-white text-xs font-medium rounded-xl transition-all duration-200 shadow-lg hover:-translate-y-0.5 disabled:opacity-60 disabled:cursor-not-allowed disabled:translate-y-0">
                <template x-if="isSaving">
                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                </template>
                <template x-if="!isSaving && savedSuccess">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </template>
                <template x-if="!isSaving && !savedSuccess">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                </template>
                <span x-text="isSaving ? 'Saving...' : (savedSuccess ? 'Saved!' : 'Save')"></span>
            </button>
        </div>
    </nav>

    {{-- ===== MAIN BUILDER AREA ===== --}}
    <div class="flex flex-1 min-h-0 overflow-hidden">

        {{-- ===== LEFT PANEL ===== --}}
        <div class="flex-shrink-0 w-64 bg-[#1a1d27] border-r border-white/10 flex flex-col overflow-hidden"
             x-show="leftPanelOpen" x-transition:enter="transition-all duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0">

            {{-- Left Panel Tabs --}}
            <div class="flex border-b border-white/10">
                <button @click="leftTab = 'blocks'"
                        :class="leftTab === 'blocks' ? 'text-violet-400 border-violet-500' : 'text-white/40 border-transparent hover:text-white/60'"
                        class="flex-1 py-2.5 text-xs font-medium border-b-2 transition-colors flex items-center justify-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Blocks
                </button>
                <button @click="leftTab = 'layers'"
                        :class="leftTab === 'layers' ? 'text-violet-400 border-violet-500' : 'text-white/40 border-transparent hover:text-white/60'"
                        class="flex-1 py-2.5 text-xs font-medium border-b-2 transition-colors flex items-center justify-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Layers
                </button>
                <button @click="leftTab = 'media'"
                        :class="leftTab === 'media' ? 'text-violet-400 border-violet-500' : 'text-white/40 border-transparent hover:text-white/60'"
                        class="flex-1 py-2.5 text-xs font-medium border-b-2 transition-colors flex items-center justify-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Media
                </button>
            </div>

            {{-- Blocks Panel --}}
            <div x-show="leftTab === 'blocks'" class="flex-1 overflow-y-auto">
                <div id="gjs-blocks-panel" wire:ignore class="p-2"></div>
            </div>

            {{-- Layers Panel --}}
            <div x-show="leftTab === 'layers'" class="flex-1 overflow-y-auto">
                <div id="gjs-layers-panel" wire:ignore class="p-2"></div>
            </div>

            {{-- Media Panel --}}
            <div x-show="leftTab === 'media'" class="flex-1 overflow-y-auto flex flex-col">
                <div class="p-3 border-b border-white/10">
                    <label class="flex items-center justify-center gap-2 w-full py-2.5 bg-violet-600/20 hover:bg-violet-600/30 border border-violet-500/40 border-dashed rounded-xl text-violet-400 text-xs font-medium cursor-pointer transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span x-text="uploadingMedia ? 'Uploading...' : 'Upload File'"></span>
                        <input type="file" class="hidden" accept="image/*,video/*" @change="uploadMedia($event)" :disabled="uploadingMedia">
                    </label>
                </div>
                <div class="flex-1 overflow-y-auto p-2">
                    <div class="grid grid-cols-2 gap-1.5">
                        <template x-for="item in mediaList" :key="item.id">
                            <div class="group relative rounded-lg overflow-hidden bg-white/5 border border-white/10 hover:border-white/20 cursor-pointer transition-all"
                                 @click="insertMedia(item)">
                                <template x-if="item.file_type === 'image'">
                                    <img :src="item.file_url" :alt="item.file_name" class="w-full aspect-square object-cover">
                                </template>
                                <template x-if="item.file_type === 'video'">
                                    <div class="w-full aspect-square bg-black flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white/40" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </div>
                                </template>
                                <div class="absolute inset-0 bg-violet-600/80 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </div>
                            </div>
                        </template>
                    </div>
                    <template x-if="mediaList.length === 0">
                        <p class="text-white/30 text-xs text-center py-8">No media uploaded yet</p>
                    </template>
                </div>
            </div>
        </div>

        {{-- ===== CANVAS AREA ===== --}}
        <div class="flex-1 flex flex-col min-w-0 bg-[#0d0f18]">

            {{-- View Mode Tabs --}}
            <div class="flex-shrink-0 flex items-center gap-1 px-4 py-2 border-b border-white/10 bg-[#12151f]">
                <button @click="viewMode = 'visual'"
                        :class="viewMode === 'visual' ? 'bg-violet-600/20 text-violet-400 border-violet-500/40' : 'text-white/40 border-transparent hover:text-white/60 hover:bg-white/5'"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg border transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Visual
                </button>
                <button @click="viewMode = 'code'"
                        :class="viewMode === 'code' ? 'bg-violet-600/20 text-violet-400 border-violet-500/40' : 'text-white/40 border-transparent hover:text-white/60 hover:bg-white/5'"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg border transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                    Code
                </button>
                <button @click="viewMode = 'import'"
                        :class="viewMode === 'import' ? 'bg-violet-600/20 text-violet-400 border-violet-500/40' : 'text-white/40 border-transparent hover:text-white/60 hover:bg-white/5'"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg border transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Import
                </button>

                {{-- Spacer --}}
                <div class="flex-1"></div>

                {{-- Left panel toggle --}}
                <button @click="leftPanelOpen = !leftPanelOpen"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-white/40 hover:text-white/70 hover:bg-white/5 transition-all"
                        :title="leftPanelOpen ? 'Hide Left Panel' : 'Show Left Panel'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                {{-- Right panel toggle --}}
                <button @click="rightPanelOpen = !rightPanelOpen"
                        class="w-7 h-7 flex items-center justify-center rounded-lg text-white/40 hover:text-white/70 hover:bg-white/5 transition-all"
                        :title="rightPanelOpen ? 'Hide Right Panel' : 'Show Right Panel'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </button>
            </div>

            {{-- VISUAL MODE - GrapeJS canvas MUST always stay in DOM (not x-show) for proper init --}}
            <div class="flex-1 overflow-hidden flex items-center justify-center bg-[#0d0f18]"
                 :style="viewMode !== 'visual' ? 'display:none' : ''">
                <div :class="{
                        'w-full h-full': device === 'desktop',
                        'max-w-[768px] w-full h-full mx-auto border-x border-white/10': device === 'tablet',
                        'max-w-[390px] w-full h-full mx-auto border-x border-white/10': device === 'mobile'
                     }"
                     class="transition-all duration-300 h-full">
                    <div id="gjs" wire:ignore x-ignore style="height:100%;width:100%;"></div>
                </div>
            </div>

            {{-- CODE MODE --}}
            <div x-show="viewMode === 'code'" class="flex-1 flex flex-col overflow-hidden">
                {{-- Code Tabs --}}
                <div class="flex-shrink-0 flex items-center gap-1 px-3 py-2 bg-[#12151f] border-b border-white/10">
                    <button @click="codeTab = 'html'"
                            :class="codeTab === 'html' ? 'bg-orange-500/20 text-orange-400 border-orange-500/40' : 'text-white/40 border-transparent hover:bg-white/5'"
                            class="px-3 py-1 text-xs font-medium rounded-lg border transition-all flex items-center gap-1.5">
                        <span class="text-orange-400 font-bold">&lt;/&gt;</span> HTML
                    </button>
                    <button @click="codeTab = 'css'"
                            :class="codeTab === 'css' ? 'bg-blue-500/20 text-blue-400 border-blue-500/40' : 'text-white/40 border-transparent hover:bg-white/5'"
                            class="px-3 py-1 text-xs font-medium rounded-lg border transition-all flex items-center gap-1.5">
                        <span class="text-blue-400">#</span> CSS
                    </button>
                    <button @click="codeTab = 'js'"
                            :class="codeTab === 'js' ? 'bg-yellow-500/20 text-yellow-400 border-yellow-500/40' : 'text-white/40 border-transparent hover:bg-white/5'"
                            class="px-3 py-1 text-xs font-medium rounded-lg border transition-all flex items-center gap-1.5">
                        <span class="text-yellow-400">JS</span> JavaScript
                    </button>
                    <div class="flex-1"></div>
                    <button @click="applyCodeChanges()"
                            class="px-3 py-1 bg-violet-600 hover:bg-violet-500 text-white text-xs font-medium rounded-lg transition-colors flex items-center gap-1.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Apply
                    </button>
                </div>

                {{-- CodeMirror containers --}}
                <div class="flex-1 overflow-hidden relative">
                    <div wire:ignore x-show="codeTab === 'html'" class="absolute inset-0 overflow-auto">
                        <div id="cm-html" class="h-full"></div>
                    </div>
                    <div wire:ignore x-show="codeTab === 'css'" class="absolute inset-0 overflow-auto">
                        <div id="cm-css" class="h-full"></div>
                    </div>
                    <div wire:ignore x-show="codeTab === 'js'" class="absolute inset-0 overflow-auto">
                        <div id="cm-js" class="h-full"></div>
                    </div>
                </div>
            </div>

            {{-- IMPORT MODE --}}
            <div x-show="viewMode === 'import'" class="flex-1 flex flex-col p-6 overflow-auto">
                <div class="max-w-3xl mx-auto w-full space-y-5">
                    <div>
                        <h2 class="text-white font-semibold mb-1">Import Code</h2>
                        <p class="text-white/40 text-sm">Paste your HTML, CSS, or JavaScript code to import it into the builder.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-orange-400 mb-2 flex items-center gap-1.5">
                                <span>&lt;/&gt;</span> HTML
                            </label>
                            <textarea x-model="importHtml"
                                      rows="8"
                                      placeholder="Paste your HTML here..."
                                      class="w-full px-4 py-3 bg-[#1a1d27] border border-white/10 focus:border-violet-500 rounded-xl text-white text-xs font-mono placeholder-white/20 outline-none transition-colors resize-none leading-relaxed"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-blue-400 mb-2 flex items-center gap-1.5">
                                <span>#</span> CSS
                            </label>
                            <textarea x-model="importCss"
                                      rows="6"
                                      placeholder="Paste your CSS here..."
                                      class="w-full px-4 py-3 bg-[#1a1d27] border border-white/10 focus:border-violet-500 rounded-xl text-white text-xs font-mono placeholder-white/20 outline-none transition-colors resize-none leading-relaxed"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-yellow-400 mb-2 flex items-center gap-1.5">
                                <span>JS</span> JavaScript
                            </label>
                            <textarea x-model="importJs"
                                      rows="6"
                                      placeholder="Paste your JavaScript here..."
                                      class="w-full px-4 py-3 bg-[#1a1d27] border border-white/10 focus:border-violet-500 rounded-xl text-white text-xs font-mono placeholder-white/20 outline-none transition-colors resize-none leading-relaxed"></textarea>
                        </div>
                        <div class="flex gap-3">
                            <button @click="applyImport()"
                                    class="flex-1 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-lg shadow-violet-500/25 hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Import to Builder
                            </button>
                            <button @click="importHtml = ''; importCss = ''; importJs = ''"
                                    class="px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 text-white/60 text-sm font-medium rounded-xl transition-colors">
                                Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT PANEL ===== --}}
        <div class="flex-shrink-0 w-64 bg-[#1a1d27] border-l border-white/10 flex flex-col overflow-hidden"
             x-show="rightPanelOpen" x-transition:enter="transition-all duration-200">

            {{-- Right Panel Tabs --}}
            <div class="flex border-b border-white/10">
                <button @click="rightTab = 'styles'"
                        :class="rightTab === 'styles' ? 'text-violet-400 border-violet-500' : 'text-white/40 border-transparent hover:text-white/60'"
                        class="flex-1 py-2.5 text-xs font-medium border-b-2 transition-colors">
                    Styles
                </button>
                <button @click="rightTab = 'traits'"
                        :class="rightTab === 'traits' ? 'text-violet-400 border-violet-500' : 'text-white/40 border-transparent hover:text-white/60'"
                        class="flex-1 py-2.5 text-xs font-medium border-b-2 transition-colors">
                    Traits
                </button>
            </div>

            {{-- Styles Panel --}}
            <div x-show="rightTab === 'styles'" class="flex-1 overflow-y-auto flex flex-col">
                <div id="gjs-selectors-panel" wire:ignore class="p-3 border-b border-white/10 bg-white/5"></div>
                <div id="gjs-styles-panel" wire:ignore class="p-2 flex-1"></div>
            </div>

            {{-- Traits Panel --}}
            <div x-show="rightTab === 'traits'" class="flex-1 overflow-y-auto">
                <div id="gjs-traits-panel" wire:ignore class="p-2"></div>
            </div>
        </div>
    </div>

    {{-- Notification Toast --}}
    <div x-show="notification"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 px-4 py-3 bg-[#1a1d27] border border-white/10 rounded-xl shadow-2xl text-sm text-white"
         style="display:none">
        <div class="w-2 h-2 rounded-full bg-emerald-400 flex-shrink-0"></div>
        <span x-text="notification"></span>
    </div>
</div>
