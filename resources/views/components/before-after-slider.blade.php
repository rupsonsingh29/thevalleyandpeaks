@props(['before', 'after', 'beforeLabel' => 'Before', 'afterLabel' => 'After'])

<div
    x-data="beforeAfterSlider()"
    x-init="init()"
    class="relative w-full  mx-auto select-none overflow-hidden rounded-lg shadow-lg"
    style="aspect-ratio: 16 / 9;"
>
    {{-- Before image (full, bottom layer, always fully visible) --}}
    <img src="{{ $before }}" alt="{{ $beforeLabel }}"
         class="absolute inset-0 w-full h-full object-cover pointer-events-none"
         draggable="false">

    {{-- After image (full size, clipped via clip-path — no resizing/reflow) --}}
    <img src="{{ $after }}" alt="{{ $afterLabel }}"
         class="absolute inset-0 w-full h-full object-cover pointer-events-none"
         draggable="false"
         :style="`clip-path: inset(0 0 0 ${position}%);`">

    {{-- Labels --}}
    {{-- <span class="absolute top-3 left-3 bg-black/60 text-white text-xs px-2 py-1 rounded pointer-events-none">{{ $beforeLabel }}</span>
    <span class="absolute top-3 right-3 bg-black/60 text-white text-xs px-2 py-1 rounded pointer-events-none">{{ $afterLabel }}</span> --}}

    {{-- Draggable handle --}}
    <div class="absolute top-0 bottom-0 w-0.5 bg-white cursor-ew-resize z-10 shadow"
         :style="`left: ${position}%`"
         @mousedown.prevent="startDrag"
         @touchstart="startDrag">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full shadow flex items-center justify-center">
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l-4 4 4 4m8-8l4 4-4 4" />
            </svg>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
        function beforeAfterSlider() {
            return {
                position: 50,
                dragging: false,
                init() {
                    this._onMove = this.onDrag.bind(this);
                    this._onUp = () => { this.dragging = false; };

                    window.addEventListener('mousemove', this._onMove);
                    window.addEventListener('touchmove', this._onMove, { passive: false });
                    window.addEventListener('mouseup', this._onUp);
                    window.addEventListener('touchend', this._onUp);

                    // Allow clicking anywhere on the slider to jump the handle there
                    this.$el.addEventListener('click', (e) => {
                        if (this.dragging) return;
                        this.setPositionFromEvent(e);
                    });
                },
                startDrag() {
                    this.dragging = true;
                },
                onDrag(e) {
                    if (!this.dragging) return;
                    e.preventDefault();
                    this.setPositionFromEvent(e);
                },
                setPositionFromEvent(e) {
                    const rect = this.$el.getBoundingClientRect();
                    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                    let pct = ((clientX - rect.left) / rect.width) * 100;
                    this.position = Math.max(0, Math.min(100, pct));
                }
            }
        }
    </script>
    @endpush
@endonce