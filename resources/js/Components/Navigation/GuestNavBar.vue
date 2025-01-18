<template>

    <Toast />
    <div class="w-full bg-gradient-to-r from-[#DDB7FF] via-[#FFD7F5] via-[#FFF8E3] to-[#FF83DF] px-10 flex flex-row fixed top-0 z-10">
        <div class="w-1/6">
            <Link :href="route('profile.me')">
                    <img class="w-20 h-20 mt-2" src="/images/logo.png" alt="" style="">
            </Link>
        </div>
        <div class="w-3/6" v-if="$page.props.auth.user">
            
        </div>
        <div class="w-2/6" v-if="$page.props.auth.user">
            <ul class="flex-row flex h-full items-center justify-evenly">
                <li>
                    <!-- <svg width="19" height="27" viewBox="0 0 19 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.9531 0.683594C15.7031 0.683594 18.75 3.67188 18.75 7.42188C18.75 10 17.2852 12.3438 15 13.5156L10.3125 16.2695V17.5C10.3125 18.5547 9.43359 19.375 8.4375 19.375C7.38281 19.375 6.5625 18.5547 6.5625 17.5V15.1562C6.5625 14.5117 6.85547 13.9258 7.44141 13.5742L13.1836 10.2344C14.3555 9.64844 15 8.59375 15 7.42188C15 5.78125 13.5938 4.43359 11.9531 4.43359H5.625C4.57031 4.43359 3.75 5.25391 3.75 6.30859C3.75 7.24609 2.87109 8.125 1.875 8.125C0.820312 8.125 0 7.30469 0 6.30859C0 3.20312 2.51953 0.683594 5.625 0.683594H11.9531ZM8.4375 22.1875C9.72656 22.1875 10.7812 23.3008 10.7812 24.5312C10.7812 25.8203 9.72656 26.875 8.4375 26.875C7.08984 26.875 6.09375 25.8789 6.09375 24.5312C6.09375 23.2422 7.08984 22.1875 8.4375 22.1875Z" fill="white"/>
                    </svg> -->
                </li>
                <li>
                    <div class="">
                        <h4 class="font-extrabold ms-6 text-sm">Powered By</h4>
                        <div class="ms-4">
                            <img class="w-10 h-auto ms-6 mt-2" src="/images/img_1.png" alt="">
                        </div>
                    </div>
                </li>
                <!-- <li v-if="this.$page.props.auth.user.role_id==2 || $page.props.auth.user.role_id===1 ">
                    <Link :href="route('calendar')">
                        <svg class="w-8 h-8  text-white hover:text-purple-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z" clip-rule="evenodd"/>
                        </svg>
                    </Link>
                </li>
                <li>
                    <DropdownMenu>
                        <DropdownMenuContent class="px-0">
                            <DropdownMenuItem class="min-h-[60px] border-b-2 border-gray-300 rounded-none" v-for="proposal in this.$page.props.proposals">
                                <Link :href="route('proposals.show' , proposal.id)"> New <b>Proposal</b> From {{proposal.student.first_name}} {{proposal.student.last_name}}</Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem class="min-h-[60px] border-b-2 border-gray-300 rounded-none" v-for="session in this.$page.props.sessions">
                                <Link :href="route('sessions.show' , session.id)"> New <b>Session</b>  From {{session.student.first_name}} {{session.student.last_name}}</Link>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>




                </li> -->
                <li >
                    <DropdownMenu>
                        <DropdownMenuTrigger>
                            <div class="rounded-full">
                                <img 
                                    class="rounded-full flex bg-white w-10 h-10 object-contain" 
                                    :src="'/storage/' + $page.props.auth.user.image" 
                                    @error="$event.target.src='/images/default/placeholder.png'" 
                                    alt="User Profile"
                                    />

                            </div>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent>
                            <DropdownMenuItem @click="this.logout">Logout</DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>


                </li>
            </ul>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

import {DropdownMenu, DropdownMenuTrigger , DropdownMenuItem, DropdownMenuContent} from "@/shadcn/ui/dropdown-menu";
import Toast from "primevue/toast";
import { watch } from 'vue';


export default {
    name: "GuestNavBar",
    components: {DropdownMenu, Link, DropdownMenuItem, DropdownMenuContent, DropdownMenuTrigger , Toast},
    methods:{
        logout(){
            this.$inertia.post(route('logout'))
        }
    },
    mounted() {
        if (this.$page.props.flash?.success) {
            this.$toast.add({ severity: 'success', summary: 'Success', detail: this.$page.props.flash.success, life: 3000 });
        }
        if (this.$page.props.flash?.error) {
            this.$toast.add({severity: 'error', summary: 'Error', detail: this.$page.props.flash.error, life: 3000});
        }
        if (this.$page.props.flash?.warning) {
            this.$toast.add({ severity: 'warn', summary: 'Warning', detail: this.$page.props.flash.warning, life: 3000 });
        }
        if (this.$page.props.flash?.info) {
            this.$toast.add({ severity: 'info', summary: 'Info', detail: this.$page.props.flash.info, life: 3000 });
        }



        watch(() => this.$page.props.flash, (new_flash) =>
        {

            if (new_flash?.success) {
                this.$toast.add({ severity: 'success', summary: 'Success', detail: new_flash.success, life: 3000 });
            }
            if (new_flash?.error) {
                this.$toast.add({ severity: 'error', summary: 'Error', detail: new_flash.error, life: 3000 });
            }
            if (new_flash?.warning) {
                this.$toast.add({ severity: 'warn', summary: 'Warning', detail: new_flash.warning, life: 3000 });
            }
            if (new_flash?.info) {
                this.$toast.add({ severity: 'info', summary: 'Info', detail: new_flash.info, life: 3000 });
            }

        }, { deep: true });
    },

}
</script>


<style scoped>

</style>
