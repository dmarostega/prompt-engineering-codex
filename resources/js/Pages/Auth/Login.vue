<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => form.post('/login');
</script>

<template>
  <main class="mx-auto flex min-h-screen max-w-md items-center px-4">
    <form class="card w-full space-y-4" @submit.prevent="submit">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Validade Alerta</p>
        <h1 class="text-2xl font-bold">Entrar</h1>
        <p class="text-sm text-slate-500">Acesse sua loja para revisar produtos próximos do vencimento.</p>
      </div>

      <label class="block text-sm font-medium">
        E-mail
        <input v-model="form.email" class="mt-1 w-full rounded-lg border p-2" required type="email">
      </label>
      <p v-if="form.errors.email" class="text-sm text-red-600">{{ form.errors.email }}</p>

      <label class="block text-sm font-medium">
        Senha
        <input v-model="form.password" class="mt-1 w-full rounded-lg border p-2" required type="password">
      </label>
      <p v-if="form.errors.password" class="text-sm text-red-600">{{ form.errors.password }}</p>

      <label class="flex items-center gap-2 text-sm text-slate-600">
        <input v-model="form.remember" class="rounded border-slate-300" type="checkbox">
        Manter conectado
      </label>

      <button class="btn-primary w-full" type="submit" :disabled="form.processing">Entrar</button>

      <p class="text-center text-sm text-slate-600">
        Ainda não tem conta?
        <Link class="font-semibold text-emerald-700" href="/register">Criar conta</Link>
      </p>
    </form>
  </main>
</template>
