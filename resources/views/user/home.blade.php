<x-app-layout>
    <div class="container py-5">
        <h1 class="fw-bold text-primary">Welcome to TokoKu 👋</h1>
        <p class="lead">You are logged in as a regular user.</p>

        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Go to Admin Dashboard</a>
        </div>
    </div>
</x-app-layout>
