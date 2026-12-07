<template>
    <nav class="navbar navbar-expand-lg navbar-dark student-navbar mb-4 shadow">
        <div class="container position-relative">
            <Link class="navbar-brand student-brand me-lg-3" href="/student/dashboard">
                <img
                    v-if="$page.props.school.logo_url"
                    class="student-brand-logo"
                    :src="$page.props.school.logo_url"
                    :alt="`Logo ${$page.props.school.name}`"
                >
                <span v-else class="student-brand-mark" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 3 1 8.5 12 14l8-4v5h2V8.5L12 3Zm-7 9.5V17c4.67 3.5 9.33 3.5 14 0v-4.5l-7 3.5-7-3.5Z"/>
                    </svg>
                </span>
                <span class="student-brand-name">{{ $page.props.school.name }}</span>
            </Link>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                </ul>
                <form class="d-flex" v-if="$page.props.auth.student">
                    <Link href="/logout" method="POST" class="btn btn-secondary shadow" as="button">logout</Link>
                </form>
            </div>
        </div>
    </nav>
    <div class="container">
        <slot />
    </div>
</template>

<script>

    //import Link
    import { Link } from '@inertiajs/inertia-vue3';

    export default {

        //register components
        components: {
            Link
        },

    }

</script>

<style>
.student-navbar {
    background: linear-gradient(90deg, #35106f, #7e22ce) !important;
}

.student-brand {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    color: #ffffff !important;
}

.student-brand-logo {
    width: 52px;
    height: 52px;
    border-radius: 0.75rem;
    object-fit: contain;
    background: rgba(255, 255, 255, 0.96);
    padding: 0.25rem;
}

.student-brand-mark {
    display: inline-flex;
    width: 52px;
    height: 52px;
    align-items: center;
    justify-content: center;
    border-radius: 0.75rem;
    background: rgba(255, 255, 255, 0.96);
    color: #6b21a8;
}

.student-brand-mark svg {
    width: 34px;
    height: 34px;
}

.student-brand-name {
    font-weight: 700;
    letter-spacing: 0.01em;
}
</style>
