<template>
    <div class="h-screen w-full flex items-center justify-center relative werise-background">
        <div class="flex flex-col gap-1 items-center absolute top-0 start-5 mt-5">
            <img src="/images/logo.png" class="h-28 object-cover w-40" alt="">  
            <!-- <span class="text-sm font-bold font-sans">Powered By</span>
            <h1 class="text-xl font-bold font-sans">Unify</h1> -->
            <div class="">
            <h4 class="font-extrabold ms-6">Powered By</h4>
                <div class="ms-4">
                    <img class="w-12 h-auto ms-6 mt-2" src="/images/img_1.png" alt="">
                </div>
            </div>
        </div> 

        <!-- <div class=" absolute top-0 left-10 w-1/4">
        <img class="w-32 h-auto mt-2" src="/images/logo.png" alt="">
        <div class="">
            <h4 class="font-extrabold ms-6">Powered By</h4>
            <div class="ms-4">
                <img class="w-12 h-auto ms-6 mt-2" src="/images/img_1.png" alt="">
            </div>
        </div>
    </div> -->
            <div class="h-50vh bg-opacity-50 w-2/5 flex items-center justify-center gap-16 p-3 -mt-0">
                    <Link :href="route('login')" class="auth-button bg-white flex item-center text-center justify-center text-xl font-bold font-sans w-52 p-5">
                        Existing Users Login
                    </Link>
                    <Link :href="route('register')" class="auth-button bg-white flex item-center text-center justify-center text-xl font-bold font-sans w-52 p-5">
                        New User Take Assessment
                    </Link>
            </div>
    </div>
</template>
<script>
import { Link } from '@inertiajs/vue3';


    export default{
        name:"Home",
        components:{Link}
    }
</script>

<style>
    .auth-button {
        background: #9645DF !important;
        border: 0;
        color: #fff;
        box-shadow: 0px 0px 10px #aaa;
    }

    .werise-background {
        background-image: url(/images/signup_bg.jpg);
        position: fixed; /* Ensures it stays in place while scrolling */
        top: 0;
        left: 0;
        width: 100vw; /* Full viewport width */
        height: 100vh; /* Full viewport height */
      
        background-size: cover; /* Ensures the image covers the entire container */
        background-repeat: no-repeat; /* Prevents tiling of the image */
        background-position: center; /* Centers the image */
        z-index: -1; 
    }
</style>