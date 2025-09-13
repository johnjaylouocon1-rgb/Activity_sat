<div><h1 class ="text-2xl font-semibold mb-4">Users Table</h1>
    <table class="min-w-full bg-white border border-gray-200">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">ID</th>
                <th class="py-2 px-4 border-b">Name</th>
                <th class="py-2 px-4 border-b">Email</th>
                <th class="py-2 px-4 border-b">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="border-b py-2 px-4">{{ $user->id }}</td>
                <td class="border-b py-2 px-4">{{ $user->name }}</td>
                <td class="border-b py-2 px-4">{{ $user->email }}</td>
                <td class="border-b py-2 px-4">{{ $user->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>   

</div>
