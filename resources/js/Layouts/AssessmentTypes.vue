
<template>

    <div>
        <NavBar />
    </div>

    <div class="main-report-sidebar">
        <div class="w-full flex flex-row mt-24 pl-3">
            <div class="w-1/4 flex flex-col fixed heigh-adjustment-scroller  h-[87vh] overflow-scroll ">
                <div class="w-full gap-y-8 flex h-full flex-col  text-[#bec7cf] text-md   pr-4">
                    <div class="report-item-list" v-for="type in types">
                        <Link :class="{ 'text-purple-700':  route('assessments.single' , type.link).endsWith($page.url) }"  :href="route('assessments.single' , type.link)"><img class="inline mr-1 h-5 " :src="'/images/svg/' + type.svg" alt=""> <span>{{type.text.toLowerCase()}} </span></Link>
                    </div>
                </div>
            </div>

            <div class="w-3/4  ml-[26%]  rounded-l-lg  pb-2 pe-10 main-report-body">
                <div class="w-full flex  flex-row justify-between h-72 rounded-tl-md !bg-no-repeat !bg-cover"
                    :style="`background: url('${this.active_type?.bg}')`"
                    >
                    <div class="w-[40vw] relative break-words max-h-52 h-full  px-10">
                    </div>


                </div>
                <slot/>


                <div class="w-full flex justify-between mt-10" :class="{'!justify-end':this.active_index===0}">
                    <Link v-if="this.active_index > 0" class="unify_button py-2 px-5" :href="route('assessments.single' , this.types[this.active_index-1].link)"> Previous </Link>
                    <Link v-if="this.active_index <27" class="unify_button py-2 px-5 " :href="route('assessments.single' , this.types[this.active_index+1].link)"> Next </Link>
                </div>
            </div>

        </div>
    </div>

</template>

<script>
import NavBar from "@/Components/Navigation/NavBar.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "AssessmentTypes",
    components: {Link, NavBar},
    data(){
        return{
            types:[
                {
                    link:"introduction",
                    text:"INTRODUCTION",
                    title:"INTRODUCTION",
                    svg: "/icon/Introduction.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Introduction.jpg"
                },
                {
                    link:"overview",
                    text:"OVERVIEW OF THE DISC MODEL",
                    title:"Overview of DISC model",
                    svg: "/icon/Overview-Of-DISC-Model.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Overview-Of-DISC-Model.jpg"
                },
                {
                    link:"what",
                    text:"WHAT WILL YOU LEARN?",
                    title:"What You Will Learn",
                    svg: "/icon/What-You-Will-Learn.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/What-You-Will-Learn.jpg"
                },
                {
                    link:"intro",
                    text:"YOUR PERSONALITY STYLE BLEND",
                    title:"Your Personality Style Blend",
                    svg: "/icon/Your-personality-Style-Blend.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Your-personality-Style-Blend.jpg"
                },
                {
                    link:"graph",
                    text: "YOUR GRAPHS",
                    title: "Graphs For " + this.$page.props.auth.user.first_name +  " " + this.$page.props.auth.user.last_name,
                    svg: "/icon/YOUR-GRAPHS.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/YOUR-GRAPHS.jpg"
                },
                {
                    link:"desc",
                    text:"WORDS THAT BEST DESCRIBE YOU",
                    title:"Words that Best Describe You" ,
                    svg: "/icon/WORDS-THAT-BEST-DESCRIBE-YOU.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/WORDS-THAT-BEST-DESCRIBE-YOU.jpg"
                },
                {
                    link:"strength",
                    text:"YOUR STRENGTHS",
                    title:this.$page.props.auth.user.first_name + "'s Strengths",
                    svg: "/icon/YOUR-STRENGTHS.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/YOUR-STRENGTHS.jpg"
                },
                {
                    link:"excel",
                    text:"KEYS TO EXCELLENCE",
                    title: this.$page.props.auth.user.first_name + "'s Kevs to Excellence",
                    svg: "/icon/Keys-to-excellence.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Keys-to-excellence.jpg"
                },
                {
                    link:"team",
                    text:"YOU ON A TEAM",
                    title:this.$page.props.auth.user.first_name + " as a Team Member",
                    svg: "/icon/YOU-ON-A-TEAM.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/YOU-ON-A-TEAM.jpg"
                },
                {
                    link:"talent",
                    text: "INDIVIDUAL TALENTS & GIFTS",
                    title: "individual talents & gifts",
                    svg: "/icon/INDIVIDUAL-TALENTS-&-GIFTS.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/INDIVIDUAL-TALENTS-&-GIFTS.jpg"
                },
                {
                    link:"interview-prep",
                    text:"INTERVIEW PREPARATION TIPS",
                    title:"Interview Preparation Tips",
                    svg: "/icon/interview.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/interview-preparation-tips.jpg"
                },
                {
                    link:"ideal-environment",
                    text: "IDEAL WORK ENVIRONMENT",
                    title: "ideal work environment ",
                    svg: "/icon/Ideal-Work-Environment.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Ideal-Work-Environment.jpg"
                },
                {
                    link:"pressure",
                    text: "HOW YOU ACT BEST UNDER PRESSURE",
                    title: "how you act best under pressure",
                    svg: "/icon/HOW-YOU-ACT-BEST-UNDER-PRESSURE.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/HOW-YOU-ACT-BEST-UNDER-PRESSURE.jpg"
                },
                {
                    link:"misunderstanding",
                    text: "HOW OTHERS MAY MISUNDERSTAND AND MISREAD YOUR ACTIONS UNDER PRESSURE",
                    title: "how others may misunderstand and misread your actions under pressure",
                    svg: "/icon/HOW-OTHERS-MAY-MISUNDERSTAND-AND-MISREAD-YOUR-ACTIONS-UNDER-PRESSURE.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/HOW-OTHERS-MAY-MISUNDERSTAND-AND-MISREAD-YOUR-ACTIONS-UNDER-PRESSURE.jpg"
                },
                {
                    link:"keys-to-motivate",
                    text: "FOR YOUR MANAGER: KEYS TO MOTIVATE YOU",
                    title: "for your manager: keys to motivate you ",
                    svg: "/icon/FOR-YOUR-MANAGER--KEYS-TO-MOTIVATE-YOU.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/FOR-YOUR-MANAGER--KEYS-TO-MOTIVATE-YOU.jpg"
                },
                {
                    link:"keys-to-manage-you",
                    text: "FOR YOUR MANAGER: KEYS TO MANAGE YOU",
                    title: "for your manager: keys to manage you ",
                    svg: "/icon/FOR-YOUR-MANAGER--KEYS-TO-MANAGE-YOU.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/FOR-YOUR-MANAGER--KEYS-TO-MANAGE-YOU.jpg"
                },
                {
                    link:"working",
                    text:"FOR YOUR COLLEAGUES: SUGGESTIONS FOR WORKING WITH YOU",
                    title: "Suggestions for working with you" ,
                    svg: "/icon/FOR-YOUR-COLLEAGUES--Suggestions-For-Working-With-You.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/FOR-YOUR-COLLEAGUES--Suggestions-For-Working-With-You.jpg"
                },
                {
                    link:"motivation-style",
                    text:"YOUR MOTIVATION STYLE",
                    title:this.$page.props.auth.user.first_name + "'s basic Motivation style",
                    svg: "/icon/YOUR-MOTIVATION-STYLE.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/YOUR-MOTIVATION-STYLE.jpg"
                },
                {
                    link:"com-style",
                    text:"YOUR COMMUNICATION STYLE",
                    title:this.$page.props.auth.user.first_name + "'s  communication style",
                    svg: "/icon/YOUR-COMMUNICATION-STYLE.png",
                    bg_svg:"comment-alt-1.svg",
                    bg:"/images/assessments/YOUR-COMMUNICATION-STYLE.jpg"
                },
                {
                    link:"priorities",
                    text: "YOUR PRIORITIES AND DECISION STYLE",
                    title: "Priorities and Decisions style for " + this.$page.props.auth.user.first_name,
                    svg: "/icon/YOUR-PRIORITIES-AND-DECISION-STYLE.png",
                    bg_svg:"priority-importance-1.svg",
                    bg:"/images/assessments/YOUR-PRIORITIES-AND-DECISION-STYLE.jpg"
                },
                {
                    link:"growth",
                    text: "PROFESSIONAL GROWTH INSIGHTS",
                    title: "Professional Growth Insights for " + this.$page.props.auth.user.first_name ,
                    svg: "/icon/PROFESSIONAL-GROWTH-INSIGHTS.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/PROFESSIONAL-GROWTH-INSIGHTS.jpg"
                },
                {
                    link:"long-growth",
                    text: "LONG-TERM DEVELOPMENT INSIGHTS",
                    title: "Long-Term Development",
                    svg: "/icon/LONG-TERM-DEVELOPMENT-INSIGHTS.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/LONG-TERM-DEVELOPMENT-INSIGHTS.jpg"
                },
                // {
                //     link:"continuum",
                //     text: "HIGH & LOW TRAITS",
                //     title :this.$page.props.auth.user.first_name+  "'s High And Low Trait",
                //     svg: "script.svg",
                //     bg_svg:"chalkboard-user.svg",
                //     bg:"/images/assessments/HIGH-&-LOW-TRAITS.jpg"

                // },
                {
                    link:"com-tips",
                    text: "COMMUNICATION & PRESENTATION TIPS",
                    title: "Communication and Presentation Tips",
                    svg: "/icon/COMMUNICATION-&-PRESENTATION-TIPS.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/COMMUNICATION-&-PRESENTATION-TIPS.jpg"
                },
                {
                    link:"communication-with-different-styles",
                    text: "COMMUNICATION WITH DIFFERENT STYLES",
                    title: "communication with different styles",
                    svg: "/icon/COMMUNICATION-WITH-DIFFERENT-STYLES.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/COMMUNICATION-WITH-DIFFERENT-STYLES.jpg"
                },
                {
                    link:"leadership",
                    text: "LEADERSHIP INSIGHTS FOR EACH STYLE",
                    title: "leadership insights for each style",
                    svg: "/icon/LEADERSHIP-INSIGHTS-FOR-EACH-STYLE.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/LEADERSHIP-INSIGHTS-FOR-EACH-STYLE.jpg"
                },
                {
                    link:"relating-manager",
                    text: "RELATING TO A MANAGER WITH DIFFERENT STYLES",
                    title: "RELATING TO A MANAGER WITH DIFFERENT STYLES",
                    svg: "/icon/Relating-To-A-Manager-With-Different-Styles.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Relating-To-A-Manager-With-Different-Styles.jpg"
                },
                {
                    link:"relationship-insights",
                    text: "RELATIONSHIP INSIGHTS FOR EACH STYLE",
                    title: "RELATIONSHIP INSIGHTS FOR EACH STYLE",
                    svg: "/icon/Relationship-Insights-For-Each-Style.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Relationship-Insights-For-Each-Style.jpg"
                },
                {
                    link:"perception",
                    text: "PERCEPTIONS OF EACH STYLE",
                    title: "D Styles: How Others Can Perceive Them",
                    svg: "/icon/Perceptions-Of-Each-Style.png",
                    bg_svg:"chalkboard-user.svg",
                    bg:"/images/assessments/Perceptions-Of-Each-Style.jpg"

                },

            ],
            active_type:null,
            active_index:null,
        }
    },

    methods:{
      get_active_type(){
          this.$page.url.split('/')

          this.active_type=this.types.filter((elem)=>{
              return elem.link === this.$page.url.split('/')[this.$page.url.split('/').length -1]
          })[0]

          this.active_index=this.types.findIndex((elem)=>{
              return elem.link === this.$page.url.split('/')[this.$page.url.split('/').length -1]
          })

          console.log(this.active_index)
      }
    },
    updated() {
        this.get_active_type()
    },
    mounted() {
        this.get_active_type()
    }
}
</script>

<style scoped>
.main-report-sidebar .heigh-adjustment-scroller{
    margin-top: 15px;
}
.main-report-sidebar{
    background-color: #f3f7f8;
    border-radius: 10px;
    margin-top: -15px;
}
.main-report-sidebar .main-report-body{
    background-color: white;
    padding-left: 5px;
}
.report-item-list a{
    color:#091532;
    text-transform: capitalize;
}
.report-item-list .text-purple-700{
    color:rgb(126 34 206 / var(--tw-text-opacity));
}
.overflow-scroll{
    overflow: auto !important;
}
.\!bg-cover{
    height: 460px;
}
@media screen and (min-width:300px) {
    .\!bg-cover{
        height: 70px;
    }
}
@media screen and (min-width:500px) {
    .\!bg-cover{
        height: 200px;
    }
}
@media screen and (min-width:1200px) {
    .\!bg-cover{
        height: 325px;
    }
}
@media screen and (min-width:1920px) {
    .\!bg-cover{
        height: 450px;
    }
    .heigh-adjustment-scroller{
        height: 90vh;
    }
}
@media screen and (min-width:3072px) {
    .\!bg-cover{
        height: 700px;
    }
}
@media screen and (min-width:4002px) {
    .\!bg-cover{
        height: 900px;
    }
}
@media screen and (min-width:6002px) {
    .\!bg-cover{
        height: 1300px;
    }
}
</style>
