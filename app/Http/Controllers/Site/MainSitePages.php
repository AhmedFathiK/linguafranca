<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\SiteSetting;
use App\Models\StudentCertificate;
use DateTime;
use Illuminate\Http\Request;

class MainSitePages extends Controller
{
    /**
     * Display the contact page.
     *
     * @return \Illuminate\Http\Response
     */
    public function contactPage()
    {
        $hasAbility = hasAbility(["view_groups", "use_cp"], "get_all");
        $site_settings = SiteSetting::first();
        return view('site.contact', compact('site_settings', 'hasAbility'));
    }

    /**
     * Display the page for checking/verifying certificates.
     *
     * @return \Illuminate\Http\Response
     */
    public function certificateCheckPage()
    {
        $hasAbility = hasAbility(["view_groups", "use_cp"], "get_all");
        $site_settings = SiteSetting::first();
        return view('site.certificatesCheck', compact('site_settings', 'hasAbility'));
    }


    /**
     * check if a certificate  exists
     *
     * @return \Illuminate\Http\Response
     */
    public function verifyCertificate($certificate)
    {
        $certificate = StudentCertificate::where("serial_number", $certificate)->first();
        if(!$certificate){
            return [
                "error"=> "Certificate Not Found"
            ];
        }

        return [
            "success"=> route("show.certificate", ["certificate"=> $certificate->serial_number])
        ];
    }
    
    /**
     * check if a certificate  exists
     *
     * @return \Illuminate\Http\Response
     */
    public function showCertificate($certificate)
    {
        $certificate = StudentCertificate::where("serial_number", $certificate)->first();
        if(!$certificate){
            abort(404);
        }
        $site_settings = SiteSetting::first();
        $hasAbility = hasAbility(["use_cp"], "get_all");
        $certificate->date = DateTime::createFromFormat('Y-m-d H:i:s', $certificate->issuance_date)->format('F j, Y');
        return view('site.showCertificate', compact('certificate', 'site_settings', 'hasAbility'));
    }

    /**
     * Send contact mail to the main mail in settings admin mail.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendContactMail()
    {
        return ["success" => "Sent Successfully."];
    }
}
