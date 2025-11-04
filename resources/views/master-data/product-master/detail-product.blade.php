<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-white">
            {{ __('Product Detail') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto rounded-lg bg-white p-6 shadow-md">
            
            <!-- Back button -->
            <a href="{{ route('product-index') }}" class ="text-blue-500 hover:underline">← Back</a>

            <div class="mt-4">
                <h3 class="mb-4 text-2x1 font-semibold"> {{ $product->product_name }} </h3>
                <p><strong>ID:</strong> {{ $product->id }} </p>
                <p><strong>Unit:</strong> {{ $product->unit }} </p>
                <p><strong>Type:</strong> {{ $product->type }} </p>
                <p><strong>Information:</strong> {{ $product->information }} </p>
                <p><strong>Producer:</strong> {{ $product->producer }} </p>
            </div>
        </div>
    </div>
</x-app-layout>