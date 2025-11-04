    <x-app-layout>
        <x-slot name="header">
            <h2 class="text-xl font-semibold leading-tight text-white">
                {{ __('Dashboard') }}
            </h2>
        </x-slot>

        <div class="container p-4 mx-auto">
            <div class="overflow-x-auto">
                <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                    <input type="text" name="search" placeholder="Search products..."
                        class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" 
                        value="{{ request('search') }}">
                    <button type="submit"
                        class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-whiteshadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                        Search
                    </button>
                </form>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap justify-start gap-3 mt-4">
                    <a href="{{ route('product-create') }}"
                        class="px-5 py-2 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 transition-all duration-200">
                        Tambah Produk
                    </a>

                    <a href="{{ route('product-export-excel') }}"
                        class="px-5 py-2 bg-emerald-600 text-white font-medium rounded-lg shadow hover:bg-emerald-700 transition-all duration-200">
                        Export Excel
                    </a>

                    <a href="{{ route('product-export-pdf') }}"
                        class="px-5 py-2 bg-rose-600 text-white font-medium rounded-lg shadow hover:bg-rose-700 transition-all duration-200">
                        Export PDF
                    </a>

                    <a href="{{ route('product-export-image') }}"
                        class="px-5 py-2 bg-sky-600 text-white font-medium rounded-lg shadow hover:bg-sky-700 transition-all duration-200">
                        Export IMG
                    </a>
                </div>

                <table class="min-w-full mt-4 border border-collapse border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>ID</span>
                                <a href="{{ route('product-index', ['sort' => 'id', 'direction' => request('sort') === 'id' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'id')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>Product Name</span>
                                <a href="{{ route('product-index', ['sort' => 'product_name', 'direction' => request('sort') === 'product_name' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'product_name')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>Unit</span>
                                <a href="{{ route('product-index', ['sort' => 'unit', 'direction' => request('sort') === 'unit' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'unit')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>Type</span>
                                <a href="{{ route('product-index', ['sort' => 'type', 'direction' => request('sort') === 'type' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'type')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>Information</span>
                                <a href="{{ route('product-index', ['sort' => 'information', 'direction' => request('sort') === 'information' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'information')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>Qty</span>
                                <a href="{{ route('product-index', ['sort' => 'qty', 'direction' => request('sort') === 'qty' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'qty')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="relative px-4 py-2 text-left text-gray-600 border border-gray-200">
                                <span>Producer</span>
                                <a href="{{ route('product-index', ['sort' => 'producer', 'direction' => request('sort') === 'producer' && request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-blue-600">
                                    @if(request('sort') === 'producer')
                                        @if(request('direction') === 'asc')
                                            <!-- Ascending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                                            </svg>
                                        @else
                                            <!-- Descending -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    @else
                                        <!-- Default icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 opacity-40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 16h14"/>
                                        </svg>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $item)
                            <tr class="bg-white">
                                <td class="px-4 py-2 border border-gray-200">{{ $item->id }}</td>
                                <td class="px-4 py-2 border border-gray-200 hover:text-blue-500 hover:underline">
                                    <a href="{{ route ('product-detail', $item->id) }}"> {{ $item->product_name }} </a>
                                </td>
                                <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                                <td class="px-4 py-2 border border-gray-200">{{ $item->type }}</td>
                                <td class="px-4 py-2 border border-gray-200">{{ $item->information }}</td>
                                <td class="px-4 py-2 border border-gray-200">{{ $item->qty }}</td>
                                <td class="px-4 py-2 border border-gray-200">{{ $item->producer }}</td>
                                <td class="px-4 py-2 border border-gray-200">
                                    <a href="{{ route('product-edit', $item->id) }}"
                                        class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="px-2 text-red-600 hover:text-red-800"
                                        onclick="confirmDelete('{{ route('product-delete', $item->id) }}')">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                        <p class="mb-4 text-center text-2xl font-bold text-red-600">Products not found</p>
                        @endforelse
                    </tbody>
                </table>

                <form id="delete-form" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
                
                <div class="mt-4" >
                    <div class ="mt-4">
                        {{ $data->appends(['search' => request('search')])->links() }}
                    </div>
                </div>
            </div>
        </div>

        <script>
            function confirmDelete(deleteUrl) {
                console.log(deleteUrl);
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    // Membuat form DELETE dinamis
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = deleteUrl;

                    // Tambahkan CSRF token
                    let csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = '{{ csrf_token() }}';
                    form.appendChild(csrfInput);

                    // Tambahkan method spoofing DELETE
                    let methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);

                    // Submit form
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        </script>
    </x-app-layout>
