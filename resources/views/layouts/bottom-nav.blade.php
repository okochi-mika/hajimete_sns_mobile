@auth
<nav class="bottom-nav d-md-none">
    <a href="{{ route('posts.index') }}" class="bottom-nav-item {{ request()->routeIs('posts.*') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('posts.*') ? 'bi-house-fill' : 'bi-house' }}"></i>
        <span>ホーム</span>
    </a>
    <a href="{{ route('bookmarks.index') }}" class="bottom-nav-item {{ request()->routeIs('bookmarks.*') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('bookmarks.*') ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
        <span>ブックマーク</span>
    </a>
    <a href="{{ route('profile.show') }}" class="bottom-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('profile.*') ? 'bi-person-fill' : 'bi-person' }}"></i>
        <span>プロフィール</span>
    </a>
</nav>
@endauth
