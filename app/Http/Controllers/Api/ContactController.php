<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\DynamicPage;
use App\Models\SystemSettings;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Faq;
class ContactController extends Controller
{

    use ApiResponse;
    public function storeContact(Request $request){
        try{
             $contact= new ContactUs();
             $contact->name=$request->name;
             $contact->email=$request->email;
             $contact->subject=$request->subject;
             $contact->message=$request->message;
             $contact->save();
             return $this->success([], 'Message sent successfully');
        }
        catch(\Exception $e){
            return $this->error([], $e->getMessage());
        }
    }


     public function getPrivacyPolicy(){
        $privacy = DynamicPage::where('slug', 'like','privacy-policy')
                              ->orWhere('slug', 'like','privacy')
                               ->where('status', 1)
                              ->first();

        $data = [
            'privacy' => $privacy??[],
        ];

        return $this->success($data, "Privacy Policy retrieved successfully");
    }

    // Fetch Terms and Conditions
    public function getTermsServices(){

   $term_condition = DynamicPage::where('slug', 'like', 'term-of-service%')
                            ->orWhere('slug', 'like', 'terms%')
                            ->orWhere('slug', 'like', 'terms-of-services%')
                            ->first();




        $data = [
            'term_condition' => $term_condition??[],
        ];

        return $this->success($data, "Terms and Conditions retrieved successfully"); // Correct message
    }


 public function aboutus(){

   $aboutUs = DynamicPage::where('slug', 'like', 'about_us%')
                            ->orWhere('slug', 'like', 'about%')
                            ->orWhere('slug', 'like', 'about-us%')
                             ->orWhere('slug', 'like', 'about us%')
                            ->first();




        $data = [
            'aboutUs' => $aboutUs??[],
        ];

        return $this->success($data, "Terms and Conditions retrieved successfully");
    }


  public function contact(){
      try{
          $contact = SystemSettings::first();
          $data=[
             'title'=>$contact->web_site_title,
             'address'=>$contact->address,
             'email'=>$contact->email,
             'phone'=>$contact->phone,
             'logo'=>asset($contact->logo),
             'facebook'=>$contact->facebook??'',
             'twitter'=>$contact->twitter??'',
             'instagram'=>$contact->instagram??'',
             'linkedin'=>$contact->linkedin??''
          ];
          return $this->success($data, "Contact retrieved successfully");
      }
      catch(\Exception $e){
          return $this->error($e->getMessage());
      }
  }


    public function faq(){
        try{
              $faq = Faq::all();

            return $this->success($faq, "Faq retrieved successfully");
        }
        catch(\Exception $e){
            return $this->error($e->getMessage());
        }
    }
}
