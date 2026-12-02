<footer class="mt-24 lg:mt-32 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto bg-ink-900 text-white rounded-t-[45px] px-6 sm:px-10 lg:px-16 pt-14 pb-10">

        <!-- Baris atas: logo, tautan, ikon sosial -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <svg class="w-8 h-8" viewBox="-32 -32 64 64" aria-hidden="true">
                    <path fill="#B9FF66" d="M0-30C3-10 10-3 30 0 10 3 3 10 0 30-3 10-10 3-30 0-10-3-3-10 0-30Z" />
                </svg>
                <span class="text-2xl font-medium">RAM Prince</span>
            </a>

            <!-- Ikon sosial: ganti href dengan akun sebenarnya -->
            <div class="flex items-center gap-5">
                <a href="#" aria-label="LinkedIn" class="w-[30px] h-[30px] rounded-full bg-white text-ink-900 flex items-center justify-center text-[13px] font-bold leading-none hover:bg-brand">in</a>
                <a href="#" aria-label="Facebook" class="w-[30px] h-[30px] rounded-full bg-white text-ink-900 flex items-center justify-center hover:bg-brand">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M13.5 21v-7.5H16l.5-3h-3V8.6c0-.9.3-1.5 1.6-1.5H16.6V4.4C16.3 4.4 15.4 4.3 14.4 4.3c-2.2 0-3.7 1.3-3.7 3.8v2.4H8.2v3h2.5V21z" />
                    </svg>
                </a>
                <a href="#" aria-label="X (Twitter)" class="w-[30px] h-[30px] rounded-full bg-white text-ink-900 flex items-center justify-center hover:bg-brand">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M18.2 3H21l-6.5 7.4L22 21h-6l-4.7-6.1L5.9 21H3l7-8L2.5 3h6.1l4.3 5.7zM17.1 19h1.6L7.8 4.9H6.1z" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Baris tengah: kontak + berlangganan -->
        <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            <div class="space-y-5">
                <span class="inline-block bg-brand text-ink-900 text-xl font-medium px-2 rounded-[7px]">Kontak:</span>
                <!-- Ganti dengan kontak sebenarnya -->
                <p class="text-[17px]">Email: sybnainulkrm@gmail.com</p>
                <p class="text-[17px]">Telepon: 0812-0000-0000</p>
                <p class="text-[17px] max-w-xs">Alamat: Probolinggo, Jawa Timur, Indonesia</p>
            </div>

            <form action="#" onsubmit="return false" class="rounded-[14px] bg-[#292A32] p-6 sm:p-10 flex flex-col sm:flex-row gap-5">
                <label for="f-email" class="sr-only">Email</label>
                <input id="f-email" type="email" placeholder="Email"
                    class="flex-1 min-w-0 rounded-[14px] border border-white bg-transparent text-white placeholder:text-white/70 px-7 py-5 text-[17px]">
                <button type="submit"
                    class="rounded-[14px] bg-brand text-ink-900 px-7 py-5 text-[17px] hover:bg-white transition-colors whitespace-nowrap">
                    Berlangganan kabar
                </button>
            </form>
        </div>

        <!-- Baris bawah -->
        <div class="mt-12 pt-8 border-t border-white flex flex-col sm:flex-row gap-3 sm:gap-8 text-[17px]">
            <p>© {{ date('Y') }} RAM Prince. Seluruh hak cipta dilindungi.</p>
            <a href="{{ route('documentation') }}" class="underline underline-offset-4 hover:text-brand">Kebijakan privasi</a>
        </div>
    </div>
</footer>