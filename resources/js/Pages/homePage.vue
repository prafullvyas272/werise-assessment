<template>
    <div class="h-screen w-full flex items-center justify-center bg-gradient-to-br from-white to-pink-400 relative">
        <div class="flex flex-col gap-1 items-center absolute top-0 start-5 mt-5">
            <img src="/images/logo.png" class="h-28 object-cover w-40" alt="">  
            <span class="text-sm font-bold font-sans">Powered By</span>
            <h1 class="text-xl font-bold font-sans">Unify</h1>
        </div>
            <div class="h-50vh bg-white  bg-opacity-50 w-2/5 flex items-center justify-center gap-16 p-3 -mt-0">
                    <Link :href="route('login')" class="bg-white flex item-center text-center justify-center text-xl font-bold font-sans w-52 p-5">
                        Existing Users Login
                    </Link>
                    <Link :href="route('register')" class="bg-white flex item-center text-center justify-center text-xl font-bold font-sans w-52 p-5">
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