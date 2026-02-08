<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB Client</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-dark-base {
            background-color: #1f2029;
        }

        .bg-dark-input {
            background-color: #353849;
        }
    </style>
</head>

<body class="bg-dark-base min-h-screen flex font-sans antialiased text-gray-300">

    <div class="hidden md:flex w-1/2 relative flex-col justify-between p-16 text-white bg-cover bg-center"
        style="background-image: url('https://c4.wallpaperflare.com/wallpaper/705/826/351/digital-digital-art-artwork-illustration-ricodz-hd-wallpaper-preview.jpg');">

        <div class="absolute inset-0 bg-indigo-900/40 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

        <div class="relative z-10 flex justify-between items-center">
            <span class="font-bold text-xl tracking-wider">API DEMO</span>
        </div>

        <div class="relative z-10">
            <h2 class="text-5xl font-bold leading-tight mb-4">WEB API Test</h2>
            <p class="text-indigo-100 text-lg max-w-md">Standard POST Request Handler. Simulating a full page reload
                submission.</p>

            <div class="flex gap-2 mt-8">
                <div class="h-1.5 w-8 bg-white rounded-full"></div>
                <div class="h-1.5 w-2 bg-white/40 rounded-full"></div>
                <div class="h-1.5 w-2 bg-white/40 rounded-full"></div>
            </div>
        </div>
    </div>

    <div class="w-full md:w-1/2 flex items-center justify-center p-8 bg-dark-base">
        <div class="w-full max-w-md space-y-8">

            <div class="text-center md:text-left">
                <h1 class="text-4xl font-bold text-white mb-2">Create account</h1>
                <p class="text-sm text-gray-400">Enter your details below</p>
            </div>

            <form action="web_server.php" method="POST" class="space-y-6">

                <div class="space-y-5">
                    <div class="relative">
                        <input type="text" name="name" required placeholder="Name"
                            class="w-full bg-dark-input border border-gray-700 text-white text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block p-4 placeholder-gray-500 transition-all outline-none">
                    </div>

                    <div class="relative">
                        <input type="email" name="email" required placeholder="Email"
                            class="w-full bg-dark-input border border-gray-700 text-white text-sm rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 block p-4 placeholder-gray-500 transition-all outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="w-full text-white bg-indigo-600 hover:bg-indigo-700 font-bold rounded-xl text-sm px-5 py-4 text-center transition-all shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40">
                    Create account
                </button>
            </form>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div
                    class="p-4 text-sm text-green-400 bg-green-900/20 border border-green-800 rounded-xl text-center animate-pulse">
                    User added successfully via WEB!
                </div>
            <?php endif; ?>
    
        </div>
    </div>
</body>

</html>