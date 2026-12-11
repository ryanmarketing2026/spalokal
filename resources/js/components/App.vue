<template>
    <main class="min-h-screen bg-white px-5 py-10 text-slate-900 sm:px-8 lg:py-16">
        <div class="mx-auto max-w-[1480px]">
            <header class="mb-10 border-b border-slate-200 pb-6">
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Create Your SpaLokal Account</h1>
                <p class="mt-2 text-slate-600">Customer registration</p>
            </header>

            <div class="mx-auto max-w-4xl">
                <form class="space-y-5" @submit.prevent="submitRegistration">
                    <div>
                        <label for="full-name" class="mb-2 block text-sm font-medium">Full Name</label>
                        <input id="full-name" v-model="form.fullName" autocomplete="name" required class="form-field" placeholder="Enter your full name">
                    </div>
                    <div>
                        <label for="mobile" class="mb-2 block text-sm font-medium">Mobile Number</label>
                        <input id="mobile" v-model="form.mobile" type="tel" autocomplete="tel" required class="form-field" placeholder="Enter your mobile number">
                    </div>
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">Email Address</label>
                        <input id="email" v-model="form.email" type="email" autocomplete="email" required class="form-field" placeholder="name@example.com">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                            <input id="password" v-model="form.password" type="password" autocomplete="new-password" required minlength="8" class="form-field" placeholder="At least 8 characters">
                        </div>
                        <div>
                            <label for="confirm-password" class="mb-2 block text-sm font-medium">Confirm Password</label>
                            <input id="confirm-password" v-model="form.confirmPassword" type="password" autocomplete="new-password" required minlength="8" class="form-field" placeholder="Re-enter your password">
                        </div>
                    </div>

                    <fieldset>
                        <legend class="mb-2 text-sm font-medium">Gender <span class="font-normal text-slate-500">(Optional)</span></legend>
                        <div class="flex flex-wrap gap-x-6 gap-y-3">
                            <label v-for="option in genderOptions" :key="option" class="inline-flex items-center gap-2 text-sm">
                                <input v-model="form.gender" type="radio" name="gender" :value="option" class="size-4 border-slate-300 text-slate-900 focus:ring-slate-500">
                                {{ option }}
                            </label>
                        </div>
                    </fieldset>

                    <div>
                        <label class="flex items-start gap-3 text-sm leading-6 text-slate-700">
                            <input v-model="form.agreed" type="checkbox" required class="mt-1 size-4 rounded border-slate-300 text-slate-900 focus:ring-slate-500">
                            <span>I agree to the <span class="underline underline-offset-2">Terms &amp; Conditions</span> and <span class="underline underline-offset-2">Privacy Policy</span>.</span>
                        </label>
                    </div>

                    <p v-if="errorMessage" role="alert" class="text-sm text-red-700">{{ errorMessage }}</p>
                    <p v-if="successMessage" role="status" class="text-sm text-green-800">{{ successMessage }}</p>
                    <button type="submit" class="w-full rounded-md border border-slate-900 bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 sm:w-auto">
                        Create Account
                    </button>
                </form>

            </div>
        </div>
    </main>
</template>

<script setup>
import { reactive, ref } from 'vue';

const genderOptions = ['Male', 'Female', 'Prefer not to say'];
const form = reactive({ fullName: '', mobile: '', email: '', password: '', confirmPassword: '', gender: '', agreed: false });
const errorMessage = ref('');
const successMessage = ref('');
function submitRegistration() {
    successMessage.value = '';

    if (form.password !== form.confirmPassword) {
        errorMessage.value = 'Passwords do not match.';
        return;
    }

    errorMessage.value = '';
    successMessage.value = 'Your registration details are ready.';
}
</script>
