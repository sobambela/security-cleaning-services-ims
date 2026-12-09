<script setup>
import { ref } from 'vue';

const props = defineProps({
    page: { type: String, required: true },
    props: { type: Object, default: () => ({}) },
});

const username = ref('');
const password = ref('');
const error = ref('');
const submitting = ref(false);
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

async function login() {
    error.value = '';
    submitting.value = true;

    try {
        const response = await fetch('/login', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ username: username.value, password: password.value }),
        });
        const result = await response.json();

        if (!response.ok) {
            error.value = result.errors?.username?.[0] ?? result.message ?? 'Unable to sign in.';
            return;
        }

        window.location.assign(result.redirect);
    } catch {
        error.value = 'Unable to sign in. Please try again.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <main v-if="page === 'login'" class="grid min-h-screen place-items-center bg-slate-950 px-6 py-12 text-slate-100">
        <section class="w-full max-w-md rounded-3xl border border-white/10 bg-white/[0.04] p-8 shadow-2xl">
            <a class="flex items-center gap-3 font-semibold tracking-wide" href="/">
                <span class="grid size-10 place-items-center rounded-xl bg-emerald-400 font-bold text-slate-950">Z</span>
                <span>Zingisa</span>
            </a>
            <h1 class="mt-10 text-2xl font-semibold">Sign in</h1>
            <p class="mt-2 text-sm text-slate-300">Use your active Zingisa account.</p>

            <form class="mt-8 space-y-5" @submit.prevent="login">
                <div>
                    <label class="mb-2 block text-sm font-medium" for="username">Username</label>
                    <input
                        id="username"
                        v-model="username"
                        autocomplete="username"
                        required
                        class="w-full rounded-xl border border-white/15 bg-slate-900 px-4 py-3 text-white outline-none focus:border-emerald-300"
                    >
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium" for="password">Password</label>
                    <input
                        id="password"
                        v-model="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-white/15 bg-slate-900 px-4 py-3 text-white outline-none focus:border-emerald-300"
                    >
                </div>
                <p v-if="error" role="alert" class="text-sm text-rose-300">{{ error }}</p>
                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full rounded-xl bg-emerald-400 px-4 py-3 font-semibold text-slate-950 transition hover:bg-emerald-300 disabled:cursor-wait disabled:opacity-60"
                >
                    {{ submitting ? 'Signing in…' : 'Sign in' }}
                </button>
            </form>
        </section>
    </main>

    <main v-else-if="page === 'sites'" class="min-h-screen bg-slate-950 px-6 py-10 text-slate-100 sm:px-10">
        <div class="mx-auto max-w-5xl">
            <header class="flex items-center justify-between gap-4">
                <a class="flex items-center gap-3 font-semibold tracking-wide" href="/">
                    <span class="grid size-10 place-items-center rounded-xl bg-emerald-400 font-bold text-slate-950">Z</span>
                    <span>Zingisa</span>
                </a>
                <form method="post" action="/logout">
                    <input type="hidden" name="_token" :value="csrfToken">
                    <button class="rounded-lg border border-white/15 px-4 py-2 text-sm hover:bg-white/10" type="submit">
                        Sign out
                    </button>
                </form>
            </header>

            <section class="mt-14">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-300">Master data</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight">Sites</h1>
                <p class="mt-3 text-slate-300">Active sites from the new application database.</p>
                <div v-if="props.sites.length" class="mt-8 grid gap-4 sm:grid-cols-2">
                    <article
                        v-for="site in props.sites"
                        :key="site.id"
                        class="rounded-2xl border border-white/10 bg-white/[0.04] p-5"
                    >
                        <h2 class="text-lg font-semibold">{{ site.name }}</h2>
                        <p v-if="site.notes" class="mt-2 whitespace-pre-wrap text-sm leading-6 text-slate-300">{{ site.notes }}</p>
                    </article>
                </div>
                <p v-else class="mt-8 rounded-2xl border border-dashed border-white/15 p-8 text-slate-300">
                    No active sites have been migrated yet.
                </p>
                <p class="mt-8 text-sm text-slate-500">
                    Read-only migration slice. The legacy database has not been connected.
                </p>
            </section>
        </div>
    </main>

    <main v-else class="min-h-screen bg-slate-950 px-6 py-10 text-slate-100 sm:px-10">
        <div class="mx-auto max-w-5xl">
            <header class="flex items-center justify-between gap-4">
                <a class="flex items-center gap-3 font-semibold tracking-wide" href="/">
                    <span class="grid size-10 place-items-center rounded-xl bg-emerald-400 font-bold text-slate-950">Z</span>
                    <span>Zingisa</span>
                </a>
                <a class="rounded-lg bg-emerald-400 px-4 py-2 font-semibold text-slate-950 hover:bg-emerald-300" href="/login">Sign in</a>
            </header>

            <section class="mt-20 max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-300">Laravel + Vue</p>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-6xl">A safer foundation for Zingisa operations.</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                    The new application is built alongside the existing portal. Business workflows move in tested slices;
                    the current portal remains unchanged.
                </p>
                <p class="mt-8 text-sm text-slate-400">First slice: secure sign-in and a read-only sites directory.</p>
            </section>
        </div>
    </main>
</template>

