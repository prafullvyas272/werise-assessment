<?php

namespace App\Http\Controllers;

use App\Enums\UserCurrentStatusEnum;
use App\Helpers\CountriesHelper;
use App\Helpers\LanguageHelper;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Goal;
use App\Models\Industry;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }


    public function information(): Response
    {
        $countries=CountriesHelper::get_countries();
        $languages=LanguageHelper::get_languages();
        $industries=Industry::all();
        

        return Inertia::render('Profile/NewInformation', [
            "user"=>Auth::user()->makeVisible(["data" , "country_id","birthday" ])->load([
                "languages:id",
                "industries:id",
            ]),
            "countries"=>$countries,
            "languages"=>$languages,
            "industries"=>$industries,
        ]);
    }

    public function store_information(Request $request)
    {
        if(Auth::user()->role_id == 2){
            $request->validate([

                //first section
                "image"=>[ "image" , "file" , "nullable" ],
                "birthday"=>[ "date" , "nullable" ],
                "country_id"=>["integer" , "numeric" , "exists:countries,id"],
                "languages"=>["array" , "nullable"],
                "languages.*"=>["integer" , "numeric" , "exists:languages,id"],
    
                //second section
                "qualification"=>["string" , "nullable" ],
                // "graduating_date"=>["string" , "nullable"],
                // "subject"=>["string" , "nullable" ],
                //"professional_certificate"=>["file" , "nullable" ],
    
                
                //third part
                "current_exp"=>["string" , "nullable"],
                "work_experiences"=>["array" , "nullable"],
                "work_experiences.*.form"=>[ "date" , "nullable"],
                "work_experiences.*.to"=>[  "date", "nullable"],
                "work_experiences.*.title"=>["string" , "nullable"],
                "work_experiences.*.description"=>["string" , "nullable"],
                "work_experiences.*.company_name"=>["string" , "nullable"],
                "work_experiences.*.country_id"=>["integer" , "numeric" , "exists:countries,id" , "nullable"],
    
                //fourth part
                "what_to_do"=>["array" , "nullable"]
    
    
            ]);
        }else{
            $request->validate([

                //first section
                "image"=>[ "image" , "file" , "nullable" ],
                "birthday"=>[ "date" , "nullable" ],
                "country_id"=>["integer" , "numeric" , "exists:countries,id"],
                "languages"=>["array" , "nullable"],
                "languages.*"=>["integer" , "numeric" , "exists:languages,id"],
    
                //second section
                // "qualification"=>["string" , "nullable" ],
                // "graduating_date"=>["string" , "nullable"],
                // "subject"=>["string" , "nullable" ],
                // "professional_certificate"=>["file" , "nullable" ],
    
                "qualifications"=>["array" , "nullable"],
                "qualifications.*.qualification"=>["string" , "nullable"],
                "qualifications.*.graduating_date"=>["string" , "nullable"],
                "qualifications.*.subject"=>["string" , "nullable"],
                "qualifications.*.professional_certificate"=>["file" , "nullable"],
                "qualifications.*.other_qualification"=>["string" , "nullable"],
                
                //third part
                "current_exp"=>["string" , "nullable"],
                "work_experiences"=>["array" , "nullable"],
                "work_experiences.*.form"=>[ "date" , "nullable"],
                "work_experiences.*.to"=>[  "date", "nullable"],
                "work_experiences.*.title"=>["string" , "nullable"],
                "work_experiences.*.description"=>["string" , "nullable"],
                "work_experiences.*.company_name"=>["string" , "nullable"],
                "work_experiences.*.country_id"=>["integer" , "numeric" , "exists:countries,id" , "nullable"],
    
                //fourth part
                "what_to_do"=>["array" , "nullable"]
    
    
            ]);
        }
        

        $total_qualification=[];
        if(!empty($request->qualifications)){
            foreach ($request->qualifications as $qualification){
                if ($qualification["qualification"]){
                    $total_qualification[]=$qualification;
                }
            }
        }
        
        $total_experience=[];
        if(!empty($request->work_experiences)){
            foreach ($request->work_experiences as $experience){
                if ($experience["company_name"]){
                    $total_experience[]=$experience;
                }
            }
        }    

        $final_image=null;

        if ($request->image)
            $final_image=Storage::disk("public")->put("users-avatar" , $request->image);
        elseif  (Auth::user()->image)
            $final_image=Auth::user()->image;
        else
            $final_image="users-avatar/placeholder.png";


        try {
            Auth::user()->update(([
                //first part
                "image"=>$final_image,
                "birthday" => $request->birthday,
                "data->country_id" => $request->country_id,

                //second part
                "data->qualifications" => $total_qualification,
                "data->other_qualification" =>  ($request->otherQualification) ? $request->otherQualification : "",
                "data->graduating_date" => $request->graduating_date,
                "data->subject" => $request->subject,
                "data->professional_certificate"=>($request->professional_certificate) ?  Storage::disk("public")->put("certificates" , $request->professional_certificate) : null,

                //third part
                "data->current_exp"=>$request->current_exp,
                "data->work_experiences" => $total_experience,

                //fourth part
                "data->what_to_do"=>$request->what_to_do,
                "data->about"=>$request->about,
                "data->personal_goals"=>$request->personal_goals,
                "data->rate"=>$request->rate,
                "data->profile_completed"=>1
            ]));

            Auth::user()->industries()->sync($request->interested_in_industries);
            Auth::user()->languages()->sync($request->input("languages"));




//            return to_route("profile.me");
            //return back()->with("success" , "Profile Updated Successfully");
            // return Redirect::route('assessments.mine')->with("success" , "Profile Updated Successfully");
            return Redirect::route('assessments.single', ['type' => 'intro'])->with('success', 'Profile Updated Successfully');
        
        }catch (\Exception $e){
            Context::add("input" , $request->all());
            Log::error($e);
            return back()->with("error" , "Couldn't Save The information, please make sure all fields are filled");

        }
    }


    public function me()
    {

        return Inertia::render("Profile/ProfileMe",[
            "user"=>Auth::user()->makeVisible(["birthday","data","gender"])->load([
                "languages:id,name",
                "assessment:id,type,assessments.user_id",
                "country:id,name",
                "industries:id,name",
            ]),
            "goals"=>Goal::where("user_id",Auth::user()->id)->limit(3)->orderBy("created_at","DESC")->get(),
        ]);
    }
}
