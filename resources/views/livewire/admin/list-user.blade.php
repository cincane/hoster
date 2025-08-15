<div>
    <div class="bg-white p-4 rounded shadow">
    <h2 class="text-lg font-semibold mb-4">List of Registered Users</h2>

    <table class="w-full table-auto border">
        <thead>
        <tr class="bg-gray-100">
            <th class="p-2 text-left">#</th>
            <th class="p-2 text-left">Name</th>
            <th class="p-2 text-left">Username</th>
            <th class="p-2 text-left">Email</th>
            <th class="p-2 text-left">City</th>
            <th class="p-2 text-left">Phone</th>
            <th class="p-2 text-left">Verified</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $u)
            <tr class="border-t">
            <td class="p-2">{{ $u->id }}</td>
            <td class="p-2">{{ $u->name }}</td>
            <td class="p-2">{{ $u->username }}</td>
            <td class="p-2">{{ $u->email }}</td>
            <td class="p-2">{{ $u->city }}</td>
            <td class="p-2">{{ $u->phone }}</td>
            <td class="p-2">{{ $u->email_verified_at ? 'Yes' : 'No' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
    </div>

</div>


