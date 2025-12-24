<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $meal->name }}
        </h2>
    </x-slot>

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container my-5">

        <a href="{{ route('home') }}" class="btn btn-secondary mb-4">
            ⬅ Back to Menu
        </a>

        <div class="row">
            {{-- Image --}}
            <div class="col-md-6">
                @if($meal->image)
                    <img
                        src="{{ asset('storage/' . $meal->image) }}"
                        class="img-fluid rounded shadow"
                        alt="{{ $meal->name }}"
                        style="max-height:420px; object-fit:cover;">
                @endif
            </div>

            {{-- Details --}}
            <div class="col-md-6">
                <h2>{{ $meal->name }}</h2>

                <p class="text-muted">
                    Category: {{ $meal->category->name }}
                </p>

                <p>{{ $meal->description }}</p>

                <h4 class="text-success fw-bold">
                    ${{ number_format($meal->price, 2) }}
                </h4>

                <button class="btn btn-primary mt-3" disabled>
                    Order Now
                </button>
            </div>
        </div>

    </div>

</x-app-layout>
