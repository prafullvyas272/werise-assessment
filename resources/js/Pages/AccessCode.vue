<script setup>
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Link, useForm } from '@inertiajs/vue3';
import InputField from "@/Components/InputField.vue";

import { usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const { props } = usePage();

defineProps({
   error: { type: String, default: '' },
    accessCode: { type: String, default: '' }
});

const form = useForm({
    accessCode: '',
});

const submit = () => {
    form.post(route('save.access-code'), {
        onFinish: () => form.reset('accessCode'),
    });
};

const errors = ref(props.error || {});
console.log(props.accessCode,'dasdghg');

</script>

<template>
    <div class=" absolute top-0 left-10 w-1/4">
        <img class="w-32 h-auto mt-2" src="/images/logo.png" alt="">
        <div class="">
            <h4 class="font-extrabold ms-6">Powered By</h4>
            <div class="ms-4">
                <img class="w-12 h-auto ms-6 mt-2" src="/images/img_1.png" alt="">
            </div>
        </div>
    </div>

    

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900 bg-cover bg-no-repeat">
        <div class="w-full z-10 sm:max-w-lg overflow-hidden sm:rounded-lg mt-6 px-6 py-10 text-center bg-white rounded-xl hide-on-mobile">
            <h1 class="text-4xl font-bold">Access Code</h1>

            <form @submit.prevent="submit" class="mt-10">
                <div>
                    <InputField
                        id="accessCode"
                        type="text"
                        class="mt-1 block w-full bg-transparent max-w-xs m-auto"
                        v-model="form.accessCode"
                        required
                        autofocus
                        placeholder="Access Code"
                    />

                    <!-- Show error for accessCode if present -->
                    <!-- <InputError class="mt-2" :message="form.errors.accessCode" /> -->
                    <!-- <InputError v-if="errors.accessCode" class="mt-2" :message="errors.accessCode" /> -->
                    <InputError v-if="errors.accessCode" class="mt-2" :message="errors.errors" />
                </div>

                <div class="flex items-center justify-center mt-4">
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                    >
                        Forgot your password?
                    </Link>
                </div>
                <div class="w-full items-center justify-center flex text-center mt-5">
                    <PrimaryButton class="py-2 w-[48%] ms-4 unify_button rounded-full text-s font-bold text-black" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Redeem Code
                    </PrimaryButton>
                </div>
            </form>
        </div>

        <div class="w-full z-10 sm:max-w-lg overflow-hidden sm:rounded-lg mt-20 px-6 py-10 text-center bg-white rounded-xl centered-box mobile-device-only">
            <p class="mt-3">
                Please login on your laptop for a better user experience
            </p>
        </div>
    </div>
</template>

<style scoped>
.centered-box {
    display: flex;
    justify-content: center;
    align-items: center;
    outline-style: solid;
    outline-color: lightgray;
    padding: 10px;
    margin: 10px;
    text-align: center;
    margin-top: 100px;
    color: #091532;
    font-family: 'Poppins', sans-serif;
    font-weight: bold;
}

.mobile-device-only {
    display: none;
}

@media screen and (max-width: 699px) {
    .centered-box {
        width: 95%;
    }
    .mobile-device-only {
        display: block;
        width: 95%;
    }
    .hide-on-mobile {
        display: none;
    }
}

.min-h-screen {
    background-image: url('/images/signup_bg.jpg');
}

@media screen and (max-width: 499px) {
    .new-guy-image {
        display: none;
    }
    .min-h-screen {
        margin-top: 10rem;
    }
}
</style>
