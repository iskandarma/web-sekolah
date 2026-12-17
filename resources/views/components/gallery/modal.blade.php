<div id="gallery-modal" hidden class="fixed inset-0 z-[100] grid place-items-center bg-navy/80 p-4" role="dialog" aria-modal="true" aria-labelledby="gallery-modal-title">
    <div class="relative max-h-[90vh] w-full max-w-4xl overflow-hidden rounded-2xl bg-card shadow-lift">
        <button type="button" data-gallery-close class="absolute right-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white/90 text-brand-dark" aria-label="Tutup">
            <x-ui.icon name="close" />
        </button>
        <img id="gallery-modal-image" src="" alt="" class="max-h-[70vh] w-full bg-navy object-contain">
        <div class="p-5">
            <h2 id="gallery-modal-title" class="text-lg font-bold"></h2>
            <p id="gallery-modal-meta" class="mt-1 text-sm text-muted-foreground"></p>
            <p id="gallery-modal-description" class="mt-2 hidden text-sm text-foreground"></p>
        </div>
    </div>
</div>
