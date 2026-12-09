<x-admin-layout title="Change password" section="password">
    <header class="admin-page-heading"><div><span class="eyebrow">Your account</span><h1>Change <em>password.</em></h1><p>Keep your publishing account secure.</p></div></header>
    <div class="admin-panel admin-password-panel"><x-admin-errors /><form action="{{ route('admin.password.update') }}" method="POST" class="admin-form">
        @csrf
        @method('PUT')
        <div class="form-field"><label for="current_password">Current password</label><input type="password" id="current_password" name="current_password" required autocomplete="current-password" @error('current_password') aria-invalid="true" @enderror></div>
        <div class="form-field"><label for="password">New password</label><input type="password" id="password" name="password" required minlength="12" maxlength="1024" autocomplete="new-password" aria-describedby="password-help" @error('password') aria-invalid="true" @enderror><small id="password-help">Use at least 12 characters with uppercase and lowercase letters, a number, and a symbol.</small></div>
        <div class="form-field"><label for="password_confirmation">Confirm new password</label><input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"></div>
        <div><button class="button button-dark" type="submit">Update password <x-icon name="arrow-right" /></button></div>
    </form></div>
</x-admin-layout>
