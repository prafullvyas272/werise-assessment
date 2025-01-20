<?php

namespace App\Http\Controllers;

use App\Enums\PaymentsStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Http\Requests\StoreAssessmentRequest;
use App\Http\Requests\UpdateAssessmentRequest;
use App\Mail\AssessmentCreateMail;
use App\Models\Assessment;
use App\Models\User;
use Illuminate\Auth\Middleware\AuthenticateWithBasicAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Mail;

class AssessmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $assessment= Auth::user()->assessments()->count();

        if ($assessment)
            return to_route("dashboard");

        return Inertia::render("Assessments/AssessmentQuestions");
    }

    public function SendCreateMail(Request $request){

        $user = Auth::user();
        $user = User::with('country')->find($user->id);

        // Fetch assessment result from disc_result table
            $assessmentResult = DB::table('disc_result')
            ->where('user', $user->email) // Assuming `user` in disc_result corresponds to the email
            ->select('style', 'category_result') // Select relevant fields
            ->first();

        // Mail::to('ADMIN_USER_EMAIL')->send(new AssessmentCreate($user));

        // return response()->json(['message' => 'Send mail Suucessfully'], 200);
        $adminEmail = env('ADMIN_USER_EMAIL'); 

        if (!$adminEmail) {
            return response()->json(['message' => 'Admin email is not set in the .env file'], 500);
        }

        Mail::to($adminEmail)->send(new AssessmentCreateMail($user,$assessmentResult));

        return response()->json(['message' => 'Mail sent successfully'], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssessmentRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Assessment $assessment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assessment $assessment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAssessmentRequest $request, Assessment $assessment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assessment $assessment)
    {
        //
    }

    public function mine()
    {
//        return Inertia::render("Assessments/AssessmentsSingle");
        return to_route("assessments.single",[
            "type"=>"introduction"
        ]);
    }

    public function pay()
    {

        return view('Payment', [
            'intent' => Auth::user()->createSetupIntent(),
        ]);

    }

    public function single(string $type)
    {
 
        try {
            $assessment = Auth::user()->assessments()->latest()->first();
            if (empty($assessment)){
                //return Inertia::render("Assessments/AssessmentQuestions");
                return redirect()->intended(route('assessments.before'));  
            }
            
            $title = "";
            $introTitle = "";
            $reminder_text = "";
            $data = array();
            if($assessment->type == "D"){
                $title = "Interview Prep Tips for Dominant";
                $introTitle = "Dominant";
                $reminder_text = "Incorporate empathy and consideration into your assertive and direct communication style.";
                $data = [
                    'Highlight Achievements' => "As a goal-oriented individual, focus on sharing specific examples of your successes. Employers will appreciate your ability to achieve results and solve problems efficiently",
                    'Keep Answers Concise' => "Your direct communication style is an asset, but ensure you provide enough detail without being too brief. Balance brevity with enough context to showcase your impact.",
                    'Show Confidence, Not Arrogance' => "Confidence is key in interviews, but be careful not to come across as overly aggressive or controlling. Show that you can lead while being collaborative.",
                    'Prepare for Behavioral Questions' => "Expect questions about how you handle challenges and lead teams. Prepare answers that showcase your leadership skills, decision-making under pressure, and ability to drive results",
                    'Emphasize Leadership and Initiative' => "Use examples that highlight your natural ability to take charge, implement strategies, and improve performance. Show how you motivate others and push for high standards",
                    'Practice Patience in Responses' => "While you prefer quick, decisive action, take a moment before answering questions to ensure you’re addressing all parts thoroughly. Interviewers may value a thoughtful approach as well as decisiveness.",
                    'Prepare Questions for the Employer' => "Your competitive nature can shine by asking insightful questions about company goals and growth. This shows that you’re already thinking about how to make an impact.",
                ];
            }elseif($assessment->type == "I"){
                $title = "Interview Prep Tips for Influential";
                $introTitle = "Influential";
                $reminder_text = "Incorporate focus and clarity into your expressive and engaging communication style.";
                $data = [
                    'Showcase Your Enthusiasm' => "Let your natural energy and enthusiasm shine during the interview. Employers will be drawn to your passion and your ability to inspire others.",
                    'Focus on Teamwork and Collaboration' => "Emphasize your strengths in working well with others and creating positive, collaborative environments. Share examples of how your influence has contributed to team success.",
                    'Be Organized with Your Stories' => "While you’re great at storytelling, make sure your examples are focused and relevant to the job. Structure your answers around key achievements without going off on tangents.",
                    'Highlight Creative Problem-Solving' => "Demonstrate how your innovative and creative ideas have made a difference in past roles. Employers will appreciate your ability to think outside the box and generate solutions.",
                    'Prepare to Address Feedback' => "Be ready to discuss times when you’ve received feedback and how you adapted to improve. This will show that you’re not only personable but also open to growth and learning",
                    'Balance Positivity with Substance' => "While your positive, outgoing nature is a strength, ensure you provide concrete examples of your impact. Show how your optimism translates into real results and contributions.",
                    'Ask Engaging Questions' => "Use the interview as an opportunity to demonstrate your curiosity and interest in the company culture. Ask questions that show you’re not only interested in the role but also in building relationships within the team",
                ];
            }elseif($assessment->type == "S"){
                $title = "Interview Prep Tips for Supportive";
                $introTitle = "Supportive";
                $reminder_text = "Balance your supportive communication style with clear and concise messaging.";
                $data = [
                    'Highlight Team Contributions' => "Focus on your collaborative nature and the ways you’ve supported and contributed to team success. Employers will value your reliability and commitment to creating harmony within a team.",
                    'Showcase Your Stability and Dependability' => "Emphasize your steady work ethic and how your consistency has benefited past projects or teams. Employers appreciate candidates who bring reliability to their work.",
                    'Be Ready to Discuss How You Handle Change' => "Since you prefer stable environments, prepare examples of how you’ve adapted to change or uncertainty. Demonstrating your flexibility when needed will show you can handle dynamic situations.",
                    'Focus on Building Relationships' => "Share stories about how you’ve built strong relationships with colleagues or clients. Your ability to create trust and rapport is a key strength.",
                    'Stay Calm and Confident' => "While interviews can be stressful, try to stay calm and show your sincerity. Employers will appreciate your genuine and thoughtful approach to each question.",
                    'Express Your Willingness to Support and Help' => "Let the interviewer know that you’re always eager to contribute to the team and help others succeed. Highlight your role in nurturing a cooperative work environment.",
                    'Ask Questions About Team Dynamics' => "Show interest in understanding how the team operates and how you can contribute to a positive team atmosphere. This will demonstrate your concern for collaboration and harmony.",
                ];
            }elseif($assessment->type == "C"){
                $title = "Interview Prep Tips for Cautious";
                $introTitle = "Cautious";
                $reminder_text = "Balance your detailed communication style with clear and concise messaging.";
                $data = [
                    'Focus on Accuracy and Attention to Detail' => "Emphasize your analytical skills and your ability to ensure that tasks are completed with precision. Employers will appreciate your thoroughness and commitment to high standards.",
                    'Prepare Data-Driven Examples' => "When discussing past achievements, use specific data or evidence to support your claims. Your attention to detail and focus on accuracy will shine through in a structured, logical response.",
                    'Stay Calm Under Pressure' => "If you’re asked how you handle stressful situations, share examples of how you remained composed and focused. Your ability to think critically under pressure is a valuable asset.",
                    'Be Prepared to Discuss Problem-Solving' => "Share how you approach challenges methodically, breaking down complex problems and implementing solutions that are both practical and effective. Highlight your strategic and careful decision-making.",
                    'Provide Structured and Thoughtful Answers' => "Your natural tendency to think before you speak is a strength. Ensure your responses are well-organized and convey the depth of your thought process without rushing.",
                    'Ask Detailed Questions' => "Use the opportunity to ask well-researched, thoughtful questions about the role or company processes. This shows your dedication to gathering all necessary information to make informed decisions.",
                    'Demonstrate Your Dependability' => "Highlight how your structured approach and attention to detail ensure tasks are completed on time and to a high standard. Employers will value your commitment to precision and excellence.",
                ];
            }elseif($assessment->type == "DI"){
                $title = "Interview Prep Tips for Dominant-Influential";
                $introTitle = "Dominant-Influential";
                $reminder_text = "Incorporate focus and empathy into your dynamic and results-oriented communication style.";
                $data = [
                    'Showcase Results and Relationships' => "Highlight how you’ve successfully achieved results through strong leadership while maintaining positive relationships. Employers will appreciate both your goal-oriented nature and your ability to influence others.",
                    'Balance Assertiveness with Positivity' => "While you’re naturally assertive, make sure to temper it with the enthusiasm and optimism that come from your influential side. Show that you can lead with confidence and also inspire and motivate those around you.",
                    'Prepare for Leadership and Teamwork Questions' => "Expect to be asked about both your leadership style and your ability to work in a team. Provide examples that show how you can lead by setting clear goals while also valuing team input and collaboration.",
                    'Showcase Your Ability to Adapt' => "Demonstrate your flexibility by sharing how you’ve handled dynamic environments or challenges where you had to adjust your approach. Your ability to think on your feet will be an asset in any fast-paced role.",
                    'Highlight Problem-Solving and Decision-Making Skills' => "Your decisive nature is a strength, so be prepared to discuss how you’ve solved problems and made impactful decisions in previous roles. Show how your assertiveness and influential nature helped you navigate complex situations.",
                    'Keep the Energy Up' => "Your natural charisma and energy are assets in interviews. Use them to engage the interviewer, but ensure that your focus on results and efficiency is clear throughout.",
                    'Ask Insightful, Big-Picture Questions' => "Leverage both your strategic and people-oriented nature to ask questions about the company’s long-term vision and how you can contribute to both performance and culture.",
                ];
            }elseif($assessment->type == "ID"){
                $title = "Interview Prep Tips for Influential-Dominant";
                $introTitle = "Influential-Dominant";
                $reminder_text = "Blend your charismatic approach with clear and structured messaging to captivate and inform your audience effectively.";
                $data = [
                    'Emphasize Vision and Leadership' => "Your ability to motivate and inspire others is a key strength. In the interview, focus on how you’ve used your natural leadership skills to unite teams around a shared vision while driving toward ambitious goals.",
                    'Show Confidence, Not Overconfidence' => "While you are naturally confident, make sure to balance that with humility. Show that you’re open to feedback and can adjust your approach when necessary, which will appeal to employers looking for both leaders and team players.",
                    'Prepare for Behavioral Questions on Influence and Results' => "Expect questions about how you’ve influenced others and led teams to success. Be ready with examples that highlight your ability to persuade others while driving key results.",
                    'Highlight Your Networking and Relationship-Building Skills' => "Employers will value your ability to connect with people at all levels. Share examples of how you’ve built strong relationships both inside and outside of work that contributed to organizational success.",
                    'Showcase Your Enthusiasm and Decisiveness' => "Your infectious enthusiasm, combined with your ability to make fast decisions, will stand out in an interview. Be sure to emphasize how your energy drives progress and keeps teams moving forward.",
                    'Demonstrate Flexibility and Quick Thinking' => "Highlight how you’ve adapted to change and uncertainty by making quick yet effective decisions. Show that you can remain composed and action-oriented even in high-pressure situations.",
                    'Ask Forward-Looking, Strategy-Focused Questions' => "Use your strategic mindset to ask questions about the company’s future direction and how your skills in leadership and influence can contribute to long-term success. Show that you’re already thinking about how you can make an impact.",
                ];
            }elseif($assessment->type == "IS"){
                $title = "Interview Prep Tips for Influential-Supportive";
                $introTitle = "Influential-Supportive";
                $reminder_text = "Balance your expressive communication style with clear and concise messaging.";
                $data = [
                    'Highlight Your People-Centered Approach' => "Emphasize your ability to build strong relationships and create a positive team atmosphere. Employers will appreciate your focus on collaboration and teamwork, as well as your genuine care for others",
                    'Show Your Enthusiasm for Helping Others' => "Share examples of how you’ve used your influential nature to motivate and support others. Demonstrate how your enthusiasm has contributed to both team success and individual growth",
                    'Be Ready to Discuss Conflict Resolution' => "As someone who values harmony, explain how you handle conflicts and bring teams together. Show how your positive and empathetic approach helps resolve disputes and maintain strong working relationships",
                    'Balance Charisma with Substance' => "While your natural charm is a strength, make sure to back it up with concrete examples of your achievements. Show how your people-focused approach leads to tangible results for the team or organization.",
                    'Highlight Your Adaptability' => "Share how you’ve adapted to different team dynamics and changing environments. Employers will appreciate your flexibility and willingness to go the extra mile to support your colleagues.",
                    'Prepare for Questions About Team Contributions' => "Expect questions about how you’ve worked in teams and contributed to their success. Share stories where your influence and support helped improve team morale and achieve goals.",
                    'Ask Questions About Team Culture' => "Show your genuine interest in understanding how the company promotes collaboration and teamwork. Ask questions that reflect your desire to contribute to a positive and inclusive workplace culture.",
                ];
            }elseif($assessment->type == "SI"){
                $title = "Interview Prep Tips for Supportive-Influential";
                $introTitle = "Supportive-Influential";
                $reminder_text = "Balance your supportive communication style with clear and concise messaging.";
                $data = [
                    'Emphasize Your Strength in Building Relationships'=>"Highlight how your supportive nature allows you to build deep, lasting relationships with both colleagues and clients. Share examples of how these relationships have helped you and your team succeed.",
                    'Show Your Reliability and Support' => "Focus on how your steadiness and dependability have made you a key team player. Employers will value your loyalty and your ability to consistently provide support in high-pressure situations.",
                    'Be Prepared to Discuss Collaboration' => "Employers will likely ask about your ability to work in teams. Share examples of how you’ve collaborated effectively, combining your supportive and influential traits to bring out the best in others.",
                    'Use Your Natural Positivity' => "While you’re naturally calm and patient, don’t be afraid to let your enthusiasm for helping others shine. Use this to engage your interviewer and show how your positive energy helps create a welcoming environment.",
                    'Highlight Your Conflict Management Skills' =>"Since you value peace and harmony, share examples of how you’ve helped resolve conflicts and mediate situations in a calm and constructive manner. Show that you can be a steady influence in times of tension.",
                    'Ask Thoughtful, People-Centered Questions' => "During the interview, ask questions that reflect your interest in the company’s culture, team dynamics, and how employees are supported. Show that you’re genuinely interested in contributing to a caring and inclusive environment.",
                    'Prepare for Questions on Handling Pressure' =>"Since you’re a supportive team player, be ready to share how you manage pressure while maintaining a positive and steady approach. Show that even in stressful situations, you can remain calm and focused on helping the team succeed.",
                ];
            }elseif($assessment->type == "SC"){
                $title = "Interview Prep Tips for Supportive-Cautious";
                $introTitle = "Supportive-Cautious";
                $reminder_text = "Balance your thorough and cautious communication style with clear and concise messaging.";
                $data = [
                    'Highlight Your Team-Oriented Nature' => "Emphasize your commitment to teamwork and collaboration. Employers will appreciate your reliable, steady approach and how you prioritize the well-being of the team over personal recognition.",
                    'Demonstrate Your Attention to Detail' => "Share examples of how your cautious side helps you maintain high standards and ensure accuracy in your work. Highlight your thoroughness and dedication to completing tasks correctly the first time.",
                    'Prepare for Questions on Handling Pressure' => "Since you excel in maintaining calm and stability, explain how you handle pressure while still delivering consistent, quality work. Show that you are dependable, even in challenging situations.",
                    'Showcase Your Reliability and Supportive Nature' => "Share examples of how your supportive traits make you a valuable team member who can be relied on to provide help when needed. Employers will value your patience and willingness to assist others.",
                    'Be Ready to Discuss Problem-Solving' => "Talk about how your cautious and thoughtful approach allows you to solve problems efficiently. Share examples of how you’ve used analysis and careful planning to address issues and avoid risks.",
                    'Balance Modesty with Impact' =>"While you may prefer to stay out of the spotlight, don’t hesitate to share the impact your contributions have made to team success. Provide examples of your role in supporting others and ensuring projects run smoothly.",
                    'Ask Questions About Structure and Processes' => "Use the opportunity to ask about the company’s processes and how they ensure quality and consistency. This shows your interest in being part of a well-organized and efficient team.",
                ];
            }elseif($assessment->type == "CS"){
                $title = "Interview Prep Tips for Cautious-Supportive";
                $introTitle = "Cautious-Supportive";
                $reminder_text = "Balance your analytical and detail-oriented communication style with warmth and empathy to ensure effective and engaging interactions.";
                $data = [
                    'Emphasize Your Thoroughness and Care'=> "Employers will value your attention to detail and methodical approach. Share examples of how you ensure quality in your work through careful planning and analysis.",
                    'Show How You Build Trust in Teams'=>"Your supportive side is key to building strong relationships. Highlight how your calm and steady approach has helped you gain the trust and confidence of colleagues or clients.",
                    'Prepare for Questions About Precision and Analysis'=>"Expect questions about how you approach detailed tasks or solve complex problems. Be ready to share how your cautious, analytical nature ensures you make thoughtful, well-reasoned decisions.",
                    'Demonstrate Patience and Adaptability' => "Explain how you stay patient and focused in dynamic environments, even when others may be rushing. Employers will appreciate your ability to stay calm and composed while maintaining high standards.",
                    'Showcase Your Supportive Qualities'=> "Provide examples of how you support your team by being a dependable and empathetic listener. Emphasize your willingness to help others succeed while ensuring the job is done accurately.",
                    'Balance Caution with Confidence'=> "While you are naturally cautious, show that you can still take initiative and make decisions. Explain how you strike a balance between being careful and ensuring progress is made efficiently.",
                    'Ask Questions About Team Dynamics and Stability'=>"Use the interview to ask about the company’s team structure and how they maintain stability. Show that you’re interested in contributing to a well-balanced, supportive, and process-driven environment.",
                ];        
            }elseif($assessment->type == "CD"){
                $title = "Interview Prep Tips for Cautious-Dominant";
                $introTitle = "Cautious-Dominant";
                $reminder_text = "Balance your analytical communication style with clear and concise messaging.";
                $data = [
                    'Highlight Your Analytical and Decisive Nature' => "Emphasize your ability to carefully analyze situations before making well-informed decisions. Share examples of how your thoroughness leads to effective problem-solving and precise execution.",
                    'Demonstrate Your Focus on Results' => "While you’re highly analytical, you’re also driven by outcomes. Showcase examples where your attention to detail has led to successful results, ensuring that tasks were completed efficiently and correctly.",
                    'Prepare for Questions on Strategic Thinking' => "Expect questions about how you approach complex problems. Highlight your ability to think strategically and methodically, explaining how you break down challenges to find the most effective solutions.",
                    'Balance Confidence with Thoughtfulness' => "Your dominant side gives you a natural confidence, but balance this with the thoughtfulness that comes from your cautious nature. Show that you’re decisive but also considerate of all available data before making decisions.",
                    'Be Ready to Discuss Leadership and Independence' => "Employers may ask about your leadership style. Explain how your focus on data and accuracy allows you to make strong decisions while maintaining control of projects and teams.",
                    'Highlight Your Precision and Accountability' => "Emphasize your high standards for accuracy and accountability. Share examples of how you’ve taken ownership of tasks and ensured that they were completed with precision, even under tight deadlines.",
                    'Ask Insightful, Data-Driven Questions' => "During the interview, ask questions about how the company uses data to drive decisions and ensure accuracy. This shows your alignment with a results-driven and methodical approach.",
                ];
            }elseif($assessment->type == "DC"){
                $title = "Interview Prep Tips for Dominant-Cautious";
                $introTitle = "Dominant-Cautious";
                $reminder_text = "Incorporate confidence and thoroughness into your clear and concise communication style.";
                $data = [
                    'Showcase Your Strategic Leadership' => "Emphasize how you combine strong leadership with a careful, methodical approach to decision-making. Share examples of how your strategic thinking has led to successful outcomes, even in complex or high-pressure situations.",
                    'Balance Assertiveness with Accuracy' => "Highlight how your dominant side helps you take charge, while your cautious side ensures that you’re thorough and detail-oriented. Provide examples of how you drive projects forward with precision and efficiency.",
                    'Be Ready to Discuss Analytical Problem-Solving' => "Expect questions about how you handle challenging tasks or decisions. Share your methodical approach to analyzing data, identifying problems, and implementing solutions that deliver results.",
                    'Highlight Your Decisiveness with Thoughtful Execution'=> "Your ability to make confident decisions based on careful analysis is a key strength. Explain how you balance swift decision-making with the accuracy needed to ensure those decisions are well-founded and effective.",
                    'Show Your Focus on Efficiency and Quality' => "Employers will appreciate your drive for efficiency paired with a high standard for quality. Talk about how you ensure that tasks are completed both quickly and accurately, minimizing errors while maintaining productivity.",
                    'Prepare for Leadership Questions' => "Discuss how your dominant traits make you a strong, decisive leader, and how your cautious traits ensure you lead with careful planning. Provide examples of how this combination has helped you guide teams or manage projects successfully.",
                    'Ask Questions About Processes and Performance Metrics' => "Use your analytical mindset to ask about the company’s processes for ensuring quality and performance. Show that you’re interested in contributing to a results-driven, well-organized, and efficient environment.",
                ];
            }
            
            return match ($type) {

                "introduction"=> Inertia::render("Assessments/AssessmentIntroduction"),
                "overview"=> Inertia::render("Assessments/AssessmentOverview"),
                "what" => Inertia::render("Assessments/AssessmentWhat"),
                "intro" => Inertia::render("Assessments/AssessmentIntro" ,[
                    "assessment"=>$assessment->self["intro"],
                    "type"=>$assessment->type,
                    "typeSlug" => $introTitle
                ]),
                "interview-prep" => Inertia::render("Assessments/AssessmentInterviewPrep" ,[
                    // "assessment"=>$assessment->self["interview-prep"],
                    "title" => $title,
                    "data" => $data,
                    "type"=>$assessment->type
                ]),

                "desc" => Inertia::render("Assessments/AssessmentDescriptive" ,[
                    "assessment"=>$assessment->self["descriptive"],
                ]),

                "team" => Inertia::render("Assessments/AssessmentTeam" ,[
                    "assessment"=>$assessment->team["me"],
                    "type"=>$assessment->type,
                    "typeSlug" => $introTitle
                ]),
                "working" => Inertia::render("Assessments/AssessmentWorking" ,[
                    "assessment"=>$assessment->team["me"]["working"],
                    "type"=>$assessment->type
                ]),
                "strength" => Inertia::render("Assessments/AssessmentStrength" ,[
                    "assessment"=>$assessment->self["strength"]
                ]),
                "excel" => Inertia::render("Assessments/AssessmentExcel" ,[
                    "assessment"=>$assessment->growth["excel"]
                ]),
                "motivation-style" => Inertia::render("Assessments/AssessmentMotivationStyle" ,[
                    "assessment"=>$assessment->communication["motivation_style"],
                    "type"=>$assessment->type
                ]),
                "com-style" => Inertia::render("Assessments/AssessmentCommunicationStyle" ,[
                    "assessment"=>$assessment->communication["style"],
                    "type"=>$assessment->type,
                ]),
                "priorities" => Inertia::render("Assessments/AssessmentPriorities" ,[
                    "assessment"=>$assessment->communication["priorities"],
                    "type"=>$assessment->type

                ]),
                "growth" => Inertia::render("Assessments/AssessmentGrowth" ,[
                    "assessment"=>$assessment->growth["insights"],
                    "type"=>$assessment->type
                ]),
                "long-growth" => Inertia::render("Assessments/AssessmentLongGrowth" ,[
                    "assessment"=>$assessment->growth["long_growth"],
                    "type"=>$assessment->type

                ]),
                "com-tips" => Inertia::render("Assessments/AssessmentComTips" ,[
                    "assessment"=>$assessment->communication["tips"],
                    "type"=>$assessment->type,
                    "reminderText" => $reminder_text
                ]),

                "perception" => Inertia::render("Assessments/AssessmentPerception"),
                "relationship-insights" => Inertia::render("Assessments/AssessmentRelationship",[
                    "assessment"=>$assessment->team["other"]
                ]),
                "relating-manager" => Inertia::render("Assessments/AssessmentRelateManager",[
                    "assessment"=>$assessment->leadership["manager"]
                ]),
                "leadership" => Inertia::render("Assessments/AssessmentLeadershipInsight",[
                    "assessment"=>$assessment->leadership["relation"]

                ]),
                "communication-with-different-styles" => Inertia::render("Assessments/AssessmentCommunicationWithDifferentStyle",[
                    "assessment"=>$assessment->communication["tips"]
                ]),
                "keys-to-manage-you" => Inertia::render("Assessments/AssessmentKeysManage",[
                    "assessment"=>$assessment->team["me"]["manage"]
                ]),
                "keys-to-motivate" => Inertia::render("Assessments/AssessmentKeysMotivate",[
                    "assessment"=>$assessment->team["me"]["motivation"],
                    "type"=>$assessment->type
                ]),
                "misunderstanding" => Inertia::render("Assessments/AssessmentMisunderstanding" ,[
                    "assessment"=>$assessment->team["misunderstand"]
                ]),

                "pressure" => Inertia::render("Assessments/AssessmentPressure",[
                    "assessment"=>$assessment->self["pressure"]
                ]),
                "ideal-environment" => Inertia::render("Assessments/AssessmentIdealEnvironment",[
                    "assessment"=>$assessment->self["ideal_work"]
                ]),
                "talent" => Inertia::render("Assessments/AssessmentIndividualTalent",[
                    "assessment"=>$assessment->self["talent"]
                ]),


                "disc" => Inertia::render("Assessments/AssessmentDisc"),


                "continuum" => Inertia::render("Assessments/AssessmentTraitContinuum" ,[
                    "assessment"=>$assessment->self["trait"],
                    "type"=>$assessment->type

                ]),





                "emphasize" => Inertia::render("Assessments/AssessmentEmphasize"),
                "sales" => Inertia::render("Assessments/AssessmentSales"),
                "reading" => Inertia::render("Assessments/AssessmentReading"),




                "other" => Inertia::render("Assessments/AssessmentOther" ,[
                    "assessment"=>$assessment->team["other"],
                    "type"=>$assessment->type

                ]),

                "graph" => Inertia::render("Assessments/AssessmentGraph" ,[
                    "type"=>$assessment->type,
                    "graph"=>json_decode(DB::table("disc_result")->where("user" , Auth::user()->email)->first()->category_result),
                ]),
                "tips" => Inertia::render("Assessments/AssessmentTipsRemember"),


            };

        }catch (\Error $exception){
            abort(404);
        }


    }


    public function data(Request $request)
    {
        $validated=$request->validate([
            "email"=>["string" , "email" , "required"],
            "blend"=>["string" , "required"],
            "reportlink"=>["url"]
        ]);

        User::whereEmail($validated["email"])->first()->assessments()->create([
            "type" => $validated["blend"],
            "report_url"=>$validated["reportlink"],
        ]);
    }
}
