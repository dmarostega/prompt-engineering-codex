<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const submit = () => form.post('/register');
</script>

<template>
  <main class="mx-auto flex min-h-screen max-w-md items-center px-4">
    <form class="card w-full space-y-4" @submit.prevent="submit">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Validade Alerta</p>
        <h1 class="text-2xl font-bold">Criar conta</h1>
        <p class="text-sm text-slate-500">Crie um acesso e configure sua primeira loja em seguida.</p>
      </div>

      <label class="block text-sm font-medium">
        Nome
        <input v-model="form.name" class="mt-1 w-full rounded-lg border p-2" required>
      </label>
      <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>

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

      <label class="block text-sm font-medium">
        Confirmar senha
        <input v-model="form.password_confirmation" class="mt-1 w-full rounded-lg border p-2" required type="password">
      </label>

      <button class="btn-primary w-full" type="submit" :disabled="form.processing">Criar conta</button>

      <p class="text-center text-sm text-slate-600">
        Já tem conta?
        <Link class="font-semibold text-emerald-700" href="/login">Entrar</Link>
      </p>
    </form>
  </main>
</template>
