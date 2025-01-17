<script setup>

import Dropdown from "primevue/dropdown";
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import {Head, useForm } from '@inertiajs/vue3';
import InputField from "@/Components/InputField.vue";
import Tabs from "@/shadcn/ui/tabs/Tabs.vue";
import TabsList from "@/shadcn/ui/tabs/TabsList.vue";
import TabsTrigger from "@/shadcn/ui/tabs/TabsTrigger.vue";
import {onMounted, ref} from 'vue';

defineProps({
    countries: Object,
})
const form = useForm({
    first_name: '',
    current_status:'',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
    gender:'',
    country_id:'',
    is_studying:false,
    role_id:3,
    hasTriedSubmit: false,
});
const current_step=ref(1);

const validateEmail = () => {
      // Simple email validation regex
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      // Check if email is valid
      if (emailPattern.test(form.email)) {
        // Clear error message if valid
        form.errors.email = null;
      } else {
        // Set error message if invalid
        form.errors.email = 'Please enter a valid email address';
      }
    };

const handleRoleChange = () => {
  if (form.role_id == 2) {
    submit()
  }else{
    //current_step.value = 4;
  }
};

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
        onError: (errors) => {
            current_step.value = 1;
        }
    });
};

const last_step=(value)=>{
    form.current_status=value
   // submit()
}

const validateFirstStep = () => {
  form.hasTriedSubmit = true;

  // Validation logic
  form.nameValid = !!form.first_name;
  form.lnameValid = !!form.last_name;
  form.emailValid = !!form.email;
  form.passwordValid = form.password && form.password.length >= 8;
  form.passwordConfirmValid = form.password === form.password_confirmation;


  if (form.nameValid  && form.lnameValid && form.emailValid && form.passwordValid && form.passwordConfirmValid) {
    current_step.value = 2;
  }
};


const max_date=ref(null)
onMounted(() => {
    var today = new Date();
    var minDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
    var formattedMinDate = minDate.toISOString().split('T')[0];

    max_date.value=formattedMinDate


})

</script>

<style scoped>
.active.p-4.rounded-2xl.text-gray-400{
    border: 2px solid gray;
}
.input-error {
    border: 2px solid red !important;
}
.error-text{
    color: red;
}
@media screen and (max-width:499px) {
    .new-guy-image{
        display: none;
    }
    .min-h-screen{
        padding-top: 9.5rem;
        background-image:url('');
        background-color:#fff;
    }
}
</style>

<template>
    <Head title="Register" />

    <div class=" absolute top-0 left-10 w-1/4">
        <img class="w-32 h-auto mt-2" src="/images/logo.png" alt="">
        <div class="">
            <h4 class="font-extrabold ms-6">Powered By</h4>
            <div class="ms-4">
                <img class="w-12 h-auto ms-6 mt-2" src="/images/img_1.png" alt="">
            </div>
        </div>
    </div>


    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900 bg-[url('/images/signup_bg.jpg')] bg-cover bg-no-repeat">



        <div class="w-full z-10 relative sm:max-w-lg mt-6 px-6 py-10  text-center bg-white rounded-xl">
            <h1 class="text-4xl font-bold" style="font-family: 'Poppins';color:#091532;">Sign Up</h1>
            <h2 class="text-3xl font-bold " style="font-family: 'Poppins';color:#091532;">Let's Get You Started</h2>


            <div  :class="{'opacity-0 -top-[1000px] absolute': current_step!==1}"  class="w-full flex flex-col transition-all duration-500">
                <!-- <Tabs  default-value="coach" class="w-full flex justify-center items-center flex-wrap mt-5 h-20">
                    <TabsList  class="flex flex-row gap-x-2 text-md p-0 bg-white ">
                        <TabsTrigger  value="coach" @click="form.role_id=2"  class="data-[state=active]:!bg-purple-700 data-[state=active]:!text-white rounded  border-2 border-purple-200  p-3 ">
                            Register As Coach
                        </TabsTrigger>
                        <TabsTrigger  value="user" @click="form.role_id=3" class="data-[state=active]:!bg-purple-700 data-[state=active]:!text-white rounded  border-2 border-purple-200 p-3 ">
                            Register as Professional / Individual
                        </TabsTrigger>
                    </TabsList>
                </Tabs> -->
                <div class="mt-5">
                    <InputField
                        id="first_name"
                        type="text"
                        placeholder="First Name"
                        class="mt-1 block border-purple-200 w-full bg-transparent max-w-xs m-auto"
                        :class="{'form-control': true,'input-error': form.hasTriedSubmit && !form.nameValid}"
                        v-model="form.first_name"
                        required
                        autofocus
                        maxlength="25"
                        autocomplete="first_name"
                    />
                    <InputError class="mt-2" :message="form.errors.first_name" />
                </div>
                <div class="mt-4">
                    <InputField
                        id="last_name"
                        type="text"
                        placeholder="Last Name"
                        class="mt-1 block border-purple-200 w-full bg-transparent max-w-xs m-auto"
                        :class="{'form-control': true,'input-error': form.hasTriedSubmit && !form.lnameValid}"
                        v-model="form.last_name"
                        required
                        maxlength="25"
                        autocomplete="last_name"
                    >
                    </InputField>
                    <InputError class="mt-2" :message="form.errors.last_name" />
                    <InputError class="mt-2" :message="firstNameErrorMessage" />
                </div>
                <div class="mt-4">
                    <InputField
                        id="email"
                        type="email"
                        placeholder="Email"
                        class="mt-1 block w-full border-purple-200 bg-transparent max-w-xs m-auto"
                        :class="{'form-control': true,'input-error': form.hasTriedSubmit && !form.emailValid}"
                        v-model="form.email"
                        @input="validateEmail"
                        required
                        autocomplete="email"
                    >
                    </InputField>

                    <!-- <InputError v-if="errors.email" class="mt-2" :message="form.errors.email" /> -->
                    <InputError v-if="form.errors.email" class="mt-2" :message="form.errors.email" />
                </div>
                <div class="mt-4">

                    <InputField
                        id="password"
                        type="password"
                        class="mt-1 block w-full border-purple-200 bg-transparent max-w-xs m-auto"
                        :class="{'form-control': true,'input-error': form.hasTriedSubmit && !form.passwordValid}"
                        v-model="form.password"
                        required
                        placeholder="Password"
                    >
                    </InputField>
                    <!-- <InputError class="mt-2" :message="form.password.length < 6 && 'Password must be at least 6 characters long'"/> -->
                    <InputError class="mt-2" v-if="form.hasTriedSubmit && form.password.length > 0 && form.password.length < 8" :message="'Password must be at least 8 characters long'" />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
                <div class="mt-4">
                    <InputField
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full border-purple-200 bg-transparent max-w-xs m-auto"
                        :class="{'form-control': true,'input-error': form.hasTriedSubmit && !form.passwordConfirmValid}"
                        v-model="form.password_confirmation"
                        required
                        placeholder="Confirm Password"
                    >
                    </InputField>
                    <InputError class="mt-2" :message="form.password_confirmation !== form.password && 'Passwords do not match'"/>
                    <!-- <InputError class="mt-2" :message="form.errors.password_confirmation" /> -->
                </div>
                <!-- <div class="flex flex-row gap-6 items-center justify-center mt-10">
                    <PrimaryButton :disabled="!form.first_name || !form.last_name || !form.email ||
                                    (!form.password || form.password !== form.password_confirmation)"
                                   @click="current_step=2;"
                                   class="py-2  w-[48%] ms-4 unify_button rounded-full text-s font-bold text-black disabled:opacity-50">
                        Get Started
                    </PrimaryButton>
                </div> -->
                <div class="flex flex-row gap-6 items-center justify-center mt-10">
                    <PrimaryButton @click="validateFirstStep" class="py-2  w-[48%] ms-4 unify_button rounded-full text-s font-bold text-black disabled:opacity-50">
                        Get Started
                    </PrimaryButton>
                </div>
            </div>

            <div :class="{'opacity-100 ': current_step===2, 'opacity-0 -top-[1000px] absolute': current_step!==2}"  class=" opacity-0 w-full flex flex-col  transition-all duration-500 justify-center items-center">
                <h1 class="text-2xl ">Choose your <span class="font-bold">Gender</span></h1>

                <div class="w-full flex justify-evenly font-bold mt-5">
                    <div @click="form.gender = 'f'" :class="['cursor-pointer w-1/3 gap-y-5 py-5 border-2 flex-col border-purple-400 flex items-center justify-center rounded-xl', { 'bg-purple-200': form.gender === 'f' }]">
                        <svg width="65" height="93" viewBox="0 0 65 93" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M64.125 32.125C64.125 47.7578 52.8047 60.5156 38.25 63.2109V69.5H46.875C48.3125 69.5 49.75 70.7578 49.75 72.375V78.125C49.75 79.5625 48.3125 81 46.875 81H38.25V89.625C38.25 91.0625 36.8125 92.5 35.375 92.5H29.625C28.0078 92.5 26.75 91.0625 26.75 89.625V81H18.125C16.5078 81 15.25 79.5625 15.25 78.125V72.375C15.25 70.7578 16.5078 69.5 18.125 69.5H26.75V63.2109C12.0156 60.5156 0.875 47.7578 0.875 32.125C0.875 14.6953 14.8906 0.5 32.5 0.5C49.9297 0.5 64.125 14.6953 64.125 32.125ZM32.5 49.375C41.8438 49.375 49.75 41.6484 49.75 32.125C49.75 22.7812 41.8438 14.875 32.5 14.875C22.9766 14.875 15.25 22.7812 15.25 32.125C15.25 41.6484 22.9766 49.375 32.5 49.375Z" fill="#FF74DC"/>
                        </svg>
                        <p>Female</p>
                    </div>
                    <div @click="form.gender = 'm'" :class="['cursor-pointer w-1/3 gap-y-5 py-5 border-2 flex-col border-purple-400 flex items-center justify-center rounded-xl', { 'bg-purple-200': form.gender === 'm' }]">
                        
                        <svg width="84" height="81" viewBox="0 0 84 81" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M80.6953 0.25C82.3125 0.25 83.75 1.6875 83.75 3.125V23.4297C83.75 25.9453 81.5938 27.7422 79.2578 27.7422C78.1797 27.7422 77.1016 27.3828 76.2031 26.4844L70.9922 21.0938L60.75 31.3359C69.375 43.5547 68.1172 60.625 57.1562 71.5859C50.8672 77.6953 42.7812 80.75 34.6953 80.75C26.4297 80.75 18.1641 77.6953 11.875 71.0469C0.375 59.3672 0.015625 40.1406 10.9766 27.9219C17.2656 20.9141 25.8906 17.5 34.5156 17.5C40.8047 17.5 47.0938 19.2969 52.4844 23.0703L62.7266 12.8281L57.3359 7.61719C54.6406 4.74219 56.6172 0.25 60.3906 0.25H80.6953ZM46.9141 61.3438C53.7422 54.6953 53.7422 43.7344 46.9141 37.0859C43.5 33.6719 39.1875 32.0547 34.6953 32.0547C30.2031 32.0547 25.8906 33.6719 22.4766 37.0859C15.6484 43.7344 15.6484 54.6953 22.4766 61.3438C25.8906 64.7578 30.2031 66.375 34.6953 66.375C39.1875 66.375 43.5 64.7578 46.9141 61.3438Z" fill="#4285F4"/>
                        </svg>
                        <p>Male</p>
                    </div>
                </div>
                <div class="w-full flex justify-center font-bold mt-5">
                    <div @click="form.gender = 'o'" :class="['cursor-pointer w-1/3 gap-y-5 py-5 border-2 flex-col border-purple-400 flex items-center justify-center rounded-xl', { 'bg-purple-200': form.gender === 'o' }]">
                        <svg width="92" height="93" viewBox="0 0 92 93" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M89.4844 0.5C90.7422 0.5 92 1.75781 92 3.01562V19.9062C92 23.1406 88.0469 24.7578 85.7109 22.6016L81.9375 18.6484L69.8984 30.6875C72.9531 35.3594 74.75 40.75 74.75 46.5C74.75 60.5156 64.8672 72.0156 51.75 74.7109V78.125L54.625 78.3047C56.0625 78.3047 57.5 79.7422 57.5 81.1797V83.875C57.5 85.4922 56.0625 86.75 54.625 86.75H51.75V89.625C51.75 91.2422 50.3125 92.5 48.875 92.5H43.125C41.5078 92.5 40.25 91.2422 40.25 89.625V86.75H37.375C35.7578 86.75 34.5 85.3125 34.5 83.875V81.1797C34.5 79.5625 35.7578 78.3047 37.375 78.3047H40.25V74.7109C26.9531 72.0156 17.25 60.5156 17.25 46.5C17.25 40.75 18.8672 35.3594 21.9219 30.6875L19.0469 27.8125L17.9688 28.8906C16.8906 29.9688 14.9141 29.9688 13.8359 28.8906L11.8594 26.9141C10.7812 25.8359 10.7812 23.8594 11.8594 22.7812L12.9375 21.7031L9.88281 18.6484L6.10938 22.6016C3.77344 24.7578 0 23.1406 0 19.9062V3.01562C0 1.75781 1.07812 0.5 2.33594 0.5H19.2266C22.4609 0.5 24.0781 4.45312 21.9219 6.78906L17.9688 10.5625L21.0234 13.6172L22.1016 12.5391C23.1797 11.4609 25.1562 11.4609 26.2344 12.5391L28.2109 14.5156C29.2891 15.5938 29.2891 17.3906 28.2109 18.6484L27.1328 19.7266L30.0078 22.6016C34.6797 19.5469 40.0703 17.75 46 17.75C51.75 17.75 57.1406 19.5469 61.8125 22.6016L73.8516 10.5625L69.8984 6.78906C67.7422 4.45312 69.3594 0.5 72.5938 0.5H89.4844ZM46 60.875C53.9062 60.875 60.375 54.5859 60.375 46.5C60.375 38.5938 53.9062 32.125 46 32.125C37.9141 32.125 31.625 38.5938 31.625 46.5C31.625 54.5859 37.9141 60.875 46 60.875Z" fill="#9645DF"/>
                        </svg>
                        <p>Other</p>
                    </div>
                </div>
            </div>


            <div :class="{'opacity-100 ': current_step===3, 'opacity-0 -top-[1000px] absolute ': current_step!==3}"  class=" mt-10 opacity-0 w-full flex flex-col  transition-all duration-500 justify-center items-center">
                <h1 class="text-2xl ">Choose your <span class="font-bold">Country</span></h1>

                <!-- <Dropdown filter v-model="form.country_id" :options="countries"
                          option-label="name"
                          @change="handleRoleChange"
                          option-value="id"
                          placeholder="Choose your country of residence"
                          class="mt-5 w-full rounded-full focus:border-indigo-500 focus:ring-indigo-500 dark:focus:ring-indigo-600 "
                >

                    <template #value="slotProps">
                        <span>
                            {{ slotProps.placeholder }}
                        </span>

                    </template>
                    <template #option="slotProps">
                        <div class="flex align-items-center items-center">
                            <img  src="https://primefaces.org/cdn/primevue/images/flag/flag_placeholder.png" :class="`mr-2 flag flag-${slotProps.option.code.toLowerCase()}`"  />
                            <div>{{ slotProps.option.name }}</div>
                        </div>
                    </template>
                </Dropdown> -->


                <Dropdown filter v-model="form.country_id" :options="countries" option-label="name" option-value="id" placeholder="Select your country" :class="{'mt-5 w-full rounded-full focus:border-indigo-500 focus:ring-indigo-500 dark:focus:ring-indigo-600': true, 'input-error': form.hasTriedSubmitStep3 && !form.countryValid}">
                    
                        <!-- This section displays the selected value -->
                        <template #value="slotProps">
                            <span>
                            <!-- If a country is selected, display its name; otherwise, show the placeholder -->
                            {{ slotProps.value ? countries.find(country => country.id === slotProps.value)?.name : slotProps.placeholder }}
                            </span>
                        </template>

                        <!-- This section renders each option -->
                        <template #option="slotProps">
                            <div class="flex align-items-center items-center">
                            <img 
                                src="https://primefaces.org/cdn/primevue/images/flag/flag_placeholder.png" 
                                :class="`mr-2 flag flag-${slotProps.option.code.toLowerCase()}`" 
                            />
                            <div>{{ slotProps.option.name }}</div>
                            </div>
                        </template>
                        </Dropdown>
                


            </div>


            <!-- <div v-if="form.role_id == 3" :class="{'opacity-100 ': current_step===4, 'opacity-0 -top-[1000px] absolute ': current_step!==4}"  class=" mt-10 opacity-0 w-full flex flex-col  transition-all duration-500 justify-center items-center">
                <h1 class="text-2xl ">I am currently</h1>
                <button  @click="last_step('w')" :class="['w-full bg-white rounded-full text-black unify_button py-4 mt-4 text-lg', { 'border border-primary': form.current_status === 'w' }]">
                    I’m working!
                </button>

                <button  @click="last_step('s')" :class="['w-full bg-white rounded-full text-black unify_button py-4 mt-4 text-lg', { 'border border-primary': form.current_status === 's' }]">
                    I’m still in school!
                </button>
                <button  @click="last_step('l')" :class="['w-full bg-white rounded-full text-black unify_button py-4 mt-4 text-lg', { 'border border-primary': form.current_status === 'l' }]">
                    I’m looking for work!
                </button>

                <button  @click="last_step('n')" :class="['w-full bg-white rounded-full text-black unify_button py-4 mt-4 text-lg', { 'border border-primary': form.current_status === 'n' }]">
                    None of the above
                </button>
                <div class="opacity-0 flex flex-row gap-6 items-center justify-center mt-10">
                    <PrimaryButton  @click="submit" class="py-2  w-[48%] ms-4 unify_button rounded-full text-s font-bold text-black">
                        Register
                    </PrimaryButton>
                </div>
            </div> -->

            <!--        todo change to checkbox , no need for the whole component import -->
            <div class="flex justify-between mt-5" v-if="current_step > 1">
                <div class="group hover:cursor-pointer border !rounded-2xl button_gradient">
                    <Button @click="current_step -= 1" class="group-hover:bg-transparent group-hover:text-white bg-white rounded-[calc(1rem-1px)] py-2 w-28">Back</Button>
                </div>
                <div v-if="current_step !=3"  class="group hover:cursor-pointer border !rounded-2xl button_gradient">
                    <Button @click="current_step += 1" class="group-hover:bg-transparent group-hover:text-white bg-white rounded-[calc(1rem-1px)] py-2 w-28">Next</Button>
                </div>

                <div v-if="current_step===3"   class="group hover:cursor-pointer border !rounded-2xl button_gradient">
                    <Button @click="submit" class="group-hover:bg-transparent group-hover:text-white bg-white rounded-[calc(1rem-1px)] py-2 w-28" :disabled="!form.country_id">Submit</Button>
                </div>
            </div>
            
            


        </div>
    </div>
</template>

