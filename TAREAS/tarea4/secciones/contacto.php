
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-amber-200/80 shadow-md space-y-5">
        <div class="text-center">
            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-2 text-xl">
                <i class="fa-solid fa-paper-plane"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">¡Mándame un mensaje!</h2>
            <p class="text-xs text-slate-500 mt-1">Procesado de forma asíncrona en PHP mediante AJAX POST</p>
        </div>

        <form id="contact-form" onsubmit="sendContactForm(event)" class="space-y-4">
            <div>
                <label for="contact-name" class="block text-xs font-bold text-slate-700 mb-1">Tu nombre *</label>
                <input type="text" id="contact-name" required placeholder="Ej: María López" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="contact-email" class="block text-xs font-bold text-slate-700 mb-1">Tu correo electrónico *</label>
                <input type="email" id="contact-email" required placeholder="tuemail@gmail.com" class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            <div>
                <label for="contact-msg" class="block text-xs font-bold text-slate-700 mb-1">Mensaje o Consulta *</label>
                <textarea id="contact-msg" rows="3" required placeholder="¡Hola Marco! Te escribo para consultar..." class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-400"></textarea>
            </div>

            <button type="submit" id="btn-submit" class="w-full py-2.5 px-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-bold rounded-xl shadow transition duration-200 flex items-center justify-center gap-2 text-sm">
                <span id="btn-label">Enviar Mensaje</span>
                <i id="btn-spinner" class="fa-solid fa-spinner fa-spin hidden"></i>
            </button>
        </form>
    </div>
</div>
