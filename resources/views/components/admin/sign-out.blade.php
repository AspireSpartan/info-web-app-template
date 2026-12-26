<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button {{ $attributes }}>Sign out</button>
</form>
