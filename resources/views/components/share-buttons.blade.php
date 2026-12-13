@props(['title', 'url' => null])
@php($url = $url ?? url()->current())
<div class="flex flex-wrap items-center gap-2" x-data="{ copied: false }">
    <span class="mr-1 text-sm font-semibold text-slate-700">Bagikan:</span>
    <a href="https://wa.me/?text={{ rawurlencode($title.' '.$url) }}" target="_blank" rel="noopener" class="flex size-9 items-center justify-center rounded-full bg-[#25D366]/10 text-[#128C7E] hover:bg-[#25D366] hover:text-white" aria-label="Bagikan ke WhatsApp"><x-social-icon name="whatsapp" class="size-4" /></a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($url) }}" target="_blank" rel="noopener" class="flex size-9 items-center justify-center rounded-full bg-[#1877F2]/10 text-[#1877F2] hover:bg-[#1877F2] hover:text-white" aria-label="Bagikan ke Facebook"><x-social-icon name="facebook" class="size-4" /></a>
    <a href="https://x.com/intent/post?text={{ rawurlencode($title) }}&url={{ rawurlencode($url) }}" target="_blank" rel="noopener" class="flex size-9 items-center justify-center rounded-full bg-slate-100 text-slate-800 hover:bg-slate-900 hover:text-white" aria-label="Bagikan ke X"><x-social-icon name="x" class="size-4" /></a>
    <button type="button" @click="navigator.clipboard.writeText(@js($url)); copied = true; setTimeout(() => copied = false, 2000)"
            class="flex h-9 items-center gap-1.5 rounded-full bg-slate-100 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-200">
        <x-heroicon-m-link class="size-4" /> <span x-text="copied ? 'Tersalin!' : 'Salin tautan'">Salin tautan</span>
    </button>
</div>
