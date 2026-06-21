<div class="page-preview-panel sticky top-6">
    <p class="text-sm font-semibold text-gray-700 mb-3">{{ __('Live Preview') }}</p>
    <div class="mx-auto w-full max-w-[280px] rounded-[2rem] border-[6px] border-slate-800 bg-slate-800 p-2 shadow-xl">
        <div class="overflow-hidden rounded-[1.4rem] bg-white">
            <div class="relative min-h-[420px] overflow-hidden" :style="coverStyle()">
                <video x-show="coverType === 'video' && coverVideoUrl" :src="coverVideoUrl" class="absolute inset-0 h-full w-full object-cover" autoplay muted loop playsinline></video>

                <div class="relative z-10 px-4 py-8 text-center"
                     :style="{
                        color: textColor,
                        fontFamily: previewFontFamily(),
                        fontSize: textSize + 'px',
                        fontWeight: textBold ? '700' : '400',
                     }">
                    <template x-if="avatarUrl">
                        <img :src="avatarUrl" alt="" class="mx-auto mb-3 rounded-full object-cover ring-2 ring-white/50"
                             :style="{ width: avatarSize + 'px', height: avatarSize + 'px' }">
                    </template>
                    <template x-if="!avatarUrl">
                        <div class="mx-auto mb-3 flex items-center justify-center rounded-full bg-white/20 text-2xl font-bold"
                             :style="{ width: avatarSize + 'px', height: avatarSize + 'px' }"
                             x-text="(title || '?').charAt(0)"></div>
                    </template>

                    <h4 class="text-lg font-bold leading-tight" x-text="title || @js(__('Page Title'))"></h4>
                    <p class="mt-2 text-sm opacity-90" x-show="bio" x-text="bio"></p>

                    <div class="mt-5 space-y-2.5">
                        <template x-for="(link, index) in previewLinks()" :key="index">
                            <div class="rounded-full px-4 py-2.5 text-sm font-semibold shadow-sm"
                                 :style="linkStyle(link)"
                                 x-text="link.title"></div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <p class="text-xs text-gray-500 text-center mt-3">{{ __('Changes appear here before saving') }}</p>
</div>
