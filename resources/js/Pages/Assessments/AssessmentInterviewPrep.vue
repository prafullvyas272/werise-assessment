<template>
    <div class="w-full flex">
        <div class="w-full py-5 leading-7  space-y-5">
            <h3 class="text-2xl font-bold">{{this.title}} ({{this.type}})
                <span class="relative">
            Style:
            <div class="opacity-100  absolute left-0 top-7 -z-10 w-full -mt-2"></div></span>
            </h3>
        </div>
    </div>

    <div class="w-full flex flex-row items-center  flex-wrap">
        <div class="w-1/2">
            <img class="pr-4" src="/images/assessments/interview-2.jpeg" alt="">
        </div>
        <section class="w-1/2 pl-5 flex flex-col flex-wrap">
            <div class="w-full mt-10 space-y-5" v-for="(item, index) in slicedData" :key="index">
                <h4 class="text-xl font-bold">{{ index + 1 }} - {{ item[0] }}</h4>
                <div class="li_layout">{{ item[1] }}</div>
            </div>
        </section>

    </div>

    <div class="w-full flex flex-row items-center  flex-wrap">

        <section class="w-1/2 flex flex-col flex-wrap">
            <div class="w-full mt-10 space-y-5" v-for="(item, index) in slicedData1" :key="index">
                <h4 class="text-xl font-bold">{{ index + 4 }} - {{ item[0] }}</h4>
                <div class="li_layout">{{ item[1] }}</div>
            </div>
        </section>

        <div class="w-1/2">
            <img class="pl-4" src="/images/assessments/interview-3.jpeg" alt="">
        </div>

    </div>





</template>

<script>
import AssessmentTypes from "@/Layouts/AssessmentTypes.vue";

export default {
    name: "AssessmentInterviewPrep",
    layout: AssessmentTypes,
    props:{
        data: Object,
        type:String,
        title:String,
    },
    computed: {
        slicedData() {
          return Object.entries(this.data).slice(0, 3);
        },

        slicedData1() {
          return Object.entries(this.data).slice(3);
        }
    },

}
</script>


<style scoped>

tbody:before {
    content:"@";
    display:block;
    line-height:10px;
    text-indent:-99999px;
}
tbody tr td{
    padding: 10px;
}

.li_layout :deep ul {
    list-style: unset;
    display: grid;
    grid-template-rows: repeat(5, min-content);
    grid-auto-flow: column;
}
.li_layout :deep li::marker {
    color: gray;
    font-size: 20px;
}

</style>
