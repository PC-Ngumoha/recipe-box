<nav class="bg-base-100 shadow-sm">
  <div class="flex flex-col md:flex-row justify-between items-center p-2 min-h-3 max-w-350 mx-auto">
    <div class="flex-1">
        <a href="/" class="btn btn-ghost text-xl">
            <div class="bg-terracotta p-2 rounded-xl"><x-fas-utensils class="w-4 h-4 text-paper"/></div>
            <span class="font-heading">Recipe Box</span>
        </a>
    </div>
    <div class="flex-none">
        <ul class="menu menu-horizontal gap-2 px-1 text-muted font-medium">
            <li><a href="/recipes" class="{{ request()->path() === 'recipes' ? 'text-terracotta' : '' }}">Recipes</a></li>
            <li><a href="/about" class="{{ request()->path() === 'about' ? 'text-terracotta' : '' }}">About</a></li>
            <li>
                <a href='/login' class="{{ request()->path() === 'login' ? 'text-terracotta' : '' }}">Login</a>
            </li>
            <li>
                <a href='/register' class="button bg-terracotta text-paper rounded-3xl">Register</a>
            </li>
        </ul>
    </div>
  </div>
</nav>