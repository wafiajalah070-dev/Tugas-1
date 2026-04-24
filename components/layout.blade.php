<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - Chirper' : 'Chirper' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Instrument Sans"', 'sans-serif'],
                    },
                    colors: {
                        // Custom dark mode background color (Very dark gray, almost black)
                        background: '#0a0a0a', 
                    }
                }
            }
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-zinc-300 font-sans antialiased selection:bg-white selection:text-black min-h-screen flex flex-col relative">

    <nav class="fixed top-8 inset-x-0 mx-auto w-max z-50 px-4">
        <div class="bg-[#121212]/80 backdrop-blur-xl border border-white/10 rounded-full px-2 py-2 flex items-center justify-between gap-8 shadow-2xl">
            
            <a href="/" class="pl-4 font-semibold text-white flex items-center gap-2">
                <div class="w-4 h-4 bg-white rounded-full"></div> Chirper
            </a>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-zinc-400">
                <a href="#" class="hover:text-white transition-colors duration-200">About</a>
                <a href="#" class="hover:text-white transition-colors duration-200">Updates</a>
            </div>

            <div class="flex items-center gap-2 pr-1">
                <a href="#" class="hidden sm:block px-4 py-2 text-sm font-medium text-white hover:text-zinc-300 transition-colors">Log in</a>
                <a href="#" class="px-5 py-2 text-sm font-semibold bg-white text-black rounded-full hover:bg-zinc-200 transition-colors">
                    Sign Up
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full flex flex-col">
        {{ $slot }}
    </main>

    <footer class="w-full border-t border-white/5 py-8 mt-auto">
      <div class="max-w-6xl mx-auto px-6 text-center text-xs font-medium text-zinc-600">
          <p>
              © {{ date('Y') }} Chirper. Built with Laravel. ❤️ by Muhammad Nasrullahil Wafi (230170130)
          </p>
      </div>
    </footer>
</body>
</html>