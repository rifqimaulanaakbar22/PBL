<div id="loginPage"
 class="min-h-screen bg-gradient-to-br from-gray-900 via-black to-gray-800
        flex items-center justify-center p-4">

    <div class="bg-gray-800 rounded-3xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-orange-600
                        rounded-full flex items-center justify-center mx-auto mb-4">
                <img src="/webpbl/hmjnobg.png" alt="Logo" class="w-20 h-20 object-contain">
            </div>
            <h1 class="text-4xl font-bold text-orange-500 mb-2 mt-2">Selamat Datang</h1>
            <p class="text-gray-400">Sistem Informasi HMJ-Tekinfo</p>
        </div>

        <div class="space-y-4">
            <input id="loginUsername" type="text"
                   class="w-full px-5 py-3 bg-gray-900 border border-gray-700 rounded-2xl
                          focus:ring-2 focus:ring-orange-500 focus:outline-none"
                   placeholder="Username">

            <input id="loginPassword" type="password"
                   class="w-full px-5 py-3 bg-gray-900 border border-gray-700 rounded-2xl
                          focus:ring-2 focus:ring-orange-500 focus:outline-none"
                   placeholder="Password">

            <button onclick="handleLogin()"
                    class="w-full bg-gradient-to-r from-orange-500 to-orange-600
                           text-black py-3 rounded-2xl font-semibold
                           hover:from-orange-600 hover:to-orange-700 transition">
                Login
            </button>
        </div>
    </div>
</div>