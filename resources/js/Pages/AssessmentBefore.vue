<template>
    <div>
        <GuestNavBar />
    </div>

    <div class="mt-20 w-full flex flex-col bg-[url('/images/signup_bg.jpg')] pt-20 bg-cover items-center h-[90vh] ">
        <div class="w-[50%] px-20 bg-white rounded-xl flex flex-col  py-10 centered-box hide-on-mobile">
            <p class="mt-6">
                Please find a quiet, comfortable space where you can focus without distractions. Take your time and answer each of the 30    questions honestly for the most accurate results. Please do not refresh or close the page.
            </p>
            <a :href="route('assessments.create')" class="unify_button py-2 px-10 max-w-41 mt-10 mx-auto">  Lets Begin </a>

        </div>
        <div class="w-[50%] px-20 bg-white rounded-xl flex flex-col  py-10 centered-box mobile-device-only">
            <p class="mt-3">
                <!-- Please login on your desktop to complete the assessment -->
                Please login on your laptop for a better user experience
            </p>
        </div>

    </div>




</template>

<script>

import GuestNavBar from "@/Components/Navigation/GuestNavBar.vue";
import {Link} from "@inertiajs/vue3";
export default {
    name: "AssessmentBefore",
    components: {Link, GuestNavBar},
}
</script>


<style scoped>

tbody:before {
    content:"@";
    display:block;
    line-height:10px;
    text-indent:-99999px;
}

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

</style>
