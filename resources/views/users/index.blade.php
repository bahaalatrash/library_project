<table>
    <th>
        <tr>
            <td>Name</td>
            <td>Phone</td>
            <td>Role</td>
            <td>Address</td>
            <td>Actions</td>

        </tr>
    </th>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->role }}</td>
                <td>{{ $user->address }}</td>
                <td>
                    <a href="{{ route('users.show', $user->id) }}">View</a>
                    <a href="{{ route('users.edit', $user->id) }}">Edit</a>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

