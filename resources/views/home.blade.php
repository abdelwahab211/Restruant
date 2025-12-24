<x-app-layout>

    {{-- Page Header --}}
    <x-slot name="header" style="background: gray">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Our Menu
        </h2>
    </x-slot>

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Hero Section --}}
    <div style="background-image: url('{{ asset('images/hero.jpeg') }}');background-size: cover; background-position: center; height: 70vh; position: relative;">
        {{-- Overlay --}}
        <div style="background-color: rgba(0,0,0,0.6); height: 100%; width: 100%; display: flex; align-items: center; justify-content: center; text-align: center;">
            <div class="text-white">
                <h1 class="display-4 fw-bold">Welcome to Our Arhur's Restaurant</h1>
                <p class="lead">Best Fresh meals</p>
                <a href="#menu" class="btn btn-primary btn-lg mt-3">
                    View Menu
                </a>
            </div>
        </div>
    </div>

    {{-- Menu Section --}}
    <div id="menu" class="container my-5">

        {{-- Categories --}}
        <div class="text-center mb-4">
            @foreach($categories as $category)
                <a href="{{ route('category.filter', $category->id) }}"
                   class="btn btn-outline-primary m-1">
                    {{ $category->name }}
                </a>
            @endforeach

            <a href="{{ route('home') }}" class="btn btn-outline-secondary m-1">
                Show All
            </a>
        </div>

        {{-- Meals --}}
        <div class="row">
            @forelse($meals as $meal)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">

                        {{-- Image --}}
                        <a href="{{ route('meal.show', $meal->id) }}">
                            @if($meal->image)
                                <img
                                    src="{{ asset('storage/' . $meal->image) }}"
                                    class="card-img-top"
                                    alt="{{ $meal->name }}"
                                    style="height:220px; object-fit:cover;">
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column">

                            {{-- Title --}}
                            <h5 class="card-title">
                                <a href="{{ route('meal.show', $meal->id) }}"
                                   class="text-decoration-none text-dark">
                                    {{ $meal->name }}
                                </a>
                            </h5>

                            <p class="card-text">
                                {{ \Illuminate\Support\Str::limit($meal->description, 100) }}
                            </p>

                            <p class="fw-bold mt-auto">
                                ${{ number_format($meal->price, 2) }}
                            </p>

                            <p class="text-muted">
                                Category: {{ $meal->category->name }}
                            </p>

                            <a href="{{ route('meal.show', $meal->id) }}"
                               class="btn btn-primary w-100 mt-2">
                                View Details
                            </a>

                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No meals For Now.</p>
            @endforelse
        </div>

    </div>

</x-app-layout>
