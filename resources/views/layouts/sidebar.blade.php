<div class="sidebar">
    <h4 class="text-center py-3">Foodie</h4>

    <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
    <a href="{{ route('admin.orders.index') }}">🍔 Orders</a>
    <a href="{{ route('admin.order_items.index') }}">🍕 Order Items</a>
    <a href="{{ route('admin.products') }}">🍕 Products</a>
    <a href="{{ route('admin.restaurants.index') }}">🏪 Restaurants</a>
    <a href="{{ route('admin.users.index') }}">👥 Users</a>
    <a href="{{ route('admin.settings') ?? '#' }}">⚙️ Settings</a>
</div>
