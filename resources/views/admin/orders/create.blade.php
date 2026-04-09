<form action="{{ route('admin.orders.store') }}" method="POST">
    @csrf

    <select name="user_id">
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
    </select>

    <select name="restaurant_id">
        @foreach($restaurants as $restaurant)
            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
        @endforeach
    </select>

    <button>Create Order</button>
</form>
