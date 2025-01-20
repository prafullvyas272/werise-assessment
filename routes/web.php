<?php

use App\Enums\PaymentsStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Models\Event;
use App\Http\Controllers\AskAiController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CoachUserController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ZoomController;
use App\Http\Controllers\BrevoAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Cashier\Cashier;


require __DIR__.'/auth.php';




/*
 * public access routes
 */

// Route::view("/" , "Homepage")->name("homepage");
// Route::get("/", function(){
//     $events = Event::get()->map(function ($event) {
//         $event->image_url = asset('storage/' . $event->image);
//         return $event;
//     });
//     return view("Homepage",compact('events'));
// })->name("homepage");
Route::get("/",function (){
    return Inertia::render('homePage');
})->name("homepage");
Route::view("/about-us" , "AboutUs")->name("about-us");
Route::view("/why-choose-us" , "WhyChooseUs")->name("why-choose-us");
Route::view("/pricing" , "Pricing")->name("pricing");
//Route::view("assessment" , "AssessmentPublic")->name("assessment.public");
Route::view("/contact-us" , "ContactUs")->name("contact-us");
Route::post('/subscribe-us', [BrevoAPIController::class, 'subscribeForm']);
Route::post('/contact-us-form', [BrevoAPIController::class, 'contactUsForm']);
Route::get("/complate-coach-user" , [CoachUserController::class , "complateCoachUser"])->name("complateCoachUser");
Route::view("/privacy" , "privacy")->name("privacy");
Route::view("/terms" , "terms")->name("terms");
Route::view("/cookies" , "cookies")->name("cookies");

Route::post('/redeem-access', function () {
    return Inertia::render('AccessCode', [
        'message' => 'This is a message passed from the backend.',
    ]);
});

Route::get("/assessments/pay/{id}" , [PaymentController::class , "create"])->name("assessments.pay");
Route::get("/assessments/success" , [PaymentController::class , "paymentSuccess"])->name("assessments.success");

Route::middleware(["auth"])->group(function (){

    Route::get("/assessments/create" , [AssessmentController::class , "create"])->name("assessments.create");
    // Route::get("/information/create" , [RegisteredUserController::class , "create_information"])->name("users.create_information");
    // Route::inertia("processing" , "AssessmentWait")->name("assessments.wait");
    //assessments
    // Route::get("/assessments/pay", function (){

    //     $payment= \App\Models\Payment::create([
    //         "status" => PaymentsStatusEnum::Pending,
    //         "type" =>PaymentTypeEnum::Assessment,
    //         "user_id" =>Auth::id(),
    //         "paid_to"=>0,
    //         "units" => 1,
    //         "unit_price" => 479,
    //         "total_amount"=> 479
    //     ]);

    //     return \Illuminate\Support\Facades\Auth::user()
    //         ->checkout(env('STRIPE_PRICE_ID', 'price_1QD0hUFT6ls29prud3lGDl47') ,
    //             [
    //                 'success_url' => route('assessments.success') .'?session_id={CHECKOUT_SESSION_ID}' ,
    //                 'cancel_url' => route('assessments.cancel') ,
    //                 'metadata' => ['order_id' => $payment->id],
    //                 'allow_promotion_codes' => true
    //             ]
    //         );
    // })->name("assessments.pay");

    


    // Route::get("/assessments/success", function (Request $request){
    //     $session = Cashier::stripe()->checkout->sessions->retrieve($request->get("session_id"));

    //     //Auth::login($user);

    //     if ($session->payment_status != 'paid')
    //         return redirect(\route("assessments.pay"));

    //     $payment_id = $session['metadata']['order_id'] ?? null;

    //     $payment= \App\Models\Payment::findOrfail($payment_id);

    //     $payment->update([
    //         "status" => PaymentsStatusEnum::Successful
    //     ]);

    //     Auth::user()->update(([
    //         "data->profile_completed"=> 1
    //     ]));

    //     return \Illuminate\Support\Facades\Redirect::route("assessments.thank-you-for-your-purchase");

    // })->name("assessments.success");
    // Route::get("/assessments/cancel", function (Request $request){
    //     return \Inertia\Inertia::render("AssessmentPay");
    // })->name("assessments.cancel");

    Route::get("/assessments/cancel" , [PaymentController::class , "paymentCancel"])->name("assessments.cancel");
    Route::inertia("/assessments/before" , "AssessmentBefore")->name("assessments.before");
    Route::inertia("/assessments/thankyouforpayment" , "ThankYouforYourPurchase")->name("assessments.thank-you-for-your-purchase");
    Route::post('/profile/information', [ProfileController::class, 'store_information'])->name('profile.store_information');
    Route::post("/goals" ,[GoalController::class, "store"])->name("goals.store");
    
});
Route::post('/create-meeting', [ZoomController::class, 'createMeeting']);
//,  \App\Http\Middleware\CheckAssessmentAvailableMiddleware::class
Route::middleware(["auth", \App\Http\Middleware\CheckUserProfileCompletedMiddleware::class])->group(function (){
    Route::get('/profile/information', [ProfileController::class, 'information'])->name('profile.information');
});
Route::inertia("access-code","AccessCode")->name("access-code");
//,
Route::middleware(["auth", \App\Http\Middleware\CheckAssessmentAvailableMiddleware::class , \App\Http\Middleware\CheckUserProfileCompletedMiddleware::class])->group(function () {

    
    Route::resource("assessments" , AssessmentController::class)->except(["create"]);
    Route::get("/coaches/all" , [RegisteredUserController::class , "all_coaches"])->name("users.all_coaches");
   // Route::get("/dashboard" , [\App\Http\Controllers\Auth\RegisteredUserController::class , "dashboard"])->name("dashboard");
    Route::get("/coaches/{user}", [RegisteredUserController::class , "show_coach"])->name("users.show_coach");
    Route::get("proposals/{coach}" ,[ ProposalController::class, "create"])->name("proposals.create");
    Route::post("proposals/{coach}" ,[ ProposalController::class, "store"])->name("proposals.store");
    Route::get("proposals/{proposal}/show" , [ProposalController::class, "show"])->name("proposals.show");
    Route::get("calendar" , [\App\Http\Controllers\CoachController::class, "calendar"])->name("calendar");
    Route::get("session/success" , [CoachUserController::class , "success"])->name("sessions.success");
    Route::get("session/cancel" , [CoachUserController::class , "cancel"])->name("sessions.cancel");
    Route::get("session/{session}/pay" , [CoachUserController::class , "pay"])->name("sessions.pay");
    Route::get("coaches/{coach}/calendar" , [CoachUserController::class, "calendar"])->name("coaches.calendar");
    Route::get("session/{session}/accept" , [CoachUserController::class , "accept"])->name("sessions.accept");
    Route::get("session/{session}/reject" , [CoachUserController::class , "reject"])->name("sessions.reject");
    Route::get("proposals" , [ProposalController::class, "index"])->name("proposals.index");
    Route::get("proposals/{proposal}/accept" , [ProposalController::class, "accept"])->name("proposals.accept");
    Route::get("proposals/{proposal}/reject" , [ProposalController::class, "reject"])->name("proposals.reject");
    Route::get("/coaches" , [RegisteredUserController::class , "coaches"])->name("users.coaches");
    Route::inertia("/coaches/show" , "Coaches/CoachesSingle");
    Route::get("/reports/assessments/mine" , [AssessmentController::class , "mine"])->name("assessments.mine");
    Route::inertia("/reports/ask_ai" , "AskAI")->name("assessments.ai");
    Route::inertia("/reports/assessment" , "Assessment");
    Route::get("students/{student}" , [RegisteredUserController::class , "student"])->name("students.show");
    Route::get("reports/assessments/{type}" , [AssessmentController::class , "single"])->name("assessments.single");
    // Route::get("reports" , [RegisteredUserController::class , "reports"])->name("users.reports");
    Route::get("reports/{section}" , [RegisteredUserController::class , "reports_section"])->name("users.reports-section");
    Route::resource("sessions" , \App\Http\Controllers\CoachUserController::class);
    Route::post("sessions/{coach}" , [CoachUserController::class , "store"])->name("sessions.store");
    Route::get("/goals/index" , [GoalController::class , "index_json"])->name("goals.index_json");
    Route::resource("goals" , GoalController::class)->only(["index" ,"create","show","edit"]);
    Route::get("tasks/upcoming" ,[TaskController::class, "upcoming"] )->name("tasks.upcoming");
    Route::get("tasks/in_progress" ,[TaskController::class, "in_progress"] )->name("tasks.in_progress");
    Route::resource("tasks" , TaskController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post("/ai/send_message" , [\App\Http\Controllers\AskAiController::class , "send_message"])->name("ask_ai.send_message");
    Route::post("/ai/history" , [\App\Http\Controllers\AskAiController::class , "history"])->name("ask_ai.history");
    Route::post("/ai/career" , [ASKAiController::class , "career"])->name("ask_ai.career");
    Route::get("notes/sessions" , [CoachUserController::class , "index_for_note"])->name("notes.sessions");
    Route::resource("notes" , \App\Http\Controllers\NoteController::class);
    Route::get("/me" , [ProfileController::class, 'me'])->name("profile.me");
});


Route::get("/assessments/endpoints/data" , [AssessmentController::class , "data"])->name("assessments.data");
Route::post("/assessments/sendmail" , [AssessmentController::class , "SendCreateMail"])->name("assessments.sendmail");

Route::get("/assessment" , [EventController::class , "index"])->name("assessment.public");
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');
Route::post('submit-access-code',[RegisteredUserController::class,'storeAccessCode'])->name('save.access-code');

/**
 * page for our team
 */
Route::view('/our-team', 'our-team')->name('our-team');
