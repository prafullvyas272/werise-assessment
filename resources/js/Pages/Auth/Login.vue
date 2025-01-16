<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import InputField from "@/Components/InputField.vue";

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class=" absolute top-0 left-10 w-1/4">
        <img class="w-32 h-auto   mt-2" src="/images/logo.png" alt="">
        <!-- <img class="w-32 mt-2" src="/images/img_2.png" alt=""> -->
         <div class="">
            <h4 class="font-extrabold ms-2" > Powered By</h4>
                <div class="">
                    <img class="w-12 h-auto ms-6 mt-2" src="/images/img_1.png" alt="">
                </div>
         </div>
         
    </div>

    <!-- <img src="/images/new_guy.png"  alt="" class="new-guy-image absolute bottom-0 right-0 max-h-[600px] "> -->

    <Head title="Log in" />

    <div class="min-h-screen flex flex-col sm:justify-center
    items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900
     bg-cover
    bg-no-repeat
">


        <div class="w-full z-10 sm:max-w-lg   overflow-hidden sm:rounded-lg mt-6 px-6 py-10 text-center bg-white rounded-xl hide-on-mobile">
            <h1 class="text-4xl font-bold">Login</h1>

            <form @submit.prevent="submit" class="mt-10">
                <div>
                    <InputField
                        id="email"
                        type="email"
                        class="mt-1 block w-full bg-transparent max-w-xs m-auto"
                        v-model="form.email"
                        required
                        autofocus
                        placeholder="Email"
                        autocomplete="username"
                    />

                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <div class="mt-4">

                    <InputField
                        id="password"
                        type="password"
                        class="mt-1 block w-full bg-transparent max-w-xs m-auto"
                        v-model="form.password"
                        required
                        placeholder="Password"
                        autocomplete="current-password"
                    />

                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="block mt-4 ml-20">
                    <label class="flex items-center">
                        <Checkbox name="remember" class="" v-model:checked="form.remember" />
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                    </label>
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
                    <PrimaryButton  class="py-2  w-[48%] ms-4 unify_button rounded-full text-s font-bold text-black " :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Log in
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

.mobile-device-only{
    display: none;
}
@media screen and (max-width:699px) {
    .centered-box{
        width: 95%;
    }
    .mobile-device-only{
        display: block;
        width: 95%;
    }
    .hide-on-mobile{
        display: none;
    }
}

.min-h-screen{
    background-image: url('/images/signup_bg.jpg');
}
@media screen and (max-width: 499px) {
    .new-guy-image{
        display: none;
    }
    .min-h-screen{
        margin-top: 10rem;
    }
}
</style>