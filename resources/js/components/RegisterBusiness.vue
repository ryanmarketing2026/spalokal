<template>
    <main class="min-h-screen bg-white px-5 py-10 text-slate-900 sm:px-8 lg:py-14">
        <div class="mx-auto max-w-[1480px]">
            <header class="mb-8 border-b border-slate-200 pb-6">
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Register Your Spa Business</h1>
                <p class="mt-2 text-slate-600">Spa owner / business registration</p>
            </header>

            <nav aria-label="Registration steps" class="mb-8">
                <ol class="grid grid-cols-5 gap-2">
                    <li v-for="(step, index) in steps" :key="step.label">
                        <button
                            type="button"
                            class="flex w-full items-center gap-2 text-left text-xs sm:text-sm"
                            :disabled="index + 1 > currentStep"
                            :aria-current="index + 1 === currentStep ? 'step' : undefined"
                            @click="goToStep(index + 1)"
                        >
                            <span
                                class="flex size-7 shrink-0 items-center justify-center rounded-full border text-xs font-medium"
                                :class="index + 1 <= currentStep ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-300 bg-white text-slate-500'"
                            >{{ index + 1 }}</span>
                            <span class="hidden text-slate-700 sm:inline">{{ step.label }}</span>
                        </button>
                    </li>
                </ol>
                <div class="mt-3 h-1 w-full bg-slate-100" aria-hidden="true">
                    <div class="h-1 bg-slate-900 transition-all" :style="{ width: `${(currentStep / steps.length) * 100}%` }"></div>
                </div>
                <p class="mt-2 text-sm text-slate-600" aria-live="polite">Step {{ currentStep }} of {{ steps.length }} · {{ steps[currentStep - 1].title }}</p>
            </nav>

            <form class="space-y-10" @submit.prevent="submitRegistration">
                <section v-show="currentStep === 1" :ref="(element) => (stepPanels[0] = element)" aria-labelledby="business-information-title" class="space-y-5">
                    <div>
                        <h2 id="business-information-title" class="text-xl font-semibold">A. Business Information</h2>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="business-name" class="mb-2 block text-sm font-medium">Registered Business Name</label>
                            <input id="business-name" v-model="form.businessName" class="form-field" autocomplete="organization" required>
                        </div>
                        <div>
                            <label for="business-type" class="mb-2 block text-sm font-medium">Business Type</label>
                            <input id="business-type" v-model="form.businessType" class="form-field" required>
                        </div>
                        <div>
                            <label for="owner-name" class="mb-2 block text-sm font-medium">Business Owner / Authorized Representative</label>
                            <input id="owner-name" v-model="form.ownerName" class="form-field" autocomplete="name" required>
                        </div>
                        <div>
                            <label for="business-phone" class="mb-2 block text-sm font-medium">Business Contact Number</label>
                            <input id="business-phone" v-model="form.businessPhone" type="tel" class="form-field" autocomplete="tel" required>
                        </div>
                        <div>
                            <label for="business-email" class="mb-2 block text-sm font-medium">Business Email</label>
                            <input id="business-email" v-model="form.businessEmail" type="email" class="form-field" autocomplete="email" required>
                        </div>
                    </div>
                </section>

                <section v-show="currentStep === 2" :ref="(element) => (stepPanels[1] = element)" aria-labelledby="business-location-title" class="space-y-5">
                    <h2 id="business-location-title" class="text-xl font-semibold">B. Business Location</h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="region" class="mb-2 block text-sm font-medium">Region</label>
                            <input id="region" v-model="form.region" class="form-field" required>
                        </div>
                        <div>
                            <label for="province" class="mb-2 block text-sm font-medium">Province</label>
                            <input id="province" v-model="form.province" class="form-field" required>
                        </div>
                        <div>
                            <label for="city" class="mb-2 block text-sm font-medium">City / Municipality</label>
                            <input id="city" v-model="form.city" class="form-field" required>
                        </div>
                        <div>
                            <label for="maps-location" class="mb-2 block text-sm font-medium">Google Maps Location</label>
                            <input id="maps-location" v-model="form.mapsLocation" type="url" class="form-field" placeholder="https://maps.google.com/...">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="mb-2 block text-sm font-medium">Complete Business Address</label>
                            <textarea id="address" v-model="form.address" rows="3" class="form-field" required></textarea>
                        </div>
                    </div>
                </section>

                <section v-show="currentStep === 3" :ref="(element) => (stepPanels[2] = element)" aria-labelledby="business-details-title" class="space-y-5">
                    <h2 id="business-details-title" class="text-xl font-semibold">C. Business Details</h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="description" class="mb-2 block text-sm font-medium">Business Description</label>
                            <textarea id="description" v-model="form.description" rows="4" class="form-field" required></textarea>
                        </div>
                        <div>
                            <label for="rooms" class="mb-2 block text-sm font-medium">Number of Treatment Rooms</label>
                            <input id="rooms" v-model.number="form.rooms" type="number" min="1" class="form-field" required>
                        </div>
                        <div>
                            <label for="hours" class="mb-2 block text-sm font-medium">Operating Hours</label>
                            <input id="hours" v-model="form.hours" class="form-field" placeholder="e.g. Monday–Sunday, 9:00 AM–9:00 PM" required>
                        </div>
                        <div>
                            <label for="business-logo" class="mb-2 block text-sm font-medium">Business Logo</label>
                            <input id="business-logo" type="file" accept="image/*" class="form-field" @change="captureFile('business_logo', $event)">
                            <p class="mt-1 text-xs text-slate-500">Upload business logo</p>
                        </div>
                        <div>
                            <label for="business-photos" class="mb-2 block text-sm font-medium">Business Photos</label>
                            <input id="business-photos" type="file" accept="image/*" multiple class="form-field" @change="captureFiles('business_photos', $event)">
                            <p class="mt-1 text-xs text-slate-500">Upload reception, treatment rooms and facilities</p>
                        </div>
                    </div>
                </section>

                <section v-show="currentStep === 4" :ref="(element) => (stepPanels[3] = element)" aria-labelledby="verification-title" class="space-y-5">
                    <div>
                        <h2 id="verification-title" class="text-xl font-semibold">D. Verification Documents</h2>
                        <p class="mt-1 text-sm text-slate-600">Upload clear copies for business verification.</p>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="dti-sec" class="mb-2 block text-sm font-medium">DTI or SEC registration (as applicable)</label>
                            <input id="dti-sec" type="file" accept=".pdf,image/*" class="form-field" required @change="captureFile('dti_sec_registration', $event)">
                        </div>
                        <div>
                            <label for="business-permit" class="mb-2 block text-sm font-medium">Mayor's / Business Permit</label>
                            <input id="business-permit" type="file" accept=".pdf,image/*" class="form-field" required @change="captureFile('business_permit', $event)">
                        </div>
                        <div>
                            <label for="owner-id" class="mb-2 block text-sm font-medium">Valid ID of owner or authorized representative</label>
                            <input id="owner-id" type="file" accept=".pdf,image/*" class="form-field" required @change="captureFile('owner_valid_id', $event)">
                        </div>
                        <div>
                            <label for="bir-registration" class="mb-2 block text-sm font-medium">BIR registration (if applicable)</label>
                            <input id="bir-registration" type="file" accept=".pdf,image/*" class="form-field" @change="captureFile('bir_registration', $event)">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="additional-permits" class="mb-2 block text-sm font-medium">Additional permits required by local authorities</label>
                            <input id="additional-permits" type="file" accept=".pdf,image/*" multiple class="form-field" @change="captureFiles('additional_permits', $event)">
                        </div>
                    </div>
                </section>

                <section v-show="currentStep === 5" :ref="(element) => (stepPanels[4] = element)" aria-labelledby="account-security-title" class="space-y-5">
                    <h2 id="account-security-title" class="text-xl font-semibold">E. Account Security</h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="full-name" class="mb-2 block text-sm font-medium">Full Name</label>
                            <input id="full-name" v-model="form.fullName" class="form-field" autocomplete="name" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="account-email" class="mb-2 block text-sm font-medium">Account Email</label>
                            <input id="account-email" v-model="form.accountEmail" type="email" class="form-field" autocomplete="email" required>
                        </div>
                        <div>
                            <label for="account-password" class="mb-2 block text-sm font-medium">Password</label>
                            <input id="account-password" v-model="form.password" type="password" class="form-field" autocomplete="new-password" minlength="8" required>
                        </div>
                        <div>
                            <label for="confirm-password" class="mb-2 block text-sm font-medium">Confirm Password</label>
                            <input id="confirm-password" v-model="form.confirmPassword" type="password" class="form-field" autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>
                    <label class="flex items-start gap-3 text-sm leading-6 text-slate-700">
                        <input v-model="form.acceptedTerms" type="checkbox" class="mt-1 size-4 rounded border-slate-300 text-slate-900 focus:ring-slate-500" required>
                        <span>I confirm that the business information is accurate and agree to SpaLokal's Merchant Terms and Privacy Policy.</span>
                    </label>
                </section>

                <div class="flex items-center justify-between gap-4 border-t border-slate-200 pt-6">
                    <p v-if="errorMessage" role="alert" class="mb-4 text-sm text-red-700">{{ errorMessage }}</p>
                    <p v-if="successMessage" role="status" class="mb-4 text-sm text-green-800">{{ successMessage }}</p>
                    <button v-if="currentStep > 1" type="button" class="rounded-md border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-900 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2" @click="previousStep">
                        Back
                    </button>
                    <button v-if="currentStep < steps.length" type="button" class="ml-auto rounded-md border border-slate-900 bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2" @click="nextStep">
                        Continue
                    </button>
                    <button v-else type="submit" class="ml-auto rounded-md border border-slate-900 bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                        Submit for Verification
                    </button>
                </div>
            </form>
        </div>
    </main>
</template>

<script setup>
import { reactive, ref } from 'vue';

const steps = [
    { label: 'Business Info', title: 'Business Information' },
    { label: 'Location', title: 'Business Location' },
    { label: 'Details', title: 'Business Details' },
    { label: 'Documents', title: 'Verification Documents' },
    { label: 'Security', title: 'Account Security' },
];
const currentStep = ref(1);
const stepPanels = [];

const form = reactive({
    fullName: '',
    businessName: '',
    businessType: 'Massage Spa',
    ownerName: '',
    businessPhone: '',
    businessEmail: '',
    region: '',
    province: '',
    city: '',
    address: '',
    mapsLocation: '',
    description: '',
    rooms: 1,
    hours: '',
    accountEmail: '',
    password: '',
    confirmPassword: '',
    acceptedTerms: false,
});

const uploads = reactive({
    business_logo: null,
    business_photos: [],
    dti_sec_registration: null,
    business_permit: null,
    owner_valid_id: null,
    bir_registration: null,
    additional_permits: [],
});

const errorMessage = ref('');
const successMessage = ref('');

function captureFile(key, event) {
    uploads[key] = event.target.files?.[0] ?? null;
}

function captureFiles(key, event) {
    uploads[key] = Array.from(event.target.files ?? []);
}

function goToStep(step) {
    if (step < currentStep.value) {
        currentStep.value = step;
        errorMessage.value = '';
        successMessage.value = '';
    }
}

function previousStep() {
    goToStep(currentStep.value - 1);
}

function nextStep() {
    const invalidField = stepPanels[currentStep.value - 1]?.querySelector(':invalid');

    if (invalidField) {
        invalidField.reportValidity();
        return;
    }

    currentStep.value += 1;
    errorMessage.value = '';
    successMessage.value = '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function submitRegistration() {
    successMessage.value = '';
    errorMessage.value = '';

    if (form.password !== form.confirmPassword) {
        errorMessage.value = 'Passwords do not match.';
        return;
    }

    const payload = new FormData();
    const fields = {
        name: form.fullName,
        account_email: form.accountEmail,
        password: form.password,
        password_confirmation: form.confirmPassword,
        business_name: form.businessName,
        business_type: form.businessType,
        owner_name: form.ownerName,
        business_contact_number: form.businessPhone,
        business_email: form.businessEmail,
        region: form.region,
        province: form.province,
        city: form.city,
        address: form.address,
        google_maps_location: form.mapsLocation,
        description: form.description,
        treatment_rooms: form.rooms,
        operating_hours: form.hours,
        accepted_terms: form.acceptedTerms ? '1' : '0',
    };

    Object.entries(fields).forEach(([key, value]) => payload.append(key, String(value ?? '')));

    Object.entries(uploads).forEach(([key, value]) => {
        if (Array.isArray(value)) {
            value.forEach((file) => payload.append(`${key}[]`, file));
        } else if (value) {
            payload.append(key, value);
        }
    });

    try {
        const response = await fetch('/register-business', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: payload,
        });
        const result = await response.json();

        if (!response.ok) {
            errorMessage.value = Object.values(result.errors ?? {})[0]?.[0] ?? result.message ?? 'Unable to submit your registration.';
            return;
        }

        window.location.assign(result.redirect_url ?? '/register-business/completed');
    } catch {
        errorMessage.value = 'Unable to reach the server. Please try again.';
    }
}
</script>
