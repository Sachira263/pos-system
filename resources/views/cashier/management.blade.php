<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6 text-blue-900">Cashier Management</h1>

        <!-- Notifications -->
        @if(session('message'))
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-800 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded relative mb-4" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Balance Card -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-6 border-t-4 border-blue-600">
            <h2 class="text-xl font-semibold text-blue-900 mb-2">Current Balance</h2>
            <p class="text-4xl font-bold {{ $balance >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                Rs. {{ number_format($balance, 2) }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Cash In Form -->
            <div class="bg-white p-6 rounded-lg shadow-lg border-l-4 border-blue-500">
                <h2 class="text-xl font-semibold mb-4 text-blue-700">Cash In</h2>
                <form action="{{ url('/cash-in') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="amount_in">Amount</label>
                        <input type="number" step="0.01" name="amount" id="amount_in" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="desc_in">Description</label>
                        <input type="text" name="description" id="desc_in" placeholder="e.g. Starting Float" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full transition duration-200">
                        Add Cash
                    </button>
                </form>
            </div>

            <!-- Cash Out Form -->
            <div class="bg-white p-6 rounded-lg shadow-lg border-l-4 border-blue-400">
                <h2 class="text-xl font-semibold mb-4 text-blue-600">Cash Out</h2>
                <form action="{{ url('/cash-out') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="amount_out">Amount</label>
                        <input type="number" step="0.01" name="amount" id="amount_out" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="desc_out">Description</label>
                        <input type="text" name="description" id="desc_out" placeholder="e.g. Bank Deposit" class="shadow appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full transition duration-200">
                        Remove Cash
                    </button>
                </form>
            </div>
        </div>

        <!-- History Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-blue-600">
            <div class="px-6 py-4 border-b bg-linear-to-r from-blue-50 to-white">
                <h2 class="text-xl font-semibold text-blue-900">Transaction History</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-blue-200 bg-blue-100 text-left text-xs font-semibold text-blue-900 uppercase tracking-wider">Date</th>
                        <th class="px-5 py-3 border-b-2 border-blue-200 bg-blue-100 text-left text-xs font-semibold text-blue-900 uppercase tracking-wider">Type</th>
                        <th class="px-5 py-3 border-b-2 border-blue-200 bg-blue-100 text-left text-xs font-semibold text-blue-900 uppercase tracking-wider">Amount</th>
                        <th class="px-5 py-3 border-b-2 border-blue-200 bg-blue-100 text-left text-xs font-semibold text-blue-900 uppercase tracking-wider">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr class="hover:bg-blue-50 transition duration-150">
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $movement->created_at->format('Y-m-d H:i') }}</p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight {{ $movement->type === 'in' ? 'text-blue-900' : 'text-blue-700' }}">
                                <span aria-hidden="true" class="absolute inset-0 {{ $movement->type === 'in' ? 'bg-blue-200' : 'bg-blue-100' }} opacity-50 rounded-full"></span>
                                <span class="relative uppercase">{{ $movement->type }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap font-bold">
                                {{ $movement->type === 'in' ? '+' : '-' }} Rs. {{ number_format($movement->amount, 2) }}
                            </p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">{{ $movement->description }}</p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-500">
                            No movements found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
