<template>

    <div>
        <NavBar />
    </div>


    <div class="w-full flex flex-row mt-10 pl-3 mt-24 ">
        <div class="w-1/5 flex flex-col ">
            <div class="w-full">
                <h2 class="text-3xl">
                    Hi {{$page.props.auth.user.first_name}}!
                </h2>
            </div>

            <div class="w-full gap-y-10 flex flex-col mt-10 font-bold text-xl">
                <Link class="group" :href="route('users.all_coaches')" v-if=" this.$page.props.auth.user.role_id ==3">
                    <svg class="inline" width="31" height="31" viewBox="0 0 12 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.625 10.125C9.67578 10.125 11.375 11.8242 11.375 13.875V19.5C11.375 20.5547 10.4961 21.375 9.5 21.375V28.875C9.5 29.9297 8.62109 30.75 7.625 30.75H3.875C2.82031 30.75 2 29.9297 2 28.875V21.375C0.945312 21.375 0.125 20.5547 0.125 19.5V13.875C0.125 11.8242 1.76562 10.125 3.875 10.125H7.625ZM5.75 8.25C3.64062 8.25 2 6.60938 2 4.5C2 2.44922 3.64062 0.75 5.75 0.75C7.80078 0.75 9.5 2.44922 9.5 4.5C9.5 6.60938 7.80078 8.25 5.75 8.25Z" fill="#061534"/>
                    </svg>
                    <span class="group-hover:-ml-1 ml-1 transition-all duration-50">
                         Choose Your Coach
                    </span>
                    <!-- <div class="opacity-0 group-hover:opacity-100 border-2 transition-opacity duration-50  border-pink-600 relative -mt-3 -z-10 w-[60%] ml-[30px] "> </div> -->
                </Link>

                <Link class="group" :href="route('proposals.index')" v-if=" this.$page.props.auth.user.role_id ==2">
                    <svg class="inline" width="31" height="31" viewBox="0 0 12 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.625 10.125C9.67578 10.125 11.375 11.8242 11.375 13.875V19.5C11.375 20.5547 10.4961 21.375 9.5 21.375V28.875C9.5 29.9297 8.62109 30.75 7.625 30.75H3.875C2.82031 30.75 2 29.9297 2 28.875V21.375C0.945312 21.375 0.125 20.5547 0.125 19.5V13.875C0.125 11.8242 1.76562 10.125 3.875 10.125H7.625ZM5.75 8.25C3.64062 8.25 2 6.60938 2 4.5C2 2.44922 3.64062 0.75 5.75 0.75C7.80078 0.75 9.5 2.44922 9.5 4.5C9.5 6.60938 7.80078 8.25 5.75 8.25Z" fill="#061534"/>
                    </svg>
                    <span class="group-hover:-ml-1 ml-1 transition-all duration-50">
                        Coaching Requests
                    </span>
                </Link>
                <Link class="group" :href="route('notes.index')">
                    <svg class="inline" width="30" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.125 15.75C13.125 14.7539 13.9453 13.875 15 13.875C15.9961 13.875 16.875 14.7539 16.875 15.75C16.875 16.8047 15.9961 17.625 15 17.625C13.9453 17.625 13.125 16.8047 13.125 15.75ZM15 0.75C15.9961 0.75 16.875 1.62891 16.875 2.625V3.26953C22.3242 4.08984 26.6602 8.42578 27.4805 13.875H28.125C29.1211 13.875 30 14.7539 30 15.75C30 16.8047 29.1211 17.625 28.125 17.625H27.4805C26.6602 23.1328 22.3242 27.4688 16.875 28.2891V28.875C16.875 29.9297 15.9961 30.75 15 30.75C13.9453 30.75 13.125 29.9297 13.125 28.875V28.2891C7.61719 27.4688 3.28125 23.1328 2.46094 17.625H1.875C0.820312 17.625 0 16.8047 0 15.75C0 14.7539 0.820312 13.875 1.875 13.875H2.46094C3.28125 8.42578 7.61719 4.08984 13.125 3.26953V2.625C13.125 1.62891 13.9453 0.75 15 0.75ZM13.125 24.4805V23.25C13.125 22.2539 13.9453 21.375 15 21.375C15.9961 21.375 16.875 22.2539 16.875 23.25V24.4805C20.2734 23.7773 22.9688 21.082 23.6719 17.625H22.5C21.4453 17.625 20.625 16.8047 20.625 15.75C20.625 14.7539 21.4453 13.875 22.5 13.875H23.6719C22.9688 10.4766 20.2734 7.78125 16.875 7.07812V8.25C16.875 9.30469 15.9961 10.125 15 10.125C13.9453 10.125 13.125 9.30469 13.125 8.25V7.07812C9.66797 7.78125 6.97266 10.4766 6.26953 13.875H7.5C8.49609 13.875 9.375 14.7539 9.375 15.75C9.375 16.8047 8.49609 17.625 7.5 17.625H6.26953C6.97266 21.082 9.66797 23.7773 13.125 24.4805Z" fill="#061534"/>
                    </svg>
                    <span class="group-hover:-ml-1 ml-1 transition-all duration-50">
                         My Journal
                    </span>
                    <!-- <div class="opacity-0 group-hover:opacity-100 border-2 transition-opacity duration-50  border-pink-600 relative -mt-3 -z-10 w-[60%] ml-[30px] "> </div> -->
                </Link>

                <Link class="group" :href="route('sessions.index')" v-if=" this.$page.props.auth.user.role_id ==2">
                    <svg class="inline" width="31" height="31" viewBox="0 0 12 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.625 10.125C9.67578 10.125 11.375 11.8242 11.375 13.875V19.5C11.375 20.5547 10.4961 21.375 9.5 21.375V28.875C9.5 29.9297 8.62109 30.75 7.625 30.75H3.875C2.82031 30.75 2 29.9297 2 28.875V21.375C0.945312 21.375 0.125 20.5547 0.125 19.5V13.875C0.125 11.8242 1.76562 10.125 3.875 10.125H7.625ZM5.75 8.25C3.64062 8.25 2 6.60938 2 4.5C2 2.44922 3.64062 0.75 5.75 0.75C7.80078 0.75 9.5 2.44922 9.5 4.5C9.5 6.60938 7.80078 8.25 5.75 8.25Z" fill="#061534"/>
                    </svg>
                    <span class="group-hover:-ml-1 ml-1 transition-all duration-50">
                        Coaching Assignments
                    </span>
                </Link>
                <Link class="group" :href="route('goals.index')" v-if=" this.$page.props.auth.user.role_id ==3">
                    <svg class="inline" width="30" height="31" viewBox="0 0 30 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.75 29.8125V2.625C3.75 1.62891 2.87109 0.75 1.875 0.75C0.820312 0.75 0 1.62891 0 2.625V29.8125C0 30.3398 0.410156 30.75 0.9375 30.75H2.8125C3.28125 30.75 3.75 30.3398 3.75 29.8125ZM3.63281 2.27344L3.75 2.33203V2.625C3.75 2.50781 3.69141 2.39062 3.63281 2.27344ZM29.0625 11.6484C29.5898 11.8242 30 12.3516 30 12.9375C30 13.582 29.5898 14.0508 29.0625 14.2852L5.625 22.8984V2.97656L29.0625 11.6484Z" fill="#061534"/>
                    </svg>
                    <span class="group-hover:-ml-1 ml-1 transition-all duration-50">
                         Goals And Tasks
                    </span>
                    <!-- <div class="opacity-0 group-hover:opacity-100 border-2 transition-opacity duration-50  border-pink-600 relative -mt-3 -z-10 w-[60%] ml-[30px] "> </div> -->
                </Link>
            </div>
        </div>

        <div class="w-4/5 px-2">
            <slot/>
        </div>

    </div>


</template>


<script>
import NavBar from "@/Components/Navigation/NavBar.vue";
import {Link} from "@inertiajs/vue3";
export default {
    name: "UserLayout",
    components: {Link, NavBar}
}
</script>

<style scoped>

</style>
