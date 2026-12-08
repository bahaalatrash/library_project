<table>
    <th>
        <tr>
            <td>User Name</td>
            <td>Status</td>
            <td>Total Price</td>
            <td>Order Date</td>
            <td>Actions</td>

        </tr>
    </th>
    <tbody>
        @foreach ($requests as $request)
            <tr>
                <td>{{ $request->user->name }}</td>
                <td>{{ $request->status }}</td>
                <td>{{ $request->total_price }}</td>
                <td>{{ $request->order_date }}</td>
                <td>
                    <a href="{{ route('requests.show', $request->id) }}">View</a>
                    <a href="{{ route('requests.edit', $request->id) }}">Edit</a>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>
