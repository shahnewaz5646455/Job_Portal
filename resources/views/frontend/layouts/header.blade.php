<style>
    .navbar {
    background-color: var(--bg-white);
    padding: 1rem 0;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    font-family: 'Inter', sans-serif; /* Clean UI font */
}

.navbar .container {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 20px;
}

.navbar-brand {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    text-decoration: none;
    letter-spacing: -0.5px;
}

.nav {
    list-style: none;
    display: flex;
    gap: 2rem;
    margin: 0;
    padding: 0;
}

.nav-link {
    text-decoration: none;
    color: var(--text-light);
    font-weight: 500;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.nav-link:hover {
    color: var(--primary-color);
}

/* Subtle "Active" underline effect */
.nav-item {
    position: relative;
}

.nav-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -5px;
    left: 0;
    background-color: var(--primary-color);
    transition: width 0.3s ease;
}

.nav-link:hover::after {
    width: 100%;
}
</style>

<nav class="navbar">
	<div class="container">
		<a class="navbar-brand" href="{{ url('/') }}">Job Portal</a>
		<ul class="nav">
			<li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
			<li class="nav-item"><a class="nav-link" href="#">Jobs</a></li>
			<li class="nav-item"><a class="nav-link" href="#">About</a></li>
		</ul>
	</div>
</nav>
