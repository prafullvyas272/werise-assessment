<template>
    <div class="nav-bar-mainlayout">
        <GuestNavBar />
    </div>
    <div class="w-full">
        <slot/>
    </div>
        <!-- <ChatWidget /> -->
</template>


<script>
import GuestNavBar from "@/Components/Navigation/GuestNavBar.vue";
//import ChatWidget from "@/Components/ChatWidget.vue";

export default {
    name: "GuestMainLayout",
    components: { GuestNavBar},
}
</script>

<style scoped>
    .nav-bar-mainlayout{
        padding-bottom: 50px;
    }
    .w-full{
        /* padding-top: 50px; */
        position: relative;
    }
</style>
