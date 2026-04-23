<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class PilgrimRequest extends Request {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() {
//        if(true){
//            return [
//                'mobile' => 'required'
//                ];
//        }
        if($this->get('current_address')=='1') {
            return [
    //            'leader_id' => 'required',
                'full_name_bangla' => 'required',
                'full_name_english' => 'required',
                'father_name' => 'required',
                'mother_name' => 'required',
                'occupation' => 'required',
    //            'birth_date' => 'required',
                'mobile' => 'required',
    //            'passport_no' => 'required',
                'village_ward' => 'required',
                'police_station' => 'required',
                'district' => 'required',
                'post_code' => 'required',
    //            'birth_certificate_id' => 'required|digits_between:17,17',
    //            'gender' => 'required',
                // 'birth_certificate' => 'required|mimes:pdf',
                // 'profile_pic' => 'required|mimes:jpeg,bmp,png'
            ];
        }
        else{
            return [
                //            'leader_id' => 'required',
                'full_name_bangla' => 'required',
                'full_name_english' => 'required',
                'father_name' => 'required',
                'mother_name' => 'required',
                'occupation' => 'required',
                //            'birth_date' => 'required',
                'mobile' => 'required',
                //            'passport_no' => 'required',
                'village_ward' => 'required',
                'police_station' => 'required',
                'district' => 'required',
                'post_code' => 'required',
                'per_district' => 'required',
                'per_police_station' => 'required',
                'per_village_ward' => 'required',
                'per_post_code' => 'required',
                //            'birth_certificate_id' => 'required|digits_between:17,17',
                //            'gender' => 'required',
                // 'birth_certificate' => 'required|mimes:pdf',
                // 'profile_pic' => 'required|mimes:jpeg,bmp,png'
            ];
        }
    }


    public function messages() {
        return [
            'leader_id.required' => 'Leader ID field is required',
            'full_name_bangla.required' => 'Full Name (Bangla) field is required',
            'full_name_english.required' => 'Full Name (English) field is required',
            'father_name.required' => 'Father Name field is required',
            'mother_name.required' => 'Mother Name field is required',
            'occupation.required' => 'Occupation field is required',
            'birth_date.required' => 'Date of Birth field is required',
            'mobile.required' => 'Mobile field is required',
            'passport_no.required' => 'Passport No. field is required',
            'village_ward.required' => 'Village, Ward field is required',
            'police_station.required' => 'Police Station field is required',
            'district.required' => 'District field is required',
            'post_code.required' => 'Post Code field is required',
            'per_village_ward.required' => 'Village, Ward field is required',
            'per_police_station.required' => 'Police Station field is required',
            'per_district.required' => 'District field is required',
            'per_post_code.required' => 'Post Code field is required',
            'birth_certificate_id.required' => 'Birth Certificate ID field is required',
            'birth_certificate_id.digits_between' => 'Birth Certificate ID must be 17 digits',
            'gender.required' => 'Gender field is required',
                // 'birth_certificate.required' => 'Birth Certificate field is required',
                // 'birth_certificate.mimes' => 'Birth Certificate file type must be PDF',            
                //'profile_pic.required' => 'Profile Picture field is required',
                // 'profile_pic.mimes' => 'Profile Picture file type must be jpeg or bmp or png'
        ];
    }

    //End PilgrimRequest class here. Prepared By: Tonoy Bhattacharjee 11-11-2015
}
