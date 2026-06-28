import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import grapesjs from 'grapesjs';
import 'grapesjs/dist/css/grapes.min.css'; // CRITICAL: must import GrapeJS default CSS
import { EditorView, basicSetup } from 'codemirror';
import { html } from '@codemirror/lang-html';
import { css } from '@codemirror/lang-css';
import { javascript } from '@codemirror/lang-javascript';
import { oneDark } from '@codemirror/theme-one-dark';

window.Alpine = Alpine;

/**
 * GrapeJS Custom Blocks with Tailwind CSS
 */
function registerCustomBlocks(editor) {
    const bm = editor.BlockManager;

    const blocks = [
        {
            id: 'tw-section',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/></svg><br>Section</div>',
            content: `<section class="py-16 px-4 bg-white"><div class="max-w-4xl mx-auto"><h2 class="text-3xl font-bold text-gray-900 mb-4">Section Title</h2><p class="text-gray-600">Your content goes here. Edit this section to add your own content.</p></div></section>`,
            category: 'Layout',
        },
        {
            id: 'tw-hero',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2zm7 3a5 5 0 100 10A5 5 0 0012 6z"/></svg><br>Hero</div>',
            content: `<section class="bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-800 text-white py-24 px-4"><div class="max-w-4xl mx-auto text-center"><h1 class="text-5xl font-extrabold mb-6 leading-tight">Welcome to Our Website</h1><p class="text-xl text-white/80 mb-8 max-w-2xl mx-auto">Build amazing things with our platform. Fast, reliable, and beautiful.</p><div class="flex gap-4 justify-center flex-wrap"><a href="#" class="px-8 py-3 bg-white text-indigo-900 font-semibold rounded-full hover:bg-gray-100 transition">Get Started</a><a href="#" class="px-8 py-3 border-2 border-white text-white font-semibold rounded-full hover:bg-white/10 transition">Learn More</a></div></div></section>`,
            category: 'Sections',
        },
        {
            id: 'tw-navbar',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg><br>Navbar</div>',
            content: `<nav class="bg-white shadow-sm px-6 py-4 flex items-center justify-between"><div class="font-bold text-xl text-indigo-600">Brand</div><div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600"><a href="#" class="hover:text-indigo-600 transition">Home</a><a href="#" class="hover:text-indigo-600 transition">About</a><a href="#" class="hover:text-indigo-600 transition">Services</a><a href="#" class="hover:text-indigo-600 transition">Contact</a></div><a href="#" class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-full hover:bg-indigo-700 transition">Sign Up</a></nav>`,
            category: 'Sections',
        },
        {
            id: 'tw-features-3col',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/></svg><br>3-Col Features</div>',
            content: `<section class="py-20 px-4 bg-gray-50"><div class="max-w-6xl mx-auto"><h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Our Features</h2><div class="grid grid-cols-1 md:grid-cols-3 gap-8"><div class="bg-white rounded-2xl p-6 shadow-sm text-center"><div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-4"><svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div><h3 class="font-semibold text-gray-900 mb-2">Lightning Fast</h3><p class="text-gray-500 text-sm">Built for performance from the ground up with modern technologies.</p></div><div class="bg-white rounded-2xl p-6 shadow-sm text-center"><div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div><h3 class="font-semibold text-gray-900 mb-2">Secure by Default</h3><p class="text-gray-500 text-sm">Industry-leading security practices to keep your data safe.</p></div><div class="bg-white rounded-2xl p-6 shadow-sm text-center"><div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center mx-auto mb-4"><svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg></div><h3 class="font-semibold text-gray-900 mb-2">Fully Customizable</h3><p class="text-gray-500 text-sm">Adapt every aspect to match your brand and requirements.</p></div></div></div></section>`,
            category: 'Sections',
        },
        {
            id: 'tw-cta',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg><br>CTA</div>',
            content: `<section class="py-20 px-4 bg-indigo-600"><div class="max-w-3xl mx-auto text-center text-white"><h2 class="text-3xl font-bold mb-4">Ready to Get Started?</h2><p class="text-indigo-200 mb-8">Join thousands of users already using our platform.</p><a href="#" class="inline-block px-8 py-3 bg-white text-indigo-600 font-semibold rounded-full hover:bg-gray-100 transition">Start Free Trial</a></div></section>`,
            category: 'Sections',
        },
        {
            id: 'tw-footer',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M4 15h16v2H4v-2zm0 3h16v2H4v-2zm0-6h16v2H4v-2z"/></svg><br>Footer</div>',
            content: `<footer class="bg-gray-900 text-white py-12 px-4"><div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8"><div><h3 class="font-bold text-lg mb-3">Brand</h3><p class="text-gray-400 text-sm">Making great products for everyone.</p></div><div><h4 class="font-semibold mb-3">Product</h4><ul class="space-y-2 text-sm text-gray-400"><li><a href="#" class="hover:text-white transition">Features</a></li><li><a href="#" class="hover:text-white transition">Pricing</a></li><li><a href="#" class="hover:text-white transition">Changelog</a></li></ul></div><div><h4 class="font-semibold mb-3">Company</h4><ul class="space-y-2 text-sm text-gray-400"><li><a href="#" class="hover:text-white transition">About</a></li><li><a href="#" class="hover:text-white transition">Blog</a></li><li><a href="#" class="hover:text-white transition">Careers</a></li></ul></div><div><h4 class="font-semibold mb-3">Legal</h4><ul class="space-y-2 text-sm text-gray-400"><li><a href="#" class="hover:text-white transition">Privacy</a></li><li><a href="#" class="hover:text-white transition">Terms</a></li></ul></div></div><div class="max-w-6xl mx-auto mt-8 pt-8 border-t border-gray-800 text-center text-gray-500 text-sm">© 2025 Brand. All rights reserved.</div></footer>`,
            category: 'Sections',
        },
        {
            id: 'tw-card',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><rect x="3" y="3" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="2"/></svg><br>Card</div>',
            content: `<div class="bg-white rounded-2xl shadow-sm overflow-hidden max-w-sm"><img src="https://images.unsplash.com/photo-1579546929518-9e396f3cc809?w=400&h=200&fit=crop" alt="Card Image" class="w-full h-48 object-cover"><div class="p-6"><h3 class="font-bold text-gray-900 text-lg mb-2">Card Title</h3><p class="text-gray-500 text-sm mb-4">A short description of the card content goes here to explain what this is about.</p><a href="#" class="text-indigo-600 text-sm font-medium hover:underline">Read more →</a></div></div>`,
            category: 'Components',
        },
        {
            id: 'tw-button',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><rect x="3" y="8" width="18" height="8" rx="4" fill="none" stroke="currentColor" stroke-width="2"/></svg><br>Button</div>',
            content: `<a href="#" class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-full transition">Click Me</a>`,
            category: 'Components',
        },
        {
            id: 'tw-text-block',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="currentColor" d="M2.5 4v3h5v12h3V7h5V4h-13zm19 5h-9v3h3v7h3v-7h3V9z"/></svg><br>Text</div>',
            content: `<div class="max-w-prose mx-auto px-4 py-8"><h2 class="text-2xl font-bold text-gray-900 mb-4">Your Heading Here</h2><p class="text-gray-600 leading-relaxed mb-4">This is a paragraph of text. Click to edit and replace this with your own content. You can style it using Tailwind CSS classes.</p><p class="text-gray-600 leading-relaxed">Add more paragraphs as needed to fill your content section.</p></div>`,
            category: 'Components',
        },
        {
            id: 'tw-image',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><rect x="3" y="3" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="8.5" cy="8.5" r="1.5" fill="currentColor"/><path fill="currentColor" d="M21 15l-5-5L5 21h16v-6z"/></svg><br>Image</div>',
            content: `<div class="p-4"><img src="https://images.unsplash.com/photo-1579546929518-9e396f3cc809?w=800&h=400&fit=crop" alt="Image" class="w-full rounded-xl object-cover max-h-96"></div>`,
            category: 'Components',
        },
        {
            id: 'tw-video',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="none" stroke="currentColor" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.723v6.554a1 1 0 01-1.447.894L15 14v-4z"/><rect x="3" y="6" width="12" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="2"/></svg><br>Video</div>',
            content: `<div class="p-4"><div class="relative aspect-video bg-gray-900 rounded-xl overflow-hidden"><iframe class="absolute inset-0 w-full h-full" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allowfullscreen></iframe></div></div>`,
            category: 'Components',
        },
        {
            id: 'tw-form',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="none" stroke="currentColor" stroke-width="2" d="M9 12h6M9 16h6M9 8h6M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg><br>Form</div>',
            content: `<div class="max-w-md mx-auto p-8 bg-white rounded-2xl shadow-sm"><h3 class="text-xl font-bold text-gray-900 mb-6">Contact Us</h3><form class="space-y-4"><div><label class="block text-sm font-medium text-gray-700 mb-1">Name</label><input type="text" placeholder="Your name" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" placeholder="your@email.com" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></div><div><label class="block text-sm font-medium text-gray-700 mb-1">Message</label><textarea rows="4" placeholder="Your message..." class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"></textarea></div><button type="submit" class="w-full py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition">Send Message</button></form></div>`,
            category: 'Components',
        },
        {
            id: 'tw-pricing',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="none" stroke="currentColor" stroke-width="2" d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg><br>Pricing</div>',
            content: `<section class="py-20 px-4 bg-gray-50"><div class="max-w-5xl mx-auto"><h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Simple Pricing</h2><div class="grid grid-cols-1 md:grid-cols-3 gap-6"><div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100"><h3 class="font-semibold text-gray-900 mb-2">Starter</h3><div class="text-3xl font-bold text-gray-900 mb-4">$9<span class="text-lg font-normal text-gray-500">/mo</span></div><ul class="space-y-2 text-sm text-gray-500 mb-6"><li class="flex items-center gap-2">✓ 5 Projects</li><li class="flex items-center gap-2">✓ 10GB Storage</li><li class="flex items-center gap-2">✓ Basic Support</li></ul><a href="#" class="block text-center py-2.5 border border-indigo-600 text-indigo-600 rounded-xl font-medium hover:bg-indigo-50 transition">Get Started</a></div><div class="bg-indigo-600 rounded-2xl p-6 shadow-lg relative"><div class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-1 bg-yellow-400 text-yellow-900 text-xs font-bold rounded-full">POPULAR</div><h3 class="font-semibold text-white mb-2">Pro</h3><div class="text-3xl font-bold text-white mb-4">$29<span class="text-lg font-normal text-indigo-200">/mo</span></div><ul class="space-y-2 text-sm text-indigo-200 mb-6"><li class="flex items-center gap-2">✓ Unlimited Projects</li><li class="flex items-center gap-2">✓ 100GB Storage</li><li class="flex items-center gap-2">✓ Priority Support</li></ul><a href="#" class="block text-center py-2.5 bg-white text-indigo-600 rounded-xl font-medium hover:bg-gray-100 transition">Get Started</a></div><div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100"><h3 class="font-semibold text-gray-900 mb-2">Enterprise</h3><div class="text-3xl font-bold text-gray-900 mb-4">$99<span class="text-lg font-normal text-gray-500">/mo</span></div><ul class="space-y-2 text-sm text-gray-500 mb-6"><li class="flex items-center gap-2">✓ Unlimited Everything</li><li class="flex items-center gap-2">✓ Custom Domain</li><li class="flex items-center gap-2">✓ 24/7 Support</li></ul><a href="#" class="block text-center py-2.5 border border-indigo-600 text-indigo-600 rounded-xl font-medium hover:bg-indigo-50 transition">Contact Sales</a></div></div></div></section>`,
            category: 'Sections',
        },
        {
            id: 'tw-testimonial',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="none" stroke="currentColor" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg><br>Testimonial</div>',
            content: `<section class="py-20 px-4 bg-white"><div class="max-w-3xl mx-auto text-center"><svg class="w-10 h-10 text-indigo-300 mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg><p class="text-xl text-gray-600 italic mb-8">"This product has completely transformed the way we work. The team is incredible and the features are exactly what we needed."</p><div class="flex items-center justify-center gap-3"><img src="https://i.pravatar.cc/48?u=1" alt="Avatar" class="w-12 h-12 rounded-full"><div class="text-left"><p class="font-semibold text-gray-900">Jane Doe</p><p class="text-sm text-gray-500">CEO at Company</p></div></div></div></section>`,
            category: 'Sections',
        },
        {
            id: 'tw-2col',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><rect x="3" y="3" width="8" height="18" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><rect x="13" y="3" width="8" height="18" rx="1" fill="none" stroke="currentColor" stroke-width="2"/></svg><br>2 Columns</div>',
            content: `<div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8 max-w-6xl mx-auto"><div class="bg-gray-50 rounded-2xl p-6 min-h-[200px]"><p class="text-gray-400 text-sm">Left column content</p></div><div class="bg-gray-50 rounded-2xl p-6 min-h-[200px]"><p class="text-gray-400 text-sm">Right column content</p></div></div>`,
            category: 'Layout',
        },
        {
            id: 'tw-3col',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><rect x="2" y="3" width="6" height="18" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><rect x="9" y="3" width="6" height="18" rx="1" fill="none" stroke="currentColor" stroke-width="2"/><rect x="16" y="3" width="6" height="18" rx="1" fill="none" stroke="currentColor" stroke-width="2"/></svg><br>3 Columns</div>',
            content: `<div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-8 max-w-6xl mx-auto"><div class="bg-gray-50 rounded-2xl p-6 min-h-[150px]"><p class="text-gray-400 text-sm">Column 1</p></div><div class="bg-gray-50 rounded-2xl p-6 min-h-[150px]"><p class="text-gray-400 text-sm">Column 2</p></div><div class="bg-gray-50 rounded-2xl p-6 min-h-[150px]"><p class="text-gray-400 text-sm">Column 3</p></div></div>`,
            category: 'Layout',
        },
        {
            id: 'tw-divider',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="none" stroke="currentColor" stroke-width="2" d="M3 12h18"/></svg><br>Divider</div>',
            content: `<div class="px-8 py-4"><hr class="border-gray-200"></div>`,
            category: 'Basic',
        },
        {
            id: 'tw-spacer',
            label: '<div class="gjs-block-label"><svg viewBox="0 0 24 24" width="24"><path fill="none" stroke="currentColor" stroke-width="2" d="M8 3v18M16 3v18M3 8h18M3 16h18"/></svg><br>Spacer</div>',
            content: `<div class="py-8"></div>`,
            category: 'Basic',
        },
    ];

    blocks.forEach(block => bm.add(block.id, {
        label: block.label,
        content: block.content,
        category: block.category,
        attributes: { class: 'gjs-block-custom' },
    }));
}

/**
 * Main Alpine.js pageBuilderApp component
 */
function pageBuilderApp({ pageId, initialHtml, initialCss, initialJs, initialGjsData }) {
    return {
        // State
        editor: null,
        device: 'desktop',
        viewMode: 'visual',
        leftTab: 'blocks',
        rightTab: 'styles',
        leftPanelOpen: true,
        rightPanelOpen: true,
        codeTab: 'html',
        notification: null,
        uploadingMedia: false,
        mediaList: [],

        // Save state (managed by Alpine, not $wire, to avoid $wire scope issues)
        isSaving: false,
        savedSuccess: false,

        // Code editor state
        cmHtml: null,
        cmCss: null,
        cmJs: null,

        // Import fields
        importHtml: '',
        importCss: '',
        importJs: '',

        initialized: false,

        async init() {
            if (this.initialized) return;
            this.initialized = true;

            await this.$nextTick();
            // Double rAF: ensures browser has computed layout BEFORE GrapeJS reads container dimensions
            // Without this, #gjs might have 0 height and drag-drop won't work
            await new Promise(r => requestAnimationFrame(() => requestAnimationFrame(r)));
            this.initGrapeJS(initialHtml, initialCss, initialGjsData);
            this.initCodeMirror(initialHtml, initialCss, initialJs);
            this.loadMedia();
        },

        initGrapeJS(htmlContent, cssContent, gjsData) {
            this.editor = grapesjs.init({
                container: '#gjs',
                height: '100%',
                width: 'auto',
                fromElement: false,
                storageManager: false,
                undoManager: { trackSelection: false },
                assetManager: {
                    assets: [],
                    upload: '/api/page-builder/media',
                    uploadName: 'files',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    uploadText: 'Drop files here or click to upload',
                    params: pageId ? { page_id: pageId } : {},
                },
                canvas: {
                    scripts: ['https://cdn.tailwindcss.com'],
                    styles: [], // Add custom CSS URLs here if needed
                },
                // Empty panels so GrapeJS canvas takes the full container height
                panels: { defaults: [] },
                blockManager: {
                    appendTo: '#gjs-blocks-panel',
                },
                layerManager: {
                    appendTo: '#gjs-layers-panel',
                },
                selectorManager: {
                    appendTo: '#gjs-selectors-panel',
                },
                styleManager: {
                    appendTo: '#gjs-styles-panel',
                    sectors: [
                        {
                            name: 'Dimension',
                            open: false,
                            properties: ['width', 'height', 'max-width', 'min-height', 'padding', 'margin'],
                        },
                        {
                            name: 'Typography',
                            open: false,
                            properties: ['font-family', 'font-size', 'font-weight', 'letter-spacing', 'color', 'line-height', 'text-align', 'text-decoration'],
                        },
                    ],
                },
                traitManager: {
                    appendTo: '#gjs-traits-panel',
                },
                deviceManager: {
                    devices: [
                        { name: 'Desktop', width: '' },
                        { name: 'Tablet', width: '768px', widthMedia: '992px' },
                        { name: 'Mobile', width: '390px', widthMedia: '480px' },
                    ],
                },
            });

            // Load existing data after editor is fully ready
            this.editor.on('load', () => {
                if (gjsData && Object.keys(gjsData).length > 0) {
                    this.editor.loadProjectData(gjsData);
                } else if (htmlContent) {
                    this.editor.setComponents(htmlContent);
                    this.editor.setStyle(cssContent || '');
                }

                // Inject empty state and min-height CSS into the canvas iframe
                const iframe = this.editor.Canvas.getDocument();
                if (iframe) {
                    const style = iframe.createElement('style');
                    style.innerHTML = `
                        body { min-height: 100vh !important; padding-bottom: 100px !important; }
                        body:empty:before {
                            content: 'Drag and drop blocks here...';
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            height: 100vh;
                            color: #9ca3af;
                            font-family: sans-serif;
                            font-size: 1.5rem;
                            border: 2px dashed #e5e7eb;
                            margin: 1rem;
                            border-radius: 0.5rem;
                        }
                    `;
                    iframe.head.appendChild(style);
                }
            });

            // Register custom blocks
            registerCustomBlocks(this.editor);

            // Sync code editors when GrapeJS changes (debounced)
            let syncTimeout;
            this.editor.on('update', () => {
                clearTimeout(syncTimeout);
                syncTimeout = setTimeout(() => {
                    const newHtml = this.editor.getHtml();
                    const newCss = this.editor.getCss();
                    // HTML editor shows full document (head + tailwind + body)
                    this.updateCodeEditor('html', this.buildFullHtml(newHtml, newCss));
                    this.updateCodeEditor('css', newCss);
                }, 300);
            });
        },

        initCodeMirror(htmlContent, cssContent, jsContent) {
            const commonExtensions = [
                basicSetup,
                oneDark,
                EditorView.theme({
                    '&': { height: '100%', backgroundColor: '#0d0f18' },
                    '.cm-scroller': { overflow: 'auto', fontFamily: 'JetBrains Mono, Fira Code, monospace', fontSize: '13px' },
                    '.cm-content': { padding: '16px 0' },
                }),
                EditorView.lineWrapping,
            ];

            // Show full HTML document in the code editor (not just body snippet)
            const fullHtml = this.buildFullHtml(htmlContent || '', cssContent || '');

            this.cmHtml = new EditorView({
                doc: fullHtml,
                extensions: [...commonExtensions, html()],
                parent: document.getElementById('cm-html'),
            });

            this.cmCss = new EditorView({
                doc: cssContent || '/* Your custom CSS here */\n',
                extensions: [...commonExtensions, css()],
                parent: document.getElementById('cm-css'),
            });

            this.cmJs = new EditorView({
                doc: jsContent || '// Your JavaScript here\n',
                extensions: [...commonExtensions, javascript()],
                parent: document.getElementById('cm-js'),
            });
        },

        /**
         * Build a full HTML document string for the code editor
         * Wraps GrapeJS body content with proper HTML head + Tailwind CDN
         */
        buildFullHtml(bodyContent, cssContent) {
            const cssBlock = cssContent ? `    <style>\n${cssContent}\n    </style>` : '';
            const body = bodyContent || '    <!-- Add your content here -->';
            return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Title</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"><\/script>
${cssBlock}
</head>
<body>

${body}

</body>
</html>`;
        },

        /**
         * Extract just the <body> inner content from a full HTML string
         */
        extractBodyContent(fullHtml) {
            const match = fullHtml.match(/<body[^>]*>([\s\S]*?)<\/body>/i);
            return match ? match[1].trim() : fullHtml;
        },

        /**
         * Extract <style> block content from inside <head>
         */
        extractStyleContent(fullHtml) {
            const match = fullHtml.match(/<style[^>]*>([\s\S]*?)<\/style>/i);
            return match ? match[1].trim() : '';
        },

        updateCodeEditor(type, content) {
            const cmMap = { html: this.cmHtml, css: this.cmCss };
            const cm = cmMap[type];
            if (!cm) return;
            const current = cm.state.doc.toString();
            if (current !== content) {
                cm.dispatch({
                    changes: { from: 0, to: current.length, insert: content },
                });
            }
        },

        applyCodeChanges() {
            if (!this.editor) return;
            const fullHtml = this.cmHtml?.state.doc.toString() || '';
            const cssContent = this.cmCss?.state.doc.toString() || '';

            // Extract body content from full HTML document
            const bodyContent = this.extractBodyContent(fullHtml);
            // Also get any <style> inside <head> if user put CSS there
            const inlineStyle = this.extractStyleContent(fullHtml);
            const finalCss = inlineStyle || cssContent;

            this.editor.setComponents(bodyContent);
            this.editor.setStyle(finalCss);
            // Also sync CSS editor if we got it from the HTML
            if (inlineStyle) {
                this.updateCodeEditor('css', inlineStyle);
            }

            this.viewMode = 'visual';
            this.showNotification('Code applied to canvas ✓');
        },

        applyImport() {
            if (!this.editor) return;

            if (this.importHtml) {
                this.editor.setComponents(this.importHtml);
                this.updateCodeEditor('html', this.importHtml);
            }
            if (this.importCss) {
                this.editor.setStyle(this.importCss);
                this.updateCodeEditor('css', this.importCss);
            }
            if (this.importJs) {
                this.updateCodeEditor('js', this.importJs);
                // JS is read from cmJs at save time
            }

            this.viewMode = 'visual';
            this.showNotification('Code imported successfully!');
        },

        exportHtmlFile() {
            if (!this.editor) return;

            const html = this.editor.getHtml();
            const css = this.editor.getCss();
            const js = this.cmJs?.state.doc.toString() || '';
            const pageName = this.$wire.name || 'untitled-page';

            const fullHtml = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>${pageName}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { margin: 0; padding: 0; }
        ${css}
    </style>
</head>
<body>
    ${html}
    <script>
        ${js}
    </script>
</body>
</html>`;

            const blob = new Blob([fullHtml], { type: 'text/html' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${pageName.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.html`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            this.showNotification('Exported to HTML successfully!');
        },

        setDevice(device) {
            this.device = device;
            if (!this.editor) return;
            const deviceMap = {
                desktop: 'Desktop',
                tablet: 'Tablet',
                mobile: 'Mobile',
            };
            this.editor.setDevice(deviceMap[device]);
        },

        undo() {
            this.editor?.UndoManager.undo();
        },

        redo() {
            this.editor?.UndoManager.redo();
        },

        async save() {
            if (!this.editor) return;

            this.isSaving = true;
            this.savedSuccess = false;

            try {
                const html = this.editor.getHtml();
                const css = this.editor.getCss();
                const js = this.cmJs?.state.doc.toString() || '';
                const gjsData = this.editor.getProjectData();

                await this.$wire.saveContent(html, css, js, gjsData);
                await this.$wire.save();

                this.savedSuccess = true;
                this.showNotification('Page saved successfully!');

                // Reset savedSuccess after 3s
                setTimeout(() => { this.savedSuccess = false; }, 3000);
            } catch (e) {
                console.error('Save failed', e);
                this.showNotification('Save failed. Please try again.');
            } finally {
                this.isSaving = false;
            }
        },

        async uploadMedia(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.uploadingMedia = true;
            const formData = new FormData();
            formData.append('files[]', file);
            if (this.$wire.pageId) {
                formData.append('page_id', this.$wire.pageId);
            } else {
                // fallback: try from data attribute
                const pid = document.querySelector('[data-page-id]')?.dataset.pageId;
                if (pid) formData.append('page_id', pid);
            }

            try {
                const response = await fetch('/api/page-builder/media', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                    body: formData,
                });
                const data = await response.json();
                if (data.success) {
                    const uploadedData = Array.isArray(data.data) ? data.data : [data.data];
                    this.mediaList.unshift(...uploadedData);
                    
                    if (this.editor) {
                        const newAssets = uploadedData.map(m => ({
                            src: m.file_url || m.src,
                            type: m.file_type === 'image' || m.type === 'image' ? 'image' : 'video',
                            name: m.file_name
                        }));
                        this.editor.AssetManager.add(newAssets);
                    }
                    this.showNotification('Media uploaded!');
                }
            } catch (e) {
                console.error('Upload failed', e);
            } finally {
                this.uploadingMedia = false;
                event.target.value = '';
            }
        },

        insertMedia(item) {
            if (!this.editor) return;
            const selected = this.editor.getSelected();

            if (item.file_type === 'image') {
                if (selected && selected.get('type') === 'image') {
                    selected.set('src', item.file_url);
                } else {
                    this.editor.addComponents(`<img src="${item.file_url}" alt="${item.file_name}" class="max-w-full rounded-xl">`);
                }
            } else {
                this.editor.addComponents(`<video src="${item.file_url}" class="w-full rounded-xl" controls></video>`);
            }
            this.showNotification('Media inserted!');
        },

        async loadMedia() {
            try {
                const response = await fetch('/api/page-builder/media');
                const data = await response.json();
                if (data.success) {
                    this.mediaList = data.data;
                    if (this.editor) {
                        // Sync to GrapeJS Asset Manager
                        const assets = data.data.map(m => ({
                            src: m.file_url,
                            type: m.file_type === 'image' ? 'image' : 'video',
                            name: m.file_name
                        }));
                        this.editor.AssetManager.add(assets);
                    }
                }
            } catch (e) {
                console.error('Failed to load media', e);
            }
        },

        showNotification(message, duration = 2500) {
            this.notification = message;
            setTimeout(() => { this.notification = null; }, duration);
        },
    };
}

// Register Alpine data component BEFORE Livewire.start()
// So $wire magic is available when the component initializes
Alpine.data('pageBuilderApp', pageBuilderApp);

// Livewire.start() boots both Livewire AND Alpine together
// This ensures $wire, $dispatch, and other magic props are registered
Livewire.start();

