@php
    $authUser = Auth::user();
    $userFotoUrl = !empty($authUser->foto) ? asset($authUser->foto) : null;
    $userInitial = strtoupper(substr($authUser->name ?? 'U', 0, 1));
@endphp
<!-- MODAL SETTING AKUN -->
<div id="modal-account-settings" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 max-h-[90dvh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Setting Akun</h3>
                <p class="text-[11px] text-slate-500">Perbarui foto profil, data diri, atau kata sandi</p>
            </div>
            <button type="button" onclick="closeAccountModal()" class="text-slate-400 hover:text-slate-600 p-1">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div id="account-settings-msg" class="hidden mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs"></div>

        <form onsubmit="submitAccountSettings(event)" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <!-- Upload Foto Profil -->
            <div class="flex items-center gap-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                <div class="w-16 h-16 rounded-full overflow-hidden bg-[#0b2447] text-sky-300 flex items-center justify-center font-extrabold text-xl shrink-0 border-2 border-sky-400/50">
                    <img id="account-foto-preview" src="{{ $userFotoUrl ?? '' }}" alt="Foto Profil"
                        class="w-full h-full object-cover {{ $userFotoUrl ? '' : 'hidden' }}">
                    <span id="account-foto-initial" class="{{ $userFotoUrl ? 'hidden' : '' }}">{{ $userInitial }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <label for="account_foto" class="block font-semibold text-slate-700 mb-1">Foto Profil</label>
                    <input type="file" id="account_foto" name="foto" accept="image/png,image/jpeg,image/webp"
                        class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#0275d8] file:text-white hover:file:bg-sky-600 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">JPG, PNG, atau WEBP (maks. 2MB)</p>
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="account_name" class="block font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" id="account_name" name="name" required value="{{ $authUser->name ?? '' }}"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
            </div>

            <!-- No HP -->
            <div>
                <label for="account_phone" class="block font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" id="account_phone" name="phone" value="{{ $authUser->phone ?? '' }}" placeholder="08xxxxxxxxxx"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
            </div>

            <!-- Ganti Kata Sandi (Opsional) -->
            <div class="pt-2 border-t border-slate-100 space-y-3">
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Ganti Kata Sandi (Opsional)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="account_password" class="block font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                        <input type="password" id="account_password" name="password" placeholder="Min. 8 karakter"
                            class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
                    </div>
                    <div>
                        <label for="account_password_confirmation" class="block font-semibold text-slate-700 mb-1">Konfirmasi</label>
                        <input type="password" id="account_password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi"
                            class="w-full px-3.5 py-2 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-sky-500 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeAccountModal()"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" id="btn-save-account"
                    class="bg-[#0275d8] hover:bg-sky-600 text-white font-semibold px-5 py-2 rounded-xl transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
