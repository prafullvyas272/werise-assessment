<template>
    <section class="container-fluid bg-[url('/images/signup_bg.jpg')] bg-cover bg-no-repeat h-[100vh] overflow-auto">
        <div class="mb-20">
            <div class="mx-80 bg-white  mt-10 space-y-5 py-10 px-5 rounded-3xl centered-box text-center">
                <p>
                    Thank you for your purchase!
                </p>
                <p>We’re excited that you’ve chosen us!</p>
                <p>Your journey to discovering valuable insights about yourself starts now.</p>
                <p>Next up, we’ll walk you through the simple steps to complete your assessment. </p>
                <div class="w-full flex items-center justify-center text-center">
                    <h4 class="font-bold text-xl text-purple-600">
                        <Link class=" text-sm unify_button px-5 py-2" :href="route('assessments.before')"> Let’s get started! </Link>
                    </h4>
                </div>
            </div>
            
        </div>

        
    </section>
</template>

<script>
import RadioButton from "primevue/radiobutton";
import Button from "primevue/button";
import GuestMainLayout from "@/Layouts/GuestMainLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
name: "AssessmentQuestions",
components:{RadioButton, Button, Link},
layout:GuestMainLayout,
data(){
    return {
        questions:[],
        answers:[],
        submitting:false,
        isError: false,
        errorMessage:'Something went wrong. Please try again'
    }
},
created() {
    this.shuffleAnswers();
},
methods: {
    submit_form() {
        this.isError = false;
        this.submitting=true;
        this.answers.forEach((answer, index) => {
            
            if (answer.high === 0 || answer.low === 0) {
                this.submitting=false;
                this.isError = true;
                this.errorMessage = 'Please answer all questions to proceed.'
            }else if(answer.high === answer.low){
                this.submitting=false;
                this.isError = true;
                this.errorMessage = 'Most and least answer cannot be same.'
            }
        });
        if(!this.isError){
         //   axios.post("https://todai.blueskythinkingtesting.com/unify-assess-test/api/assessment", {
            axios.post("https://todai.blueskythinkingtesting.com/unify-test/api/assessment", {
            email: this.$page.props.auth.user.email,
            answers: this.answers
            }).then((response) => {
                if (response.data.status==="Success")
                    window.location.href="/dashboard";
                                    
            }).catch(error=>{
                this.submitting=false;
                this.isError = true;
            })
        }
        
    },
    shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
    },
    shuffleAnswers() {
        this.questions.forEach((question) => {
            this.shuffleArray(question.answers);
        });
    }
},
beforeMount() {
    const options = ["D", "I", "S", "C"];
    for ( let i=0 ; i < this.questions.length ; i ++)
    {
        const randomHigh = options[Math.floor(Math.random() * options.length)];
        const randomLow = options[Math.floor(Math.random() * options.length)];

        this.answers.push({
            high: 0,
            low: 0
        });
    }

}
}
</script>


<style scoped>
.panel {
border-radius: 1.5rem !important;
border-width: 0px !important;
box-shadow: 0 1px 2px rgba(0,0,0,.05);
border-color: #337ab7;
margin-bottom: 20px;
background-color: #fff;
border: 1px solid transparent;
}
.panel-primary > .panel-heading{
background-repeat: repeat-x;
color: #fff;
background-color: #337ab7;
border-color: #337ab7;

}
.panel-heading {
border-top-left-radius: 1.5rem !important;
border-top-right-radius: 1.5rem !important;
border-width: 0px !important;
background-image: linear-gradient(to right, var(--tw-gradient-stops)) !important;
--tw-gradient-from: #DDB7FF var(--tw-gradient-from-position);
--tw-gradient-to: rgb(221 183 255 / 0) var(--tw-gradient-to-position);
--tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to);
--tw-gradient-to: rgb(255 215 245 / 0) var(--tw-gradient-to-position);
--tw-gradient-stops: var(--tw-gradient-from), #FFD7F5 var(--tw-gradient-via-position), var(--tw-gradient-to);
--tw-gradient-to: rgb(255 248 227 / 0) var(--tw-gradient-to-position);
--tw-gradient-stops: var(--tw-gradient-from), #FFF8E3 var(--tw-gradient-via-position), var(--tw-gradient-to);
--tw-gradient-to: #FF83DF var(--tw-gradient-to-position);
padding-top: 1.5rem;
padding-bottom: 1.5rem;
padding: 10px 15px;
border-bottom: 1px solid transparent;
}
.panel-title {
margin-top: 0;
margin-bottom: 0;
font-size: 16px;
color: inherit;
}
.panel-body {
display: flex;
flex-direction: row;
border-width: 0px !important;
padding-left: 2.5rem !important;
padding-right: 2.5rem !important;
padding: 15px;
}
.table {
width: 100%;
max-width: 100%;
margin-bottom: 20px;
max-width: 60% !important;
text-indent: 0;
border-color: inherit;
border-collapse: collapse;
background-color: transparent;
border-spacing: 0;
}
tr {
border-width: 0px !important;
}
.table > tbody > tr > td {
border-width: 0px !important;
padding-top: 1.25rem;
padding-bottom: 1.25rem;
}
.table > tbody > tr > td, .table > tbody > tr > th, .table > tfoot > tr > td, .table > tfoot > tr > th, .table > thead > tr > td, .table > thead > tr > th {
padding: 8px;
padding-top: 8px;
padding-bottom: 8px;
line-height: 1.42857143;
vertical-align: top;
border-top: 1px solid #ddd;
border-top-width: 1px;
}
.glyphicon {
color: #00B200;
padding-left: 5px;
font-size: 1.5em;
}
.glyphicon {
position: relative;
top: 1px;
display: inline-block;
font-family: 'Glyphicons Halflings';
font-style: normal;
font-weight: 400;
line-height: 1;
-webkit-font-smoothing: antialiased;
-moz-osx-font-smoothing: grayscale;
}
.glyphicon-ok::before {
content: "\e013";
}
.msg {
max-width: 40%;
display: flex;
justify-items: center;
align-items: center;
}


*.hidden {
display: none !important;
}

div.loading{
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
background-color: rgba(16, 16, 16, 0.5);
}

@-webkit-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@-webkit-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@-moz-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@-ms-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@-moz-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@-webkit-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@-o-keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
@keyframes uil-ring-anim {
0% {
    -ms-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -webkit-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
}
100% {
    -ms-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -webkit-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
}
}
.uil-ring-css {
margin: auto;
position: absolute;
top: 0;
left: 0;
bottom: 0;
right: 0;
width: 200px;
height: 200px;
}
.uil-ring-css > div {
position: absolute;
display: block;
width: 160px;
height: 160px;
top: 20px;
left: 20px;
border-radius: 80px;
box-shadow: 0 6px 0 0 #ffffff;
-ms-animation: uil-ring-anim 1s linear infinite;
-moz-animation: uil-ring-anim 1s linear infinite;
-webkit-animation: uil-ring-anim 1s linear infinite;
-o-animation: uil-ring-anim 1s linear infinite;
animation: uil-ring-anim 1s linear infinite;
}

.loading::after{
content: "Please wait - Your assessment results are being generated, you will be redirected shortly.";
text-align: center;
position: absolute;
top: 65%;
left: 50%;
transform: translate(-50%, -50%);
color: white;
font-size: 30px;
}


.centered-box {
outline-style: solid;
outline-color: lightgray;
margin-top: 100px;
color: #091532;
font-family: 'Poppins', sans-serif;
font-weight: bold;
}
</style>
