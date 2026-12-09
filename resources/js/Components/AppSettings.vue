<script setup>
import { useAppSettings } from '@/Utils/useAppSettings';

const { theme, fontSize, toggleTheme, increaseFontSize, decreaseFontSize, resetSettings } = useAppSettings();

const fontSizePercent = () => {
    return Math.round(fontSize.value * 100);
};
</script>

<template>
    <div class="fixed bottom-5 right-5 z-[1000] flex items-center gap-2 rounded-2xl border border-slate-200/80 bg-white/95 px-3 py-2 text-slate-700 shadow-xl shadow-slate-900/10 backdrop-blur-md dark:border-slate-700/80 dark:bg-slate-900/95 dark:text-slate-200">
        
        <button
            @click="toggleTheme"
            class="flex h-8 w-8 items-center justify-center rounded-xl hover:bg-slate-100 transition-colors duration-200 dark:hover:bg-slate-800"
            :aria-label="`Ganti ke ${theme === 'light' ? 'dark' : 'light'} mode`"
        >
            <svg v-if="theme === 'light'" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
<path fill-rule="evenodd" d="M10 2a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 2zM10 15a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 15zM10 7a3 3 0 100 6 3 3 0 000-6zm-7 3a.75.75 0 01.75-.75h1.5a.75.75 0 010 1.5h-1.5A.75.75 0 013 10zm11.25-.75a.75.75 0 000 1.5h1.5a.75.75 0 000-1.5h-1.5zM5.05 5.05a.75.75 0 011.06 0l1.062 1.06a.75.75 0 01-1.06 1.061L5.05 6.11a.75.75 0 010-1.06zm7.778 7.778a.75.75 0 011.06 0l1.061 1.06a.75.75 0 01-1.06 1.061l-1.06-1.06a.75.75 0 010-1.06zM14.95 5.05a.75.75 0 010 1.06l-1.06 1.061a.75.75 0 11-1.061-1.06l1.06-1.061a.75.75 0 011.06 0zM7.172 12.828a.75.75 0 010 1.06l-1.061 1.061a.75.75 0 01-1.06-1.06l1.06-1.061a.75.75 0 011.061 0z" clip-rule="evenodd" />            </svg>
            <svg v-else class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
            </svg>
        </button>

        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700"></div>

        <div class="flex items-center gap-1">
            <button
                @click="decreaseFontSize"
                class="flex h-8 w-8 items-center justify-center rounded-xl hover:bg-slate-100 transition-colors duration-200 disabled:cursor-not-allowed dark:hover:bg-slate-800"
                aria-label="Kecilkan tulisan"
                :disabled="fontSize === 0.85"
            >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/>
                </svg>
            </button>

            <span class="min-w-[2.4rem] px-1 text-center text-xs font-black tabular-nums text-slate-600 dark:text-slate-300">
                {{ fontSizePercent() }}%
            </span>

            <button
                @click="increaseFontSize"
                class="flex h-8 w-8 items-center justify-center rounded-xl hover:bg-slate-100 transition-colors duration-200 disabled:cursor-not-allowed dark:hover:bg-slate-800"
                aria-label="Besarkan tulisan"
                :disabled="fontSize === 1.3"
            >
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </button>
        </div>
        
    </div>
</template>

<style scoped>
button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>
