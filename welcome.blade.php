<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>

    <div class="w-full max-w-4xl mx-auto px-6 pt-32 pb-20 text-center flex-1 flex flex-col items-center justify-center min-h-[85vh]">
        
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-zinc-400 mb-8 tracking-wide">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-zinc-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-zinc-300"></span>
            </span>
            Chirper v2.0 is now live
        </div>

        <h1 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-semibold tracking-tighter text-white mb-6 leading-[1.1]">
            Less noise. <br class="hidden sm:block" /> 
            <span class="text-transparent bg-clip-text bg-zinc-600">More clarity.</span>
        </h1>

        <p class="text-lg md:text-xl text-zinc-400 max-w-2xl mb-10 leading-relaxed font-light">
            A minimalist micro-blogging platform designed for developers and creators. Share your thoughts without the visual clutter.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
            <a href="#" class="px-8 py-4 bg-white text-black text-sm font-semibold rounded-full hover:scale-105 transition-transform duration-300 shadow-[0_0_40px_-15px_rgba(255,255,255,0.4)]">
                Start Writing Now
            </a>
            <a href="#" class="px-8 py-4 bg-transparent border border-white/20 text-white text-sm font-semibold rounded-full hover:bg-white/5 transition-colors duration-300">
                Explore Feed
            </a>
        </div>
        
    </div>

    <div class="absolute inset-0 -z-10 h-full w-full bg-[#0a0a0a]">
        <div class="absolute bottom-0 left-0 right-0 top-0 bg-[radial-gradient(circle_500px_at_50%_40%,#1c1c1c,transparent)]"></div>
    </div>
</x-layout>