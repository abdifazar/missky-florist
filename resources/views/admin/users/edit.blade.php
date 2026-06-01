<x-app-layout>

<x-slot name="header">
<h2 class="font-bold text-xl">Edit User</h2>
</x-slot>

<div class="p-6 max-w-xl">

<form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-4">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $user->name }}"
class="w-full border p-2 rounded">

<input type="email" name="email" value="{{ $user->email }}"
class="w-full border p-2 rounded">

<input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
class="w-full border p-2 rounded">

<select name="role" class="w-full border p-2 rounded">
<option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
<option value="karyawan" {{ $user->role=='karyawan'?'selected':'' }}>Karyawan</option>
<option value="pelanggan" {{ $user->role=='pelanggan'?'selected':'' }}>Pelanggan</option>
</select>

<button class="bg-yellow-500 text-white px-4 py-2 rounded">
Update
</button>

</form>

</div>

</x-app-layout>