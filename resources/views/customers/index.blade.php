<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Customer Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 p-8">
    
    <div class="max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800">Customer List</h1> 
        <div class="flex justify-between items-center mb-6">    
            
            
            <a href="{{ route('customers.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition duration-200">
               + Create Customer
            </a>
            {{-- search --}}
                <form action="{{ route('customers.index') }}" method="GET" class="ml-4">
                    <input type="text" name="search" placeholder="Search..." 
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition duration-200">
                        Search
                    </button>
                </form>
        </div>


        <div class="bg-white shadow-md rounded-xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-700">
                    @foreach ($customers as $customer)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-blue-600">{{ $customer->customer_code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ $customer->customer_name }}</td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-gray-500">{{ $customer->email }}</div>
                                <div class="text-xs">{{ $customer->phone }}</div>
                            </td>
                            <td class="px-6 py-4 truncate max-w-xs">{{ $customer->address }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $customer->city }}, {{ $customer->province }}
                                <span class="text-gray-400 text-xs">({{ $customer->postal_code }})</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($customer->status == 1)
                                    <span class="px-2 py-1 text-xs font-bold leading-none text-green-700 bg-green-100 rounded-full">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-bold leading-none text-red-700 bg-red-100 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                <a href="{{ route('customers.edit', $customer->id) }}" 
                                   class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</a>
                                
                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 font-medium"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus customer ini?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>